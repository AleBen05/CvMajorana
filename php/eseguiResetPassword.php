<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

startSecureSession();
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metodo non consentito.']);
    exit;
}

requireValidCsrf(true);

$token = trim((string)($_POST['token'] ?? ''));
$nuovaPassword = (string)($_POST['nuovaPassword'] ?? '');
$confermaPassword = (string)($_POST['confermaPassword'] ?? '');

if ($token === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Token di recupero mancante.']);
    exit;
}

if (!isValidPassword($nuovaPassword)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'La password deve avere almeno 8 caratteri, una maiuscola, un numero, un carattere speciale e nessuno spazio.']);
    exit;
}

if ($nuovaPassword !== $confermaPassword) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Le password non corrispondono.']);
    exit;
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Connessione al database fallita.']);
    exit;
}

$stmt = $conn->prepare(
    "SELECT email, emailPersonale
     FROM studenti
     WHERE passwordResetToken = ?
       AND passwordResetExpiresAt IS NOT NULL
       AND passwordResetExpiresAt > NOW()
       AND email <> 'admin'
     LIMIT 1"
);
if (!$stmt) {
    mysqli_close($conn);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Errore interno del server.']);
    exit;
}

$stmt->bind_param('s', $token);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    mysqli_close($conn);
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Il link di recupero non è valido, è scaduto oppure è già stato utilizzato.']);
    exit;
}

$studentEmail = (string)$row['email'];
$newHash = password_hash($nuovaPassword, PASSWORD_DEFAULT);

$updateStmt = $conn->prepare(
    'UPDATE studenti
     SET password = ?, passwordResetToken = NULL, passwordResetExpiresAt = NULL
     WHERE email = ? AND passwordResetToken = ?'
);
if (!$updateStmt) {
    mysqli_close($conn);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Errore interno del server.']);
    exit;
}

$updateStmt->bind_param('sss', $newHash, $studentEmail, $token);
$ok = $updateStmt->execute();
$affected = $updateStmt->affected_rows;
$updateStmt->close();

if (!$ok || $affected !== 1) {
    mysqli_close($conn);
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Impossibile aggiornare la password. Richiedi un nuovo link.']);
    exit;
}

// Eventuale pulizia rate limit login per questo client
$clientIp = getClientIp();
clearRateLimitAttempts($conn, 'login', $clientIp . '|' . strtolower($studentEmail));
if (!empty($row['emailPersonale'])) {
    clearRateLimitAttempts($conn, 'login', $clientIp . '|' . strtolower((string)$row['emailPersonale']));
}

mysqli_close($conn);
echo json_encode(['success' => true, 'message' => 'Password reimpostata con successo. Ora puoi accedere con la nuova password.']);
exit;
