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

if (!isset($_POST['nomeIndirizzo'], $_POST['nomeCompetenza'], $_POST['nomeCompetenzaOld'])) {
    http_response_code(400);
    exit('Parametri mancanti.');
}

$nomeIndirizzo = trim((string)$_POST['nomeIndirizzo']);
$nomeCompetenza = trim((string)$_POST['nomeCompetenza']);
$nomeCompetenzaOld = trim((string)$_POST['nomeCompetenzaOld']);
$descrizioneCompetenza = trim((string)($_POST['descrizioneCompetenza'] ?? ''));

if ($nomeIndirizzo === '' || $nomeCompetenza === '') {
    http_response_code(400);
    exit('Indirizzo e codice competenza non possono essere vuoti.');
}

if ($nomeCompetenzaOld !== 'del' && in_array(strtolower($nomeCompetenza), ['add', 'del'], true)) {
    http_response_code(400);
    exit('Codice competenza non consentito.');
}

if ($nomeCompetenzaOld !== 'del' && $descrizioneCompetenza === '') {
    http_response_code(400);
    exit('La descrizione della competenza non può essere vuota.');
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    exit('Connessione al database fallita.');
}

if ($nomeCompetenzaOld === 'add') {
    $stmt = $conn->prepare('INSERT INTO competenze (nomeCompetenza, descrizioneCompetenza, nomeIndirizzo) VALUES (?, ?, ?)');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('sss', $nomeCompetenza, $descrizioneCompetenza, $nomeIndirizzo);
    $ok = $stmt->execute();
    $msg = $ok ? 'Competenza aggiunta con successo.' : "Errore durante l'inserimento.";
} elseif ($nomeCompetenzaOld === 'del') {
    $stmt = $conn->prepare('DELETE FROM competenze WHERE nomeCompetenza = ? AND nomeIndirizzo = ?');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('ss', $nomeCompetenza, $nomeIndirizzo);
    $ok = $stmt->execute();
    $msg = $ok ? 'Competenza eliminata con successo.' : 'Errore durante la cancellazione.';
} else {
    $stmt = $conn->prepare('UPDATE competenze SET nomeCompetenza = ?, descrizioneCompetenza = ? WHERE nomeCompetenza = ? AND nomeIndirizzo = ?');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('ssss', $nomeCompetenza, $descrizioneCompetenza, $nomeCompetenzaOld, $nomeIndirizzo);
    $ok = $stmt->execute();
    $msg = $ok ? 'Competenza modificata con successo.' : 'Errore durante la modifica.';
}

$errno = (int)($stmt->errno ?: $conn->errno);
$affected = $stmt->affected_rows;
$stmt->close();
mysqli_close($conn);

if (!$ok) {
    if (in_array($errno, [1451, 1217], true)) {
        http_response_code(409);
        $msg = 'Impossibile eliminare: competenza associata a uno o più studenti.';
    } elseif ($errno === 1062) {
        http_response_code(409);
        $msg = 'Esiste già una competenza con questo codice.';
    } elseif ($errno === 1452) {
        http_response_code(400);
        $msg = 'Indirizzo selezionato non valido.';
    } elseif ($errno === 1406) {
        http_response_code(400);
        $msg = 'Il codice o la descrizione supera la lunghezza massima consentita.';
    } else {
        http_response_code(500);
    }
} elseif ($nomeCompetenzaOld === 'del' && $affected === 0) {
    http_response_code(404);
    $msg = 'Competenza non trovata.';
}
echo $msg;
