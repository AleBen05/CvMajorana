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

if (!isset($_POST['nomeUniversita'], $_POST['nomeUniversitaOld'])) {
    http_response_code(400);
    exit('Parametri mancanti.');
}

$nomeUniversita = trim((string)$_POST['nomeUniversita']);
$nomeUniversitaOld = trim((string)$_POST['nomeUniversitaOld']);

if ($nomeUniversita === '') {
    http_response_code(400);
    exit("Il nome dell'università non può essere vuoto.");
}

if ($nomeUniversitaOld !== 'del' && in_array(strtolower($nomeUniversita), ['add', 'del'], true)) {
    http_response_code(400);
    exit('Nome non consentito.');
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    exit('Connessione al database fallita.');
}

if ($nomeUniversitaOld === 'add') {
    $stmt = $conn->prepare('INSERT INTO universita (nomeUniversita) VALUES (?)');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('s', $nomeUniversita);
    $ok = $stmt->execute();
    $msg = $ok ? 'Inserimento avvenuto con successo.' : "Errore durante l'inserimento.";
} elseif ($nomeUniversitaOld === 'del') {
    $stmt = $conn->prepare('DELETE FROM universita WHERE nomeUniversita = ?');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('s', $nomeUniversita);
    $ok = $stmt->execute();
    $msg = $ok ? 'Cancellazione avvenuta con successo.' : 'Errore durante la cancellazione.';
} else {
    $stmt = $conn->prepare('UPDATE universita SET nomeUniversita = ? WHERE nomeUniversita = ?');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('ss', $nomeUniversita, $nomeUniversitaOld);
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
        $msg = 'Impossibile eliminare: università associata a uno o più studenti.';
    } elseif ($errno === 1062) {
        http_response_code(409);
        $msg = 'Università già presente.';
    } elseif ($errno === 1406) {
        http_response_code(400);
        $msg = "Il nome dell'università supera la lunghezza massima consentita.";
    } else {
        http_response_code(500);
    }
} elseif ($nomeUniversitaOld === 'del' && $affected === 0) {
    http_response_code(404);
    $msg = 'Università non trovata.';
}
echo $msg;
