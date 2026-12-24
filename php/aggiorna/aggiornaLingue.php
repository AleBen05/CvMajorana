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
    // Inserisce la nuova lingua insieme alle voci di sistema "Nessuna" e "Altro" in certificazioniLingua
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare('INSERT INTO lingue (nomeLingua) VALUES (?)');
        if (!$stmt) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        $stmt->bind_param('s', $nomeLingua);
        executeStmtOrThrow($stmt, $conn);
        $stmt->close();

        $certStmt = $conn->prepare('INSERT IGNORE INTO certificazioniLingua (nomeCertificazione, nomeLingua) VALUES (?, ?)');
        if (!$certStmt) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        foreach (['Nessuna', 'Altro'] as $sysCert) {
            $certStmt->bind_param('ss', $sysCert, $nomeLingua);
            executeStmtOrThrow($certStmt, $conn);
        }
        $certStmt->close();

        if (!$conn->commit()) {
            throw new RuntimeException($conn->error ?: 'Errore commit.', (int)$conn->errno);
        }
    } catch (Throwable $e) {
        $conn->rollback();
        $errno = (int)$e->getCode();
        mysqli_close($conn);
        if ($errno === 1062) {
            http_response_code(409);
            exit('Lingua già presente.');
        }
        if ($errno === 1406) {
            http_response_code(400);
            exit('Il nome della lingua supera la lunghezza massima consentita.');
        }
        http_response_code(500);
        exit("Errore durante l'inserimento.");
    }
    mysqli_close($conn);
    exit('Inserimento avvenuto con successo.');
} elseif ($nomeLinguaOld === 'del') {
    // Blocca l'eliminazione se la lingua è usata da studenti o ha certificazioni non di sistema
    $chkParla = $conn->prepare('SELECT COUNT(*) AS cnt FROM parla WHERE nomeLingua = ?');
    if (!$chkParla) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $chkParla->bind_param('s', $nomeLingua);
    $chkParla->execute();
    $cntParla = (int)($chkParla->get_result()->fetch_assoc()['cnt'] ?? 0);
    $chkParla->close();

    if ($cntParla > 0) {
        mysqli_close($conn);
        http_response_code(409);
        exit('Impossibile eliminare: lingua associata a uno o più studenti.');
    }

    $chkCert = $conn->prepare("SELECT COUNT(*) AS cnt FROM certificazioniLingua WHERE nomeLingua = ? AND LOWER(nomeCertificazione) NOT IN ('nessuna', 'altro')");
    if (!$chkCert) {
        mysqli_close($conn);
        http_response_code(500);
        exit('Errore interno del server.');
    }
    $chkCert->bind_param('s', $nomeLingua);
    $chkCert->execute();
    $cntCert = (int)($chkCert->get_result()->fetch_assoc()['cnt'] ?? 0);
    $chkCert->close();

    if ($cntCert > 0) {
        mysqli_close($conn);
        http_response_code(409);
        exit('Impossibile eliminare: rimuovi prima le certificazioni personalizzate associate a questa lingua.');
    }

    // Rimuove in transazione le sole voci di sistema ("Nessuna" / "Altro") e poi la lingua
    $conn->begin_transaction();
    try {
        $delSys = $conn->prepare("DELETE FROM certificazioniLingua WHERE nomeLingua = ? AND LOWER(nomeCertificazione) IN ('nessuna', 'altro')");
        if (!$delSys) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        $delSys->bind_param('s', $nomeLingua);
        executeStmtOrThrow($delSys, $conn);
        $delSys->close();

        $delLang = $conn->prepare('DELETE FROM lingue WHERE nomeLingua = ?');
        if (!$delLang) {
            throw new RuntimeException($conn->error, (int)$conn->errno);
        }
        $delLang->bind_param('s', $nomeLingua);
        executeStmtOrThrow($delLang, $conn);
        $deletedRows = $delLang->affected_rows;
        $delLang->close();

        if ($deletedRows === 0) {
            $conn->rollback();
            mysqli_close($conn);
            http_response_code(404);
            exit('Lingua non trovata.');
        }

        if (!$conn->commit()) {
            throw new RuntimeException($conn->error ?: 'Errore commit.', (int)$conn->errno);
        }
    } catch (Throwable $e) {
        $conn->rollback();
        $errno = (int)$e->getCode();
        mysqli_close($conn);
        if (in_array($errno, [1451, 1217], true)) {
            http_response_code(409);
            exit('Impossibile eliminare: lingua collegata a certificazioni o profili studente.');
        }
        http_response_code(500);
        exit('Errore durante la cancellazione.');
    }
    mysqli_close($conn);
    exit('Cancellazione avvenuta con successo.');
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
    } elseif ($errno === 1406) {
        http_response_code(400);
        $msg = 'Il nome della lingua supera la lunghezza massima consentita.';
    } else {
        http_response_code(500);
    }
}
echo $msg;
