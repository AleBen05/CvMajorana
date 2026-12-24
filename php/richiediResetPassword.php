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

$rawEmail = trim(strtolower((string)($_POST['email'] ?? '')));
$email = filter_var($rawEmail, FILTER_VALIDATE_EMAIL);

if ($email === false) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Inserisci un indirizzo email valido.']);
    exit;
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Connessione al database fallita.']);
    exit;
}

// Rate limiting: max 5 richieste per IP o 3 per email ogni 15 minuti
$clientIp = getClientIp();
if (
    isRateLimited($conn, 'password_reset_ip', $clientIp, 5, 900)
    || isRateLimited($conn, 'password_reset_email', $email, 3, 900)
) {
    mysqli_close($conn);
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Hai inviato troppe richieste di recupero. Attendi qualche minuto e riprova.']);
    exit;
}

recordRateLimitAttempt($conn, 'password_reset_ip', $clientIp);
recordRateLimitAttempt($conn, 'password_reset_email', $email);

// Messaggio generico anti-enumerazione account
$genericSuccessMessage = "Se l'email è associata a un account studente attivo, riceverai entro pochi minuti un link valido per 1 ora per reimpostare la password. Controlla anche la cartella spam.";

$stmt = $conn->prepare(
    "SELECT email, emailPersonale
     FROM studenti
     WHERE (LOWER(email) = ? OR LOWER(emailPersonale) = ?)
       AND email <> 'admin'
       AND password IS NOT NULL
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
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    mysqli_close($conn);
    echo json_encode(['success' => true, 'message' => $genericSuccessMessage]);
    exit;
}

// Genera token crittografico univoco con scadenza 1 ora
$checkStmt = $conn->prepare('SELECT COUNT(*) AS count FROM studenti WHERE passwordResetToken = ?');
if (!$checkStmt) {
    mysqli_close($conn);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Servizio di recupero password temporaneamente non disponibile.']);
    exit;
}

do {
    $resetToken = generateSecureToken(32);
    $checkStmt->bind_param('s', $resetToken);
    $checkStmt->execute();
    $countRow = $checkStmt->get_result()->fetch_assoc();
    $count = (int)($countRow['count'] ?? 0);
} while ($count > 0);
$checkStmt->close();

$updateStmt = $conn->prepare(
    'UPDATE studenti
     SET passwordResetToken = ?, passwordResetExpiresAt = DATE_ADD(NOW(), INTERVAL 1 HOUR)
     WHERE email = ?'
);
if (!$updateStmt) {
    mysqli_close($conn);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Servizio di recupero password temporaneamente non disponibile.']);
    exit;
}

$studentEmail = (string)$row['email'];
$updateStmt->bind_param('ss', $resetToken, $studentEmail);
if (!$updateStmt->execute()) {
    $updateStmt->close();
    mysqli_close($conn);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Impossibile generare il link di recupero. Riprova più tardi.']);
    exit;
}
$updateStmt->close();
mysqli_close($conn);

// Invia all'email inserita dall'utente (scolastica o personale verificata)
$destEmail = $email;
$oggetto = 'Recupero password CVMajorana';
$messaggio = "Hai richiesto il recupero della password per il tuo account CVMajorana.\n\n";
$messaggio .= "Imposta una nuova password cliccando su questo link (valido per 1 ora):\n";
$messaggio .= 'https://cvmajorana.altervista.org/resetPassword.php?token=' . urlencode($resetToken) . "\n\n";
$messaggio .= "Se non hai richiesto tu questa operazione, puoi ignorare questa email.";

$intestazioni = "From: CVMajorana <CVMajorana@majorana.org>\r\n";
$intestazioni .= "MIME-Version: 1.0\r\n";
$intestazioni .= "Content-type: text/plain; charset=UTF-8\r\n";
$intestazioni .= "Content-Language: it-IT\r\n";

if (!mail($destEmail, $oggetto, $messaggio, $intestazioni)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => "Si è verificato un errore durante l'invio dell'email."]);
    exit;
}

echo json_encode(['success' => true, 'message' => $genericSuccessMessage]);
exit;
