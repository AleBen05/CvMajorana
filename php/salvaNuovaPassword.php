<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

startSecureSession();
header('Content-Type: application/json; charset=UTF-8');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Sessione non valida. Effettua nuovamente il login.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metodo non consentito.']);
    exit;
}

requireValidCsrf(true);

$oldPassword = (string)($_POST['oldPassword'] ?? '');
$newPassword = (string)($_POST['newPassword'] ?? '');
$confermaPassword = (string)($_POST['confermaPassword'] ?? '');

if ($newPassword !== $confermaPassword) {
    echo json_encode(['success' => false, 'message' => 'Le nuove password non coincidono.']);
    exit;
}

if (!isValidPassword($newPassword)) {
    echo json_encode(['success' => false, 'message' => 'La nuova password deve avere almeno 8 caratteri, una maiuscola, un numero, un carattere speciale e nessuno spazio.']);
    exit;
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Connessione al database fallita.']);
    exit;
}

$email = (string)$_SESSION['user'];
$rateKey = getClientIp() . '|' . strtolower($email);
if (isRateLimited($conn, 'change_password', $rateKey, 5, 300)) {
    mysqli_close($conn);
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Troppi tentativi falliti. Riprova tra qualche minuto.']);
    exit;
}

$stmt = $conn->prepare('SELECT password FROM studenti WHERE email = ? LIMIT 1');
if (!$stmt) {
    mysqli_close($conn);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Errore interno del server.']);
    exit;
}
$stmt->bind_param('s', $email);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    mysqli_close($conn);
    echo json_encode(['success' => false, 'message' => 'Errore durante la verifica della password attuale.']);
    exit;
}

if (!verifyPasswordWithLegacyUpgrade($conn, $email, $oldPassword, $row['password'])) {
    recordRateLimitAttempt($conn, 'change_password', $rateKey);
    mysqli_close($conn);
    echo json_encode(['success' => false, 'message' => 'La vecchia password non è corretta.']);
    exit;
}

clearRateLimitAttempts($conn, 'change_password', $rateKey);

$newHash = password_hash($newPassword, PASSWORD_DEFAULT);
// Invalida anche eventuali token di recupero password ancora pendenti
$updStmt = $conn->prepare('UPDATE studenti SET password = ?, passwordResetToken = NULL, passwordResetExpiresAt = NULL WHERE email = ?');
if (!$updStmt) {
    mysqli_close($conn);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Errore durante il cambio password.']);
    exit;
}
$updStmt->bind_param('ss', $newHash, $email);
$ok = $updStmt->execute();
$updStmt->close();
mysqli_close($conn);

if ($ok) {
    session_regenerate_id(true);
    echo json_encode(['success' => true, 'message' => 'Password cambiata con successo!']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Errore durante il cambio password.']);
}
exit;
