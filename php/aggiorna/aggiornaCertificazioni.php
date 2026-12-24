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

requireValidCsrfText();

if (!isset($_POST['nomeCertificazione'], $_POST['nomeCertificazioneOld'])) {
    http_response_code(400);
    exit('Parametri mancanti.');
}

$nomeCertificazione = trim((string)$_POST['nomeCertificazione']);
$nomeCertificazioneOld = trim((string)$_POST['nomeCertificazioneOld']);

if ($nomeCertificazione === '') {
    http_response_code(400);
    exit('Il nome della certificazione non può essere vuoto.');
}

if ($nomeCertificazioneOld !== 'del' && in_array(strtolower($nomeCertificazione), ['add', 'del'], true)) {
    http_response_code(400);
    exit('Nome non consentito.');
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    exit('Connessione al database fallita.');
}

if ($nomeCertificazioneOld === 'add') {
    $stmt = $conn->prepare('INSERT INTO certificazioniTecniche (nomeCertificazione) VALUES (?)');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('s', $nomeCertificazione);
    $ok = $stmt->execute();
    $msg = $ok ? 'Inserimento avvenuto con successo.' : "Errore durante l'inserimento.";
} elseif ($nomeCertificazioneOld === 'del') {
    $stmt = $conn->prepare('DELETE FROM certificazioniTecniche WHERE nomeCertificazione = ?');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('s', $nomeCertificazione);
    $ok = $stmt->execute();
    $msg = $ok ? 'Cancellazione avvenuta con successo.' : 'Errore durante la cancellazione.';
} else {
    $stmt = $conn->prepare('UPDATE certificazioniTecniche SET nomeCertificazione = ? WHERE nomeCertificazione = ?');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('ss', $nomeCertificazione, $nomeCertificazioneOld);
    $ok = $stmt->execute();
    $msg = $ok ? 'Modifica avvenuta con successo.' : 'Errore durante la modifica.';
}

$errno = (int)($stmt->errno ?: $conn->errno);
$affected = $stmt->affected_rows;
$stmt->close();
mysqli_close($conn);

if (!$ok) {
    if (in_array($errno, [1451, 1217], true)) {
        http_response_code(409);
        $msg = 'Impossibile eliminare: certificazione associata a uno o più studenti.';
    } elseif ($errno === 1062) {
        http_response_code(409);
        $msg = 'Certificazione già presente.';
    } elseif ($errno === 1406) {
        http_response_code(400);
        $msg = 'Il nome della certificazione supera la lunghezza massima consentita.';
    } else {
        http_response_code(500);
    }
} elseif ($nomeCertificazioneOld === 'del' && $affected === 0) {
    http_response_code(404);
    $msg = 'Certificazione non trovata.';
}
echo $msg;
