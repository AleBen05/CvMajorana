<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../security.php';

startSecureSession();
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    http_response_code(403);
    exit('Accesso non consentito.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metodo non consentito.');
}

requireValidCsrf(false);

if (!isset($_POST['nomeLingua'], $_POST['nomeCertificazione'], $_POST['nomeCertificazioneOld'])) {
    http_response_code(400);
    exit('Parametri mancanti.');
}

$nomeLingua = trim((string)$_POST['nomeLingua']);
$nomeCertificazione = trim((string)$_POST['nomeCertificazione']);
$nomeCertificazioneOld = trim((string)$_POST['nomeCertificazioneOld']);

if ($nomeLingua === '' || $nomeCertificazione === '') {
    http_response_code(400);
    exit('Lingua e nome della certificazione non possono essere vuoti.');
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    exit('Connessione al database fallita.');
}

if ($nomeCertificazioneOld === 'add') {
    $stmt = $conn->prepare('INSERT INTO certificazioniLingua (nomeCertificazione, nomeLingua) VALUES (?, ?)');
    $stmt->bind_param('ss', $nomeCertificazione, $nomeLingua);
    $ok = $stmt->execute();
    $msg = $ok ? 'Certificazione linguistica aggiunta con successo.' : "Errore durante l'inserimento.";
} elseif ($nomeCertificazioneOld === 'del') {
    $stmt = $conn->prepare('DELETE FROM certificazioniLingua WHERE nomeCertificazione = ? AND nomeLingua = ?');
    $stmt->bind_param('ss', $nomeCertificazione, $nomeLingua);
    $ok = $stmt->execute();
    $msg = $ok ? 'Certificazione linguistica eliminata con successo.' : 'Errore durante la cancellazione.';
} else {
    $stmt = $conn->prepare('UPDATE certificazioniLingua SET nomeCertificazione = ? WHERE nomeCertificazione = ? AND nomeLingua = ?');
    $stmt->bind_param('sss', $nomeCertificazione, $nomeCertificazioneOld, $nomeLingua);
    $ok = $stmt->execute();
    $msg = $ok ? 'Certificazione linguistica modificata con successo.' : 'Errore durante la modifica.';
}

$errno = (int)($stmt->errno ?: $conn->errno);
$stmt->close();
mysqli_close($conn);

if (!$ok) {
    if ($errno === 1062) {
        http_response_code(409);
        $msg = 'Certificazione già presente per questa lingua.';
    } elseif ($errno === 1452) {
        http_response_code(400);
        $msg = 'Lingua selezionata non valida.';
    } else {
        http_response_code(500);
    }
}
echo $msg;
