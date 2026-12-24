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

if (!isset($_SESSION['user']) || $_SESSION['user'] === 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Operazione non consentita.']);
    exit;
}

requireValidCsrf(true);

$email = (string)$_SESSION['user'];
$password = (string)($_POST['password'] ?? '');

if ($password === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Inserisci la tua password per confermare l\'eliminazione.']);
    exit;
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Connessione al database fallita.']);
    exit;
}

$rateKey = getClientIp() . '|' . strtolower($email);
if (isRateLimited($conn, 'delete_account', $rateKey, 5, 300)) {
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

if (!$row || !verifyPasswordWithLegacyUpgrade($conn, $email, $password, $row['password'])) {
    recordRateLimitAttempt($conn, 'delete_account', $rateKey);
    mysqli_close($conn);
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Password non corretta.']);
    exit;
}
clearRateLimitAttempts($conn, 'delete_account', $rateKey);

// Le FK ON DELETE CASCADE eliminano automaticamente esperienze, lingue, competenze, certificazioni e università
$delStmt = $conn->prepare('DELETE FROM studenti WHERE email = ? LIMIT 1');
if (!$delStmt) {
    mysqli_close($conn);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Errore interno del server.']);
    exit;
}
$delStmt->bind_param('s', $email);
$ok = $delStmt->execute();
$affected = $delStmt->affected_rows;
$delStmt->close();
mysqli_close($conn);

if (!$ok || $affected !== 1) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => "Impossibile eliminare l'account. Riprova più tardi."]);
    exit;
}

// Termina la sessione e rimuove il cookie di sessione
clearUserSession();

echo json_encode([
    'success' => true,
    'message' => 'Account eliminato con successo.',
    'redirectUrl' => '../index.html',
]);
exit;
