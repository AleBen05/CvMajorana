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
    http_response_code(500);
    exit('Connessione al database fallita.');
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

$stmt = $conn->prepare('SELECT nome FROM studenti WHERE email = ? LIMIT 1');
if (!$stmt) {
    mysqli_close($conn);
    http_response_code(500);
    exit('Errore interno del server.');
}
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$existing = $result ? $result->fetch_assoc() : null;
$stmt->close();

if ($existing && !empty($existing['nome'])) {
    mysqli_close($conn);
    header('Location: ../login.php');
    exit;
}

$emailToken = createUniqueEmailToken($conn);

if ($existing) {
    $writeStmt = $conn->prepare('UPDATE studenti SET emailToken = ?, emailTokenExpiresAt = DATE_ADD(NOW(), INTERVAL 24 HOUR) WHERE email = ?');
    $writeStmt->bind_param('ss', $emailToken, $email);
} else {
    $writeStmt = $conn->prepare('INSERT INTO studenti (email, emailToken, emailTokenExpiresAt) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 24 HOUR))');
    $writeStmt->bind_param('ss', $email, $emailToken);
}

if (!$writeStmt->execute()) {
    $writeStmt->close();
    mysqli_close($conn);
    http_response_code(500);
    exit('Errore durante la registrazione.');
}
$writeStmt->close();
mysqli_close($conn);

$oggetto = 'Registrazione CVMajorana';
$messaggio = "Completa la registrazione seguendo questo link:\n";
$messaggio .= 'https://cvmajorana.altervista.org/modulo.php?token=' . urlencode($emailToken);

$intestazioni = "From: CVMajorana <CVMajorana@majorana.org>\r\n";
$intestazioni .= "MIME-Version: 1.0\r\n";
$intestazioni .= "Content-type: text/plain; charset=UTF-8\r\n";
$intestazioni .= "Content-Language: it-IT\r\n";

if (mail($email, $oggetto, $messaggio, $intestazioni)) {
    header('Location: ../email.html');
    exit;
}

http_response_code(500);
exit("Si è verificato un errore durante l'invio dell'email.");
