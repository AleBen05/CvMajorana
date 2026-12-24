<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

startSecureSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../registration.html');
    exit;
}

requireValidCsrf(false);

$email = trim(strtolower((string)($_POST['emailScolastica'] ?? '')));
$providedToken = trim((string)($_POST['token'] ?? ''));
$emailPersonaleRaw = trim(strtolower((string)($_POST['emailPersonale'] ?? '')));
$emailPersonale = filter_var($emailPersonaleRaw, FILTER_VALIDATE_EMAIL);
$plainPassword = (string)($_POST['password'] ?? '');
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

if ($email === '' || $providedToken === '') {
    renderErrorPage(403, 'Token non valido', 'Token di registrazione mancante o non valido.', '../registration.html', 'Torna alla registrazione');
}

$moduloBackHref = '../modulo.php?token=' . urlencode($providedToken);

if (($_POST['consensoPrivacy'] ?? '') !== '1') {
    renderErrorPage(400, 'Consenso richiesto', 'Per completare la registrazione è necessario accettare il consenso alla pubblicazione del CV.', $moduloBackHref, 'Torna al modulo');
}

if ($emailPersonale === false || $emailPersonale === $email) {
    renderErrorPage(400, 'Email non valida', 'Email personale non valida o uguale a quella scolastica.', $moduloBackHref, 'Torna al modulo');
}

if (!isValidPassword($plainPassword)) {
    renderErrorPage(400, 'Password non valida', 'La password non rispetta i requisiti minimi di sicurezza (almeno 8 caratteri, una maiuscola, un numero, un carattere speciale e nessuno spazio).', $moduloBackHref, 'Torna al modulo');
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
    renderErrorPage(400, 'Dati non validi', $validationError, $moduloBackHref, 'Torna al modulo');
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    renderErrorPage(500, 'Errore di connessione', 'Connessione al database fallita. Riprova più tardi.', $moduloBackHref, 'Torna al modulo');
}

// Verifica che email e token corrispondano a un account in attesa di completamento e non scaduto
$authStmt = $conn->prepare(
    'SELECT email
     FROM studenti
     WHERE email = ?
       AND emailToken = ?
       AND nome IS NULL
       AND password IS NULL
       AND emailTokenExpiresAt IS NOT NULL
       AND emailTokenExpiresAt > NOW()
     LIMIT 1'
);
if (!$authStmt) {
    mysqli_close($conn);
    renderErrorPage(500, 'Errore interno', 'Si è verificato un errore interno del server. Riprova più tardi.', $moduloBackHref, 'Torna al modulo');
}
$authStmt->bind_param('ss', $email, $providedToken);
$authStmt->execute();
$authRow = $authStmt->get_result()->fetch_assoc();
$authStmt->close();

if (!$authRow) {
    mysqli_close($conn);
    renderErrorPage(403, 'Link scaduto o non valido', 'Token di registrazione non valido, scaduto o già utilizzato. Richiedi una nuova email di registrazione.', '../registration.html', 'Torna alla registrazione');
}

// Genera nuovo token crittografico univoco per la verifica dell'email personale
$checkTokenStmt = $conn->prepare('SELECT COUNT(*) AS count FROM studenti WHERE emailToken = ?');
if (!$checkTokenStmt) {
    mysqli_close($conn);
    renderErrorPage(500, 'Errore interno', 'Si è verificato un errore interno del server. Riprova più tardi.', $moduloBackHref, 'Torna al modulo');
}
do {
    $newEmailToken = generateSecureToken(32);
    $checkTokenStmt->bind_param('s', $newEmailToken);
    $checkTokenStmt->execute();
    $countRow = $checkTokenStmt->get_result()->fetch_assoc();
    $tokenCount = (int)($countRow['count'] ?? 0);
} while ($tokenCount > 0);
$checkTokenStmt->close();

$passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);

$conn->begin_transaction();

try {
    $stmt = $conn->prepare(
        'UPDATE studenti
         SET emailPersonale = ?, password = ?, emailToken = ?,
             emailTokenExpiresAt = DATE_ADD(NOW(), INTERVAL 24 HOUR),
             nome = ?, cognome = ?,
             regione = ?, provincia = ?, dataNascita = ?, telefono = ?,
             indirizzoScolastico = ?, votoMaturita = ?, annoUscita = YEAR(CURRENT_DATE()), lode = ?,
             mostraEmail = ?, mostraTelefono = ?
         WHERE email = ?'
    );
    if ($stmt) {
        $stmt->bind_param(
            'ssssssssssiiiis',
            $emailPersonale,
            $passwordHash,
            $newEmailToken,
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
             SET emailPersonale = ?, password = ?, emailToken = ?,
                 emailTokenExpiresAt = DATE_ADD(NOW(), INTERVAL 24 HOUR),
                 nome = ?, cognome = ?,
                 regione = ?, provincia = ?, dataNascita = ?, telefono = ?,
                 indirizzoScolastico = ?, votoMaturita = ?, annoUscita = YEAR(CURRENT_DATE()), lode = ?
             WHERE email = ?'
        );
        if (!$stmt) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        $stmt->bind_param(
            'ssssssssssiis',
            $emailPersonale,
            $passwordHash,
            $newEmailToken,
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
            renderErrorPage(409, 'Email già utilizzata', 'Email personale già associata a un altro account.', $moduloBackHref, 'Torna al modulo');
        }
        if (str_contains($errMsg, 'frequenta')) {
            renderErrorPage(409, 'Percorso duplicato', 'Hai inserito due volte lo stesso percorso universitario.', $moduloBackHref, 'Torna al modulo');
        }
        renderErrorPage(409, 'Valore duplicato', 'Valore duplicato non consentito.', $moduloBackHref, 'Torna al modulo');
    }
    if ($errno === 3819) {
        renderErrorPage(400, 'Dati non validi', 'Uno dei valori inseriti non rispetta i vincoli previsti.', $moduloBackHref, 'Torna al modulo');
    }
    renderErrorPage(500, 'Errore di salvataggio', 'Errore durante il salvataggio dei dati. Riprova più tardi.', $moduloBackHref, 'Torna al modulo');
}

mysqli_close($conn);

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

renderErrorPage(500, 'Errore invio email', "I tuoi dati sono stati salvati, ma si è verificato un errore durante l'invio dell'email di verifica.", '../login.php', 'Vai al login');
