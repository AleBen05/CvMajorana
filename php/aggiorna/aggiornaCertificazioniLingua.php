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

if ($nomeCertificazioneOld !== 'del' && in_array(strtolower($nomeCertificazione), ['add', 'del'], true)) {
    http_response_code(400);
    exit('Nome non consentito.');
}

// Protegge le voci di sistema richieste dal form studenti ("Nessuna" e "Altro")
$protectedNames = ['nessuna', 'altro'];
if (
    ($nomeCertificazioneOld === 'del' && in_array(strtolower($nomeCertificazione), $protectedNames, true))
    || ($nomeCertificazioneOld !== 'add' && $nomeCertificazioneOld !== 'del' && in_array(strtolower($nomeCertificazioneOld), $protectedNames, true))
) {
    http_response_code(400);
    exit('Le voci di sistema "Nessuna" e "Altro" non possono essere modificate o eliminate.');
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    exit('Connessione al database fallita.');
}

if ($nomeCertificazioneOld === 'add') {
    $stmt = $conn->prepare('INSERT INTO certificazioniLingua (nomeCertificazione, nomeLingua) VALUES (?, ?)');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('ss', $nomeCertificazione, $nomeLingua);
    $ok = $stmt->execute();
    $errno = (int)($stmt->errno ?: $conn->errno);
    $stmt->close();
    mysqli_close($conn);

    if (!$ok) {
        if ($errno === 1062) {
            http_response_code(409);
            exit('Certificazione già presente per questa lingua.');
        }
        if ($errno === 1452) {
            http_response_code(400);
            exit('Lingua selezionata non valida.');
        }
        if ($errno === 1406) {
            http_response_code(400);
            exit('Il nome della certificazione supera la lunghezza massima consentita.');
        }
        http_response_code(500);
        exit("Errore durante l'inserimento.");
    }
    exit('Certificazione linguistica aggiunta con successo.');
}

if ($nomeCertificazioneOld === 'del') {
    $chkStmt = $conn->prepare('SELECT COUNT(*) AS cnt FROM parla WHERE nomeLingua = ? AND certificazioni = ?');
    if (!$chkStmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $chkStmt->bind_param('ss', $nomeLingua, $nomeCertificazione);
    $chkStmt->execute();
    $cntRow = $chkStmt->get_result()->fetch_assoc();
    $chkStmt->close();

    if ((int)($cntRow['cnt'] ?? 0) > 0) {
        mysqli_close($conn);
        http_response_code(409);
        exit('Impossibile eliminare: certificazione linguistica associata a uno o più studenti.');
    }

    $stmt = $conn->prepare('DELETE FROM certificazioniLingua WHERE nomeCertificazione = ? AND nomeLingua = ?');
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $stmt->bind_param('ss', $nomeCertificazione, $nomeLingua);
    $ok = $stmt->execute();
    $affected = $stmt->affected_rows;
    $stmt->close();
    mysqli_close($conn);

    if (!$ok) {
        http_response_code(500);
        exit('Errore durante la cancellazione.');
    }
    if ($affected === 0) {
        http_response_code(404);
        exit('Certificazione linguistica non trovata.');
    }
    exit('Certificazione linguistica eliminata con successo.');
}

// Rinomina in transazione aggiornando anche eventuali profili studenti in parla.certificazioni
$conn->begin_transaction();
try {
    $stmt = $conn->prepare('UPDATE certificazioniLingua SET nomeCertificazione = ? WHERE nomeCertificazione = ? AND nomeLingua = ?');
    if (!$stmt) {
        throw new RuntimeException($conn->error, (int)$conn->errno);
    }
    $stmt->bind_param('sss', $nomeCertificazione, $nomeCertificazioneOld, $nomeLingua);
    executeStmtOrThrow($stmt, $conn);
    $stmt->close();

    $updParla = $conn->prepare('UPDATE parla SET certificazioni = ? WHERE nomeLingua = ? AND certificazioni = ?');
    if (!$updParla) {
        throw new RuntimeException($conn->error, (int)$conn->errno);
    }
    $updParla->bind_param('sss', $nomeCertificazione, $nomeLingua, $nomeCertificazioneOld);
    executeStmtOrThrow($updParla, $conn);
    $updParla->close();

    if (!$conn->commit()) {
        throw new RuntimeException($conn->error, (int)$conn->errno);
    }
} catch (Throwable $e) {
    $conn->rollback();
    $errno = (int)$e->getCode();
    mysqli_close($conn);

    if ($errno === 1062) {
        http_response_code(409);
        exit('Certificazione già presente per questa lingua.');
    }
    if ($errno === 1406) {
        http_response_code(400);
        exit('Il nome della certificazione supera la lunghezza massima consentita.');
    }
    http_response_code(500);
    exit('Errore durante la modifica.');
}

mysqli_close($conn);
echo 'Certificazione linguistica modificata con successo.';
