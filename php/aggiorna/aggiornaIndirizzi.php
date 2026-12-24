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

if (!isset($_POST['nomeIndirizzo'], $_POST['nomeIndirizzoOld'])) {
    http_response_code(400);
    exit('Parametri mancanti.');
}

$nomeIndirizzo = trim((string)$_POST['nomeIndirizzo']);
$nomeIndirizzoOld = trim((string)$_POST['nomeIndirizzoOld']);

if ($nomeIndirizzo === '') {
    http_response_code(400);
    exit("Il nome dell'indirizzo non può essere vuoto.");
}

if ($nomeIndirizzoOld !== 'del' && in_array(strtolower($nomeIndirizzo), ['add', 'del'], true)) {
    http_response_code(400);
    exit('Nome non consentito.');
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    exit('Connessione al database fallita.');
}

if ($nomeIndirizzoOld === 'add') {
    $stmt = $conn->prepare('INSERT INTO indirizzi (nomeIndirizzo) VALUES (?)');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('s', $nomeIndirizzo);
    $ok = $stmt->execute();
    $errno = (int)($stmt->errno ?: $conn->errno);
    $stmt->close();
    mysqli_close($conn);

    if (!$ok) {
        if ($errno === 1062) {
            http_response_code(409);
            exit('Indirizzo già presente.');
        }
        if ($errno === 1406) {
            http_response_code(400);
            exit("Il nome dell'indirizzo supera la lunghezza massima consentita.");
        }
        http_response_code(500);
        exit("Errore durante l'inserimento.");
    }
    exit('Indirizzo inserito con successo.');
}

if ($nomeIndirizzoOld === 'del') {
    $chkStmt = $conn->prepare('SELECT COUNT(*) AS cnt FROM studenti WHERE indirizzoScolastico = ?');
    if (!$chkStmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $chkStmt->bind_param('s', $nomeIndirizzo);
    $chkStmt->execute();
    $cntRow = $chkStmt->get_result()->fetch_assoc();
    $chkStmt->close();

    if ((int)($cntRow['cnt'] ?? 0) > 0) {
        mysqli_close($conn);
        http_response_code(409);
        exit('Impossibile eliminare: indirizzo associato a uno o più studenti.');
    }

    $stmt = $conn->prepare('DELETE FROM indirizzi WHERE nomeIndirizzo = ?');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('s', $nomeIndirizzo);
    $ok = $stmt->execute();
    $errno = (int)($stmt->errno ?: $conn->errno);
    $affected = $stmt->affected_rows;
    $stmt->close();
    mysqli_close($conn);

    if (!$ok) {
        if (in_array($errno, [1451, 1217], true)) {
            http_response_code(409);
            exit('Impossibile eliminare: indirizzo collegato a una o più competenze.');
        }
        http_response_code(500);
        exit('Errore durante la cancellazione.');
    }
    if ($affected === 0) {
        http_response_code(404);
        exit('Indirizzo non trovato.');
    }
    exit('Indirizzo eliminato con successo.');
}

// Rinomina indirizzo: aggiorna indirizzi (cascata su competenze) e gli studenti collegati
$conn->begin_transaction();
try {
    $stmt = $conn->prepare('UPDATE indirizzi SET nomeIndirizzo = ? WHERE nomeIndirizzo = ?');
    if (!$stmt) {
        throw new RuntimeException($conn->error, (int)$conn->errno);
    }
    $stmt->bind_param('ss', $nomeIndirizzo, $nomeIndirizzoOld);
    executeStmtOrThrow($stmt, $conn);
    $stmt->close();

    $updStud = $conn->prepare('UPDATE studenti SET indirizzoScolastico = ? WHERE indirizzoScolastico = ?');
    if (!$updStud) {
        throw new RuntimeException($conn->error, (int)$conn->errno);
    }
    $updStud->bind_param('ss', $nomeIndirizzo, $nomeIndirizzoOld);
    executeStmtOrThrow($updStud, $conn);
    $updStud->close();

    if (!$conn->commit()) {
        throw new RuntimeException($conn->error, (int)$conn->errno);
    }
} catch (Throwable $e) {
    $conn->rollback();
    $errno = (int)$e->getCode();
    mysqli_close($conn);

    if ($errno === 1062) {
        http_response_code(409);
        exit('Indirizzo già presente.');
    }
    if ($errno === 1406) {
        http_response_code(400);
        exit("Il nome dell'indirizzo supera la lunghezza massima consentita.");
    }
    http_response_code(500);
    exit('Errore durante la modifica.');
}

mysqli_close($conn);
echo 'Indirizzo modificato con successo.';
