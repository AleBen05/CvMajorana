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

if (!isset($_POST['nomeLingua'], $_POST['nomeLinguaOld'])) {
    http_response_code(400);
    exit('Parametri mancanti.');
}

$nomeLingua = trim((string)$_POST['nomeLingua']);
$nomeLinguaOld = trim((string)$_POST['nomeLinguaOld']);

if ($nomeLingua === '') {
    http_response_code(400);
    exit('Il nome della lingua non può essere vuoto.');
}

if ($nomeLinguaOld !== 'del' && in_array(strtolower($nomeLingua), ['add', 'del'], true)) {
    http_response_code(400);
    exit('Nome non consentito.');
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    exit('Connessione al database fallita.');
}

if ($nomeLinguaOld === 'add') {
    $stmt = $conn->prepare('INSERT INTO lingue (nomeLingua) VALUES (?)');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('s', $nomeLingua);
    $ok = $stmt->execute();
    $msg = $ok ? 'Inserimento avvenuto con successo.' : "Errore durante l'inserimento.";
} elseif ($nomeLinguaOld === 'del') {
    $stmt = $conn->prepare('DELETE FROM lingue WHERE nomeLingua = ?');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('s', $nomeLingua);
    $ok = $stmt->execute();
    $msg = $ok ? 'Cancellazione avvenuta con successo.' : 'Errore durante la cancellazione.';
} else {
    $stmt = $conn->prepare('UPDATE lingue SET nomeLingua = ? WHERE nomeLingua = ?');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('ss', $nomeLingua, $nomeLinguaOld);
    $ok = $stmt->execute();
    $msg = $ok ? 'Modifica avvenuta con successo.' : 'Errore durante la modifica.';
}

$errno = (int)($stmt->errno ?: $conn->errno);
$stmt->close();
mysqli_close($conn);

if (!$ok) {
    if (in_array($errno, [1451, 1217], true)) {
        http_response_code(409);
        $msg = 'Impossibile eliminare: lingua collegata a certificazioni o profili studente.';
    } elseif ($errno === 1062) {
        http_response_code(409);
        $msg = 'Lingua già presente.';
    } else {
        http_response_code(500);
    }
}
echo $msg;
