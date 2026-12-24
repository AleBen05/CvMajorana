<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

startSecureSession();

if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SESSION['user'] === 'admin') {
    header('Location: ./admin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ./privato.php');
    exit;
}

requireValidCsrf(false);

// Usa sempre l'email dalla sessione autenticata (non dal POST)
$email = (string)$_SESSION['user'];
$emailPersonaleRaw = trim(strtolower((string)($_POST['emailPersonale'] ?? '')));
$emailPersonale = filter_var($emailPersonaleRaw, FILTER_VALIDATE_EMAIL);
$nome = ucwords(strtolower(trim((string)($_POST['nome'] ?? ''))));
$cognome = ucwords(strtolower(trim((string)($_POST['cognome'] ?? ''))));
$regione = trim((string)($_POST['regione'] ?? ''));
$provincia = trim((string)($_POST['provincia'] ?? ''));
$dataNascita = trim((string)($_POST['dataNascita'] ?? ''));
$telefono = trim((string)($_POST['telefono'] ?? ''));
$indirizzoScolastico = trim((string)($_POST['indirizzo'] ?? ''));
$votoMaturita = max(60, min(100, (int)($_POST['votoUscita'] ?? 60)));
$lode = ($votoMaturita === 100 && isset($_POST['lode'])) ? 1 : 0;
$mostraEmail = isset($_POST['mostraEmail']) ? 1 : 0;
$mostraTelefono = isset($_POST['mostraTelefono']) ? 1 : 0;

if ($emailPersonale === false || $emailPersonale === strtolower($email)) {
    renderErrorPage(400, 'Email non valida', 'Email personale non valida o uguale a quella scolastica.', './privato.php', "Torna all'area personale");
}

$validationError = validateStudentProfileData(
    $nome,
    $cognome,
    $regione,
    $provincia,
    $dataNascita,
    $indirizzoScolastico,
    $_POST
);
if ($validationError !== null) {
    renderErrorPage(400, 'Dati non validi', $validationError, './privato.php', "Torna all'area personale");
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    renderErrorPage(500, 'Errore di connessione', 'Connessione al database fallita. Riprova più tardi.', './privato.php', "Torna all'area personale");
}

$oldStmt = $conn->prepare('SELECT emailPersonale FROM studenti WHERE email = ? LIMIT 1');
if (!$oldStmt) {
    mysqli_close($conn);
    renderErrorPage(500, 'Errore interno', 'Si è verificato un errore interno del server. Riprova più tardi.', './privato.php', "Torna all'area personale");
}
$oldStmt->bind_param('s', $email);
$oldStmt->execute();
$oldRow = $oldStmt->get_result()->fetch_assoc();
$oldStmt->close();

if (!$oldRow) {
    mysqli_close($conn);
    clearUserSession();
    renderErrorPage(404, 'Account non trovato', 'Impossibile trovare il tuo account.', '../login.php', 'Vai al login');
}

$oldEmail = strtolower((string)($oldRow['emailPersonale'] ?? ''));

$conn->begin_transaction();

try {
    $stmt = $conn->prepare(
        'UPDATE studenti
         SET emailPersonale = ?, nome = ?, cognome = ?, regione = ?, provincia = ?,
             dataNascita = ?, telefono = ?, indirizzoScolastico = ?, votoMaturita = ?, lode = ?,
             mostraEmail = ?, mostraTelefono = ?
         WHERE email = ?'
    );
    if ($stmt) {
        $stmt->bind_param(
            'ssssssssiiiis',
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
            $mostraEmail,
            $mostraTelefono,
            $email
        );
    } else {
        // Fallback compatibile finché le colonne mostraEmail/mostraTelefono non vengono aggiunte al DB
        $stmt = $conn->prepare(
            'UPDATE studenti
             SET emailPersonale = ?, nome = ?, cognome = ?, regione = ?, provincia = ?,
                 dataNascita = ?, telefono = ?, indirizzoScolastico = ?, votoMaturita = ?, lode = ?
             WHERE email = ?'
        );
        if (!$stmt) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        $stmt->bind_param(
            'ssssssssiis',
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
            $email
        );
    }
    executeStmtOrThrow($stmt, $conn);
    $stmt->close();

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
            $dataInizio = trim((string)($_POST['dataInizio'][$key] ?? ''));
            $dataFine = trim((string)($_POST['dataFine'][$key] ?? ''));
            $pcto = ((string)($_POST['pcto'][$key] ?? '0') === '1') ? 1 : 0;
            $insStmt->bind_param('ssssi', $email, $aziendaVal, $dataInizio, $dataFine, $pcto);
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
        foreach ($_POST['certificazione'] as $certificazione) {
            $certVal = trim((string)$certificazione);
            if ($certVal === '') {
                continue;
            }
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
        foreach ($_POST['competenze'] as $competenza) {
            $compVal = trim((string)$competenza);
            if ($compVal === '') {
                continue;
            }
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

    // Se è cambiata l'email personale, genera un nuovo token di verifica
    $newEmailToken = null;
    if ($oldEmail !== $emailPersonale) {
        $checkTokenStmt = $conn->prepare('SELECT COUNT(*) AS count FROM studenti WHERE emailToken = ?');
        if (!$checkTokenStmt) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        do {
            $newEmailToken = generateSecureToken(32);
            $checkTokenStmt->bind_param('s', $newEmailToken);
            executeStmtOrThrow($checkTokenStmt, $conn);
            $countRow = $checkTokenStmt->get_result()->fetch_assoc();
            $tokenCount = (int)($countRow['count'] ?? 0);
        } while ($tokenCount > 0);
        $checkTokenStmt->close();

        $tokStmt = $conn->prepare('UPDATE studenti SET emailToken = ?, emailTokenExpiresAt = DATE_ADD(NOW(), INTERVAL 24 HOUR) WHERE email = ?');
        if (!$tokStmt) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        $tokStmt->bind_param('ss', $newEmailToken, $email);
        executeStmtOrThrow($tokStmt, $conn);
        $tokStmt->close();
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
            renderErrorPage(409, 'Email già utilizzata', 'Email personale già associata a un altro account.', './privato.php', "Torna all'area personale");
        }
        if (str_contains($errMsg, 'frequenta')) {
            renderErrorPage(409, 'Percorso duplicato', 'Hai inserito due volte lo stesso percorso universitario.', './privato.php', "Torna all'area personale");
        }
        renderErrorPage(409, 'Valore duplicato', 'Valore duplicato non consentito.', './privato.php', "Torna all'area personale");
    }
    if ($errno === 3819) {
        renderErrorPage(400, 'Dati non validi', 'Uno dei valori inseriti non rispetta i vincoli previsti.', './privato.php', "Torna all'area personale");
    }
    renderErrorPage(500, 'Errore di aggiornamento', "Errore durante l'aggiornamento dei dati. Riprova più tardi.", './privato.php', "Torna all'area personale");
}

mysqli_close($conn);

if ($newEmailToken !== null) {
    $oggetto = 'Registrazione CVMajorana';
    $messaggio = "Verifica la tua email cliccando questo link:\n";
    $messaggio .= appBaseUrl() . '/php/checkMail.php?token=' . urlencode($newEmailToken);

    $intestazioni = "From: CVMajorana <CVMajorana@majorana.org>\r\n";
    $intestazioni .= "MIME-Version: 1.0\r\n";
    $intestazioni .= "Content-type: text/plain; charset=UTF-8\r\n";
    $intestazioni .= "Content-Language: it-IT\r\n";

    if (mail($emailPersonale, $oggetto, $messaggio, $intestazioni)) {
        header('Location: ../email.html');
        exit;
    }

    renderErrorPage(500, 'Errore invio email', "I tuoi dati sono stati salvati, ma si è verificato un errore durante l'invio dell'email di verifica.", './privato.php', "Torna all'area personale");
}

header('Location: ../updateDati.html');
exit;
