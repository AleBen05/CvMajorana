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

if (isset($_SESSION['user'])) {
    echo json_encode([
        'success' => true,
        'redirectUrl' => ($_SESSION['user'] === 'admin') ? './php/admin.php' : './php/privato.php',
    ]);
    exit;
}

requireValidCsrf(true);

$email = trim((string)($_POST['emailScolastica'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    echo json_encode(['success' => false, 'message' => 'Inserisci email e password.']);
    exit;
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Connessione al database fallita.']);
    exit;
}

$clientIp = getClientIp();
$ipEmailKey = $clientIp . '|' . strtolower($email);

// Rate limiting: max 35 tentativi per IP (per laboratori scolastici NAT) o 5 per coppia IP+email ogni 5 minuti
if (
    isRateLimited($conn, 'login_ip', $clientIp, 35, 300)
    || isRateLimited($conn, 'login', $ipEmailKey, 5, 300)
) {
    mysqli_close($conn);
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Troppi tentativi di accesso. Riprova tra qualche minuto.']);
    exit;
}

// Consente l'accesso con email scolastica/admin oppure con email personale solo se verificata (emailToken vuoto)
$stmt = $conn->prepare(
    "SELECT email, password
     FROM studenti
     WHERE email = ?
        OR (emailPersonale = ? AND (emailToken = '' OR emailToken IS NULL))
     LIMIT 1"
);
if (!$stmt) {
    mysqli_close($conn);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Errore interno del server.']);
    exit;
}

$stmt->bind_param('ss', $email, $email);
$stmt->execute();
$result = $stmt->get_result();
$row = $result ? $result->fetch_assoc() : null;
$stmt->close();

if ($row && verifyPasswordWithLegacyUpgrade($conn, $row['email'], $password, $row['password'])) {
    clearRateLimitAttempts($conn, 'login', $ipEmailKey);
    session_regenerate_id(true);
    $_SESSION['user'] = $row['email'];
    mysqli_close($conn);
    echo json_encode([
        'success' => true,
        'redirectUrl' => ($row['email'] === 'admin') ? './php/admin.php' : './php/privato.php',
    ]);
    exit;
}

recordRateLimitAttempt($conn, 'login_ip', $clientIp);
recordRateLimitAttempt($conn, 'login', $ipEmailKey);
mysqli_close($conn);
echo json_encode(['success' => false, 'message' => 'Credenziali non corrette.']);
exit;
