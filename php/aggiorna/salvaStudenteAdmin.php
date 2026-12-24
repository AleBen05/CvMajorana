<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../security.php';

startSecureSession();
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    header('Location: ../../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../adminStudenti.php');
    exit;
}

requireValidCsrf(false, '../..');

$mode = (string)($_POST['mode'] ?? 'edit');
$isAdd = ($mode === 'add');
$originalEmail = trim((string)($_POST['originalEmail'] ?? ''));

$email = trim(strtolower((string)($_POST['emailScolastica'] ?? '')));
$emailPersonaleRaw = trim(strtolower((string)($_POST['emailPersonale'] ?? '')));
$emailPersonale = ($emailPersonaleRaw === '') ? null : filter_var($emailPersonaleRaw, FILTER_VALIDATE_EMAIL);
$plainPassword = (string)($_POST['password'] ?? '');
$segnaVerificato = isset($_POST['segnaVerificato']);

$nomeRaw = trim((string)($_POST['nome'] ?? ''));
$cognomeRaw = trim((string)($_POST['cognome'] ?? ''));
$nome = $nomeRaw === '' ? null : formatPersonName($nomeRaw);
$cognome = $cognomeRaw === '' ? null : formatPersonName($cognomeRaw);
$regione = trim((string)($_POST['regione'] ?? ''));
$provincia = trim((string)($_POST['provincia'] ?? ''));
$dataNascitaRaw = trim((string)($_POST['dataNascita'] ?? ''));
$dataNascita = $dataNascitaRaw === '' ? null : $dataNascitaRaw;
$telefono = trim((string)($_POST['telefono'] ?? ''));
$indirizzoScolastico = trim((string)($_POST['indirizzo'] ?? ''));
$votoMaturita = max(60, min(100, (int)($_POST['votoUscita'] ?? 60)));
$lode = ($votoMaturita === 100 && isset($_POST['lode'])) ? 1 : 0;
$annoUscitaRaw = trim((string)($_POST['annoUscita'] ?? ''));
$annoUscita = ($annoUscitaRaw === '') ? null : (int)$annoUscitaRaw;
$mostraEmail = isset($_POST['mostraEmail']) ? 1 : 0;
$mostraTelefono = isset($_POST['mostraTelefono']) ? 1 : 0;

$backHref = $isAdd
    ? '../adminStudenteForm.php?mode=add'
    : '../adminStudenteForm.php?email=' . urlencode($originalEmail);

if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false || $email === 'admin') {
    renderErrorPage(400, 'Email non valida', 'Inserisci un indirizzo email valido (diverso da admin).', $backHref, 'Torna al form', '../..');
}

if (!$isAdd && ($originalEmail === '' || strtolower($originalEmail) === 'admin')) {
    renderErrorPage(400, 'Account non valido', 'Account studente originale non valido.', '../adminStudenti.php', 'Torna alla lista studenti', '../..');
}

if ($emailPersonaleRaw !== '' && ($emailPersonale === false || $emailPersonale === $email)) {
    renderErrorPage(400, 'Email personale non valida', "L'email personale deve essere valida e diversa dall'email principale.", $backHref, 'Torna al form', '../..');
}

if ($isAdd && $plainPassword === '') {
    renderErrorPage(400, 'Password obbligatoria', 'Inserisci una password iniziale per il nuovo studente.', $backHref, 'Torna al form', '../..');
}

if ($plainPassword !== '' && (strlen($plainPassword) < 8 || preg_match('/\s/', $plainPassword))) {
    renderErrorPage(400, 'Password non valida', 'La password deve essere di almeno 8 caratteri e senza spazi.', $backHref, 'Torna al form', '../..');
}

if ($dataNascita !== null) {
    $bd = DateTimeImmutable::createFromFormat('!Y-m-d', $dataNascita);
    $bdErr = DateTimeImmutable::getLastErrors();
    if (!$bd || ($bdErr !== false && ($bdErr['warning_count'] > 0 || $bdErr['error_count'] > 0))) {
        renderErrorPage(400, 'Data di nascita non valida', 'Il formato della data di nascita non è valido.', $backHref, 'Torna al form', '../..');
    }
}

if ($annoUscita !== null && ($annoUscita < 1950 || $annoUscita > 2100)) {
    renderErrorPage(400, 'Anno di diploma non valido', "L'anno di diploma deve essere compreso tra 1950 e 2100.", $backHref, 'Torna al form', '../..');
}

// Validazione esperienze (opzionali per l'admin, ma formato date e azienda coerenti se compilate)
if (isset($_POST['azienda']) && is_array($_POST['azienda'])) {
    foreach ($_POST['azienda'] as $key => $azienda) {
        $aziendaVal = trim((string)$azienda);
        $di = trim((string)($_POST['dataInizio'][$key] ?? ''));
        $df = trim((string)($_POST['dataFine'][$key] ?? ''));
        if ($aziendaVal === '' && $di === '' && $df === '') {
            continue;
        }
        if ($aziendaVal === '' && ($di !== '' || $df !== '')) {
            renderErrorPage(400, 'Azienda mancante', 'Inserisci il nome dell\'azienda per ogni esperienza lavorativa con date compilate.', $backHref, 'Torna al form', '../..');
        }
        foreach ([$di, $df] as $dateVal) {
            if ($dateVal !== '') {
                $dObj = DateTimeImmutable::createFromFormat('!Y-m-d', $dateVal);
                $dErr = DateTimeImmutable::getLastErrors();
                if (!$dObj || ($dErr !== false && ($dErr['warning_count'] > 0 || $dErr['error_count'] > 0))) {
                    renderErrorPage(400, 'Date non valide', 'Una delle date inserite nelle esperienze lavorative non è valida.', $backHref, 'Torna al form', '../..');
                }
            }
        }
        if ($di !== '' && $df !== '' && $di > $df) {
            renderErrorPage(400, 'Date non valide', 'La data di inizio di una esperienza lavorativa non può essere successiva alla data di fine.', $backHref, 'Torna al form', '../..');
        }
    }
}

// Validazione percorsi universitari (facoltà e status obbligatori se università selezionata)
$allowedStatusUni = ['Laurea Triennale', 'Laurea Magistrale', 'Laurea in corso'];
if (isset($_POST['universita']) && is_array($_POST['universita'])) {
    foreach ($_POST['universita'] as $key => $universita) {
        $nomeUni = trim((string)$universita);
        if ($nomeUni !== '' && $nomeUni !== 'Nessuna') {
            $fac = trim((string)($_POST['facoltaUniversita'][$key] ?? ''));
            $stat = trim((string)($_POST['statusUniversita'][$key] ?? ''));
            if ($fac === '') {
                renderErrorPage(400, 'Facoltà mancante', 'Inserisci la facoltà per ogni università selezionata.', $backHref, 'Torna al form', '../..');
            }
            if (!in_array($stat, $allowedStatusUni, true)) {
                renderErrorPage(400, 'Status non valido', 'Seleziona uno status valido per ogni percorso universitario.', $backHref, 'Torna al form', '../..');
            }
        }
    }
}

// Validazione livello competenze linguistiche
$allowedLivelli = ['Principiante', 'Intermedio', 'Avanzato', 'Madrelingua'];
if (isset($_POST['lingua']) && is_array($_POST['lingua'])) {
    foreach ($_POST['lingua'] as $key => $lingua) {
        if (trim((string)$lingua) !== '') {
            $liv = trim((string)($_POST['livello'][$key] ?? ''));
            if (!in_array($liv, $allowedLivelli, true)) {
                renderErrorPage(400, 'Livello non valido', 'Seleziona un livello valido per ogni lingua inserita.', $backHref, 'Torna al form', '../..');
            }
        }
    }
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    renderErrorPage(500, 'Errore di connessione', 'Connessione al database fallita.', $backHref, 'Torna al form', '../..');
}

$conn->begin_transaction();

try {
    if ($isAdd) {
        $passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $emptyToken = '';
        $nullDate = null;
        $stmt = $conn->prepare(
            'INSERT INTO studenti (
                email, password, emailPersonale, emailToken, emailTokenExpiresAt,
                nome, cognome, telefono, dataNascita, regione, provincia,
                votoMaturita, lode, annoUscita, indirizzoScolastico,
                mostraEmail, mostraTelefono
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        if (!$stmt) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        $stmt->bind_param(
            'sssssssssssiiisii',
            $email,
            $passwordHash,
            $emailPersonale,
            $emptyToken,
            $nullDate,
            $nome,
            $cognome,
            $telefono,
            $dataNascita,
            $regione,
            $provincia,
            $votoMaturita,
            $lode,
            $annoUscita,
            $indirizzoScolastico,
            $mostraEmail,
            $mostraTelefono
        );
        executeStmtOrThrow($stmt, $conn);
        $stmt->close();
    } else {
        // Verifica esistenza studente originale
        $checkStmt = $conn->prepare("SELECT email FROM studenti WHERE email = ? AND email <> 'admin' LIMIT 1");
        if (!$checkStmt) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        $checkStmt->bind_param('s', $originalEmail);
        executeStmtOrThrow($checkStmt, $conn);
        $exists = $checkStmt->get_result()->fetch_assoc();
        $checkStmt->close();
        if (!$exists) {
            $conn->rollback();
            mysqli_close($conn);
            renderErrorPage(404, 'Studente non trovato', 'Lo studente selezionato non esiste più.', '../adminStudenti.php', 'Torna alla lista studenti', '../..');
        }

        // Aggiorna la riga principale (inclusa eventuale rinomina della PK email propagata via ON UPDATE CASCADE)
        $sqlUpdate = 'UPDATE studenti
                      SET email = ?, emailPersonale = ?, nome = ?, cognome = ?,
                          regione = ?, provincia = ?, dataNascita = ?, telefono = ?,
                          indirizzoScolastico = ?, votoMaturita = ?, lode = ?,
                          annoUscita = ?, mostraEmail = ?, mostraTelefono = ?';
        $types = 'sssssssssiiiii';
        $params = [
            $email,
            $emailPersonale,
            $nome,
            $cognome,
            $regione,
            $provincia,
            $dataNascita,
            $telefono,
            $indirizzoScolastico,
            $votoMaturita,
            $lode,
            $annoUscita,
            $mostraEmail,
            $mostraTelefono,
        ];

        if ($plainPassword !== '') {
            $sqlUpdate .= ', password = ?';
            $types .= 's';
            $params[] = password_hash($plainPassword, PASSWORD_DEFAULT);
        }

        if ($segnaVerificato) {
            $sqlUpdate .= ", emailToken = '', emailTokenExpiresAt = NULL";
        }

        $sqlUpdate .= " WHERE email = ? AND email <> 'admin'";
        $types .= 's';
        $params[] = $originalEmail;

        $stmt = $conn->prepare($sqlUpdate);
        if (!$stmt) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        $stmt->bind_param($types, ...$params);
        executeStmtOrThrow($stmt, $conn);
        $stmt->close();
    }

    // Esperienze lavorative
    $delStmt = $conn->prepare('DELETE FROM esperienzeLavorative WHERE email = ?');
    if (!$delStmt) {
        throw new RuntimeException($conn->error, (int)$conn->errno);
    }
    $delStmt->bind_param('s', $email);
    executeStmtOrThrow($delStmt, $conn);
    $delStmt->close();

    if (isset($_POST['azienda']) && is_array($_POST['azienda'])) {
        $insStmt = $conn->prepare(
            'INSERT INTO esperienzeLavorative (email, nomeAzienda, dataInizio, dataFine, pcto)
             VALUES (?, ?, ?, ?, ?)'
        );
        if (!$insStmt) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        foreach ($_POST['azienda'] as $key => $azienda) {
            $aziendaVal = trim((string)$azienda);
            if ($aziendaVal === '') {
                continue;
            }
            $diRaw = trim((string)($_POST['dataInizio'][$key] ?? ''));
            $dfRaw = trim((string)($_POST['dataFine'][$key] ?? ''));
            $diVal = $diRaw === '' ? null : $diRaw;
            $dfVal = $dfRaw === '' ? null : $dfRaw;
            $pcto = ((string)($_POST['pcto'][$key] ?? '0') === '1') ? 1 : 0;
            $insStmt->bind_param('ssssi', $email, $aziendaVal, $diVal, $dfVal, $pcto);
            executeStmtOrThrow($insStmt, $conn);
        }
        $insStmt->close();
    }

    // Certificazioni tecniche
    $delStmt = $conn->prepare('DELETE FROM ha WHERE email = ?');
    if (!$delStmt) {
        throw new RuntimeException($conn->error, (int)$conn->errno);
    }
    $delStmt->bind_param('s', $email);
    executeStmtOrThrow($delStmt, $conn);
    $delStmt->close();

    if (isset($_POST['certificazione']) && is_array($_POST['certificazione'])) {
        $insStmt = $conn->prepare('INSERT INTO ha (email, nomeCertificazione) VALUES (?, ?)');
        if (!$insStmt) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        $uniqueCerts = array_unique(array_filter(array_map(static fn($v): string => trim((string)$v), $_POST['certificazione']), static fn(string $v): bool => $v !== ''));
        foreach ($uniqueCerts as $certVal) {
            $insStmt->bind_param('ss', $email, $certVal);
            executeStmtOrThrow($insStmt, $conn);
        }
        $insStmt->close();
    }

    // Competenze tecniche
    $delStmt = $conn->prepare('DELETE FROM possiede WHERE email = ?');
    if (!$delStmt) {
        throw new RuntimeException($conn->error, (int)$conn->errno);
    }
    $delStmt->bind_param('s', $email);
    executeStmtOrThrow($delStmt, $conn);
    $delStmt->close();

    if (isset($_POST['competenze']) && is_array($_POST['competenze'])) {
        $insStmt = $conn->prepare('INSERT INTO possiede (email, nomeCompetenza) VALUES (?, ?)');
        if (!$insStmt) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        $uniqueComps = array_unique(array_filter(array_map(static fn($v): string => trim((string)$v), $_POST['competenze']), static fn(string $v): bool => $v !== ''));
        foreach ($uniqueComps as $compVal) {
            $insStmt->bind_param('ss', $email, $compVal);
            executeStmtOrThrow($insStmt, $conn);
        }
        $insStmt->close();
    }

    // Percorsi universitari
    $delStmt = $conn->prepare('DELETE FROM frequenta WHERE email = ?');
    if (!$delStmt) {
        throw new RuntimeException($conn->error, (int)$conn->errno);
    }
    $delStmt->bind_param('s', $email);
    executeStmtOrThrow($delStmt, $conn);
    $delStmt->close();

    if (isset($_POST['universita']) && is_array($_POST['universita'])) {
        $insStmt = $conn->prepare(
            'INSERT INTO frequenta (email, nomeUniversita, facoltaUniversita, statusUniversita)
             VALUES (?, ?, ?, ?)'
        );
        if (!$insStmt) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        foreach ($_POST['universita'] as $key => $universita) {
            $nomeUniversita = trim((string)$universita);
            if ($nomeUniversita === '' || $nomeUniversita === 'Nessuna') {
                continue;
            }
            $facoltaUniversita = trim((string)($_POST['facoltaUniversita'][$key] ?? ''));
            $statusUniversita = trim((string)($_POST['statusUniversita'][$key] ?? ''));
            $insStmt->bind_param('ssss', $email, $nomeUniversita, $facoltaUniversita, $statusUniversita);
            executeStmtOrThrow($insStmt, $conn);
        }
        $insStmt->close();
    }

    // Competenze linguistiche
    $delStmt = $conn->prepare('DELETE FROM parla WHERE email = ?');
    if (!$delStmt) {
        throw new RuntimeException($conn->error, (int)$conn->errno);
    }
    $delStmt->bind_param('s', $email);
    executeStmtOrThrow($delStmt, $conn);
    $delStmt->close();

    if (isset($_POST['lingua']) && is_array($_POST['lingua'])) {
        $insStmt = $conn->prepare(
            'INSERT INTO parla (email, nomeLingua, livello, certificazioni)
             VALUES (?, ?, ?, ?)'
        );
        if (!$insStmt) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        foreach ($_POST['lingua'] as $key => $lingua) {
            $linguaVal = trim((string)$lingua);
            if ($linguaVal === '') {
                continue;
            }
            $livello = trim((string)($_POST['livello'][$key] ?? ''));
            $certificazioniLingua = trim((string)($_POST['certificazioniLingua'][$key] ?? ''));
            $altreCertificazioni = trim((string)($_POST['altraCertificazioneLingua'][$key] ?? ''));
            if ($certificazioniLingua === 'Altro') {
                $certificazioniLingua = $altreCertificazioni !== '' ? $altreCertificazioni : 'Nessuna';
            } elseif ($certificazioniLingua === '') {
                $certificazioniLingua = 'Nessuna';
            }
            $insStmt->bind_param('ssss', $email, $linguaVal, $livello, $certificazioniLingua);
            executeStmtOrThrow($insStmt, $conn);
        }
        $insStmt->close();
    }

    if (!$conn->commit()) {
        throw new RuntimeException($conn->error ?: 'Errore durante il commit.', (int)$conn->errno);
    }
} catch (Throwable $e) {
    $conn->rollback();
    $errno = (int)$e->getCode();
    $errMsg = $e->getMessage();
    mysqli_close($conn);

    if ($errno === 1062) {
        if (str_contains($errMsg, 'emailPersonale')) {
            renderErrorPage(409, 'Email personale duplicata', 'Email personale già associata a un altro account.', $backHref, 'Torna al form', '../..');
        }
        if (str_contains($errMsg, 'frequenta')) {
            renderErrorPage(409, 'Percorso duplicato', 'Sono presenti due percorsi universitari identici.', $backHref, 'Torna al form', '../..');
        }
        renderErrorPage(409, 'Email già esistente', "Esiste già un account con l'email scolastica indicata.", $backHref, 'Torna al form', '../..');
    }
    if (in_array($errno, [3819, 1452, 1406], true)) {
        renderErrorPage(400, 'Dati non validi', 'Uno dei valori inseriti non è valido o supera la lunghezza consentita.', $backHref, 'Torna al form', '../..');
    }
    renderErrorPage(500, 'Errore di salvataggio', 'Errore durante il salvataggio dei dati dello studente.', $backHref, 'Torna al form', '../..');
}

mysqli_close($conn);

header('Location: ../adminStudenti.php?msg=' . ($isAdd ? 'created' : 'updated'));
exit;
