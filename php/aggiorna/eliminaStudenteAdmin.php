<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../security.php';

startSecureSession();
header('Content-Type: application/json; charset=UTF-8');

if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Accesso non consentito.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metodo non consentito.']);
    exit;
}

requireValidCsrf(true);

$email = trim((string)($_POST['email'] ?? ''));
if ($email === '' || strtolower($email) === 'admin') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Account non valido.']);
    exit;
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Connessione al database fallita.']);
    exit;
}

// Le FK ON DELETE CASCADE eliminano automaticamente esperienze, lingue, competenze, certificazioni e università
$stmt = $conn->prepare("DELETE FROM studenti WHERE email = ? AND email <> 'admin' LIMIT 1");
if (!$stmt) {
    mysqli_close($conn);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Errore interno del server.']);
    exit;
}

$stmt->bind_param('s', $email);
$ok = $stmt->execute();
$affected = $stmt->affected_rows;
$stmt->close();
mysqli_close($conn);

if (!$ok) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => "Errore durante l'eliminazione dello studente."]);
    exit;
}

if ($affected !== 1) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Studente non trovato.']);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Studente eliminato con successo.']);
exit;
