<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../registration.html');
    exit;
}

$rawEmail = trim(strtolower((string)($_POST['emailScolastica'] ?? '')));
$email = filter_var($rawEmail, FILTER_VALIDATE_EMAIL);

if ($email === false || !str_ends_with($email, '@majorana.org')) {
    header('Location: ../registration.html');
    exit;
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    renderErrorPage(500, 'Errore di connessione', 'Connessione al database fallita. Riprova più tardi.', '../registration.html', 'Torna alla registrazione');
}

// Rate limiting: max 5 richieste per IP o 3 per email ogni 15 minuti
$clientIp = getClientIp();
if (
    isRateLimited($conn, 'register_ip', $clientIp, 5, 900)
    || isRateLimited($conn, 'register_email', $email, 3, 900)
) {
    mysqli_close($conn);
    renderErrorPage(429, 'Troppe richieste', 'Hai inviato troppe richieste di registrazione. Attendi qualche minuto e riprova.', '../registration.html', 'Torna alla registrazione');
}

function createUniqueEmailToken(mysqli $conn): string
{
    $checkStmt = $conn->prepare('SELECT COUNT(*) AS count FROM studenti WHERE emailToken = ?');
    if (!$checkStmt) {
        throw new RuntimeException('Errore nella preparazione della query token.');
    }

    do {
        $token = generateSecureToken(32);
        $checkStmt->bind_param('s', $token);
        $checkStmt->execute();
        $row = $checkStmt->get_result()->fetch_assoc();
        $count = (int)($row['count'] ?? 0);
    } while ($count > 0);

    $checkStmt->close();
    return $token;
}

$stmt = $conn->prepare('SELECT nome, password FROM studenti WHERE email = ? LIMIT 1');
if (!$stmt) {
    mysqli_close($conn);
    renderErrorPage(500, 'Errore interno', 'Si è verificato un errore interno del server. Riprova più tardi.', '../registration.html', 'Torna alla registrazione');
}
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$existing = $result ? $result->fetch_assoc() : null;
$stmt->close();

if ($existing && (!empty($existing['nome']) || !empty($existing['password']))) {
    mysqli_close($conn);
    header('Location: ../login.php?msg=already_registered&email=' . urlencode($email));
    exit;
}

recordRateLimitAttempt($conn, 'register_ip', $clientIp);
recordRateLimitAttempt($conn, 'register_email', $email);

$emailToken = createUniqueEmailToken($conn);

if ($existing) {
    $writeStmt = $conn->prepare('UPDATE studenti SET emailToken = ?, emailTokenExpiresAt = DATE_ADD(NOW(), INTERVAL 24 HOUR) WHERE email = ?');
    if ($writeStmt) {
        $writeStmt->bind_param('ss', $emailToken, $email);
    }
} else {
    $writeStmt = $conn->prepare('INSERT INTO studenti (email, emailToken, emailTokenExpiresAt) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 24 HOUR))');
    if ($writeStmt) {
        $writeStmt->bind_param('ss', $email, $emailToken);
    }
}

if (!$writeStmt || !$writeStmt->execute()) {
    if ($writeStmt) {
        $writeStmt->close();
    }
    mysqli_close($conn);
    renderErrorPage(500, 'Errore durante la registrazione', 'Impossibile completare la richiesta di registrazione. Riprova più tardi.', '../registration.html', 'Torna alla registrazione');
}
$writeStmt->close();
mysqli_close($conn);

$oggetto = 'Registrazione CVMajorana';
$messaggio = "Completa la registrazione seguendo questo link:\n";
$messaggio .= appBaseUrl() . '/modulo.php?token=' . urlencode($emailToken);

$intestazioni = "From: CVMajorana <CVMajorana@majorana.org>\r\n";
$intestazioni .= "MIME-Version: 1.0\r\n";
$intestazioni .= "Content-type: text/plain; charset=UTF-8\r\n";
$intestazioni .= "Content-Language: it-IT\r\n";

if (mail($email, $oggetto, $messaggio, $intestazioni)) {
    header('Location: ../email.html');
    exit;
}

renderErrorPage(500, 'Errore invio email', "Si è verificato un errore durante l'invio dell'email di registrazione. Riprova più tardi.", '../registration.html', 'Torna alla registrazione');
