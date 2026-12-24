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

$mode = (string)($_POST['mode'] ?? 'single');
$targetEmail = trim((string)($_POST['email'] ?? ''));
$rawBatchEmails = $_POST['emails'] ?? [];

if (!in_array($mode, ['single', 'batch', 'all', 'update_single', 'update_batch', 'update_all'], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Modalità non valida.']);
    exit;
}

if (in_array($mode, ['single', 'update_single'], true) && ($targetEmail === '' || strtolower($targetEmail) === 'admin')) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Account studente non valido.']);
    exit;
}

$batchEmails = [];
if (in_array($mode, ['batch', 'update_batch'], true)) {
    if (is_string($rawBatchEmails)) {
        $decoded = json_decode($rawBatchEmails, true);
        $rawBatchEmails = is_array($decoded) ? $decoded : [];
    }
    if (is_array($rawBatchEmails)) {
        foreach ($rawBatchEmails as $item) {
            $em = trim((string)$item);
            if ($em !== '' && strtolower($em) !== 'admin') {
                $batchEmails[] = $em;
            }
        }
    }
    $batchEmails = array_values(array_unique($batchEmails));
    if (count($batchEmails) === 0 || count($batchEmails) > 10) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Elenco studenti del lotto non valido.']);
        exit;
    }
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Connessione al database fallita.']);
    exit;
}

function generateUniqueReminderToken(mysqli $conn): string
{
    $checkStmt = $conn->prepare('SELECT COUNT(*) AS count FROM studenti WHERE emailToken = ?');
    if (!$checkStmt) {
        throw new RuntimeException('Errore preparazione verifica token.');
    }

    do {
        $token = generateSecureToken(32);
        $checkStmt->bind_param('s', $token);
        $checkStmt->execute();
        $row = $checkStmt->get_result()->fetch_assoc();
        $count = (int)($row['count'] ?? 0);
    } while ($count > 0);

    $checkStmt->close();
    return $token;
}

if (in_array($mode, ['single', 'update_single'], true)) {
    $stmt = $conn->prepare(
        "SELECT email, emailPersonale, emailToken, nome, cognome, password
         FROM studenti
         WHERE email = ? AND email <> 'admin'
         LIMIT 1"
    );
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Errore interno del server.']);
        exit;
    }
    $stmt->bind_param('s', $targetEmail);
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
} elseif (in_array($mode, ['batch', 'update_batch'], true)) {
    $placeholders = implode(', ', array_fill(0, count($batchEmails), '?'));
    $stmt = $conn->prepare(
        "SELECT email, emailPersonale, emailToken, nome, cognome, password
         FROM studenti
         WHERE email IN ({$placeholders}) AND email <> 'admin'"
    );
    if (!$stmt) {
        mysqli_close($conn);
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Errore interno del server.']);
        exit;
    }
    $types = str_repeat('s', count($batchEmails));
    $stmt->bind_param($types, ...$batchEmails);
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
} elseif ($mode === 'update_all') {
    $res = mysqli_query(
        $conn,
        "SELECT email, emailPersonale, emailToken, nome, cognome, password
         FROM studenti
         WHERE email <> 'admin'
           AND nome IS NOT NULL AND nome <> ''
           AND password IS NOT NULL AND password <> ''
           AND (emailToken IS NULL OR emailToken = '')"
    );
    $rows = [];
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $rows[] = $r;
        }
        mysqli_free_result($res);
    }
} else {
    $res = mysqli_query(
        $conn,
        "SELECT email, emailPersonale, emailToken, nome, cognome, password
         FROM studenti
         WHERE email <> 'admin'
           AND (
             nome IS NULL OR nome = ''
             OR password IS NULL OR password = ''
             OR (emailToken IS NOT NULL AND emailToken <> '')
           )"
    );
    $rows = [];
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $rows[] = $r;
        }
        mysqli_free_result($res);
    }
}

if (count($rows) === 0) {
    mysqli_close($conn);
    echo json_encode([
        'success' => true,
        'sent' => 0,
        'failed' => 0,
        'skipped' => 0,
        'message' => match ($mode) {
            'single', 'update_single' => 'Studente non trovato.',
            'update_all' => 'Nessuno studente attivo presente.',
            default => 'Nessuno studente in attesa di completamento o verifica.',
        },
    ]);
    exit;
}

$isUpdateMode = in_array($mode, ['update_single', 'update_batch', 'update_all'], true);
$updateStmt = null;
if (!$isUpdateMode) {
    $updateStmt = $conn->prepare(
        'UPDATE studenti
         SET emailToken = ?, emailTokenExpiresAt = DATE_ADD(NOW(), INTERVAL 48 HOUR)
         WHERE email = ?'
    );
    if (!$updateStmt) {
        mysqli_close($conn);
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Errore interno del server.']);
        exit;
    }
}

$sent = 0;
$failed = 0;
$skipped = 0;
$failedDetails = [];
$totalRows = count($rows);

if ($totalRows > 1 && function_exists('set_time_limit')) {
    @set_time_limit(max(60, $totalRows * 3));
}

$isFullBulkMode = in_array($mode, ['all', 'update_all'], true);

foreach ($rows as $index => $row) {
    // Micro-pausa tra invii nello stesso mini-lotto (250ms), o pausa più ampia nel fallback batch completo
    if ($index > 0 && $totalRows > 1) {
        usleep($isFullBulkMode ? 1500000 : 250000);
    }

    $emailScol = (string)$row['email'];
    $emailPers = trim((string)($row['emailPersonale'] ?? ''));
    $nome = trim((string)($row['nome'] ?? ''));
    $hasPassword = !empty($row['password']);
    $hasToken = trim((string)($row['emailToken'] ?? '')) !== '';
    $isAttivo = ($nome !== '' && $hasPassword && !$hasToken);

    $ok = false;
    $mailError = '';
    if (function_exists('error_clear_last')) {
        error_clear_last();
    }

    if ($isUpdateMode) {
        if (!$isAttivo) {
            $skipped++;
            continue;
        }
        // Per gli ex studenti preferisce l'email personale verificata, altrimenti quella scolastica
        $destEmail = ($emailPers !== '' && filter_var($emailPers, FILTER_VALIDATE_EMAIL) !== false)
            ? $emailPers
            : $emailScol;
        if ($destEmail === '' || filter_var($destEmail, FILTER_VALIDATE_EMAIL) === false) {
            $skipped++;
            continue;
        }

        $saluto = $nome !== '' ? "Ciao {$nome}! " : 'Ciao! ';
        $loginUrl = appBaseUrl() . '/login.php';
        $ok = sendActionEmail(
            $destEmail,
            'Promemoria: aggiorna il tuo CV su CVMajorana',
            'Il tuo profilo è aggiornato?',
            $saluto . 'Ti invitiamo ad accedere alla tua area personale su CVMajorana per verificare che i tuoi dati (esperienze lavorative, percorso universitario, certificazioni e recapiti) siano ancora aggiornati.',
            'Accedi e aggiorna',
            $loginUrl,
            'Un curriculum aggiornato aiuta le aziende a trovare il tuo profilo più facilmente. Se i tuoi dati sono già corretti, puoi ignorare questa email.'
        );
        if (!$ok) {
            $lastErr = error_get_last();
            $mailError = is_array($lastErr) && !empty($lastErr['message']) ? (string)$lastErr['message'] : 'mail() ha restituito false';
        }
    } else {
        // Account già attivo: niente promemoria di registrazione/verifica
        if ($isAttivo) {
            $skipped++;
            continue;
        }

        $needsProfile = ($nome === '' || !$hasPassword);
        $destEmail = $needsProfile ? $emailScol : $emailPers;
        if ($destEmail === '' || filter_var($destEmail, FILTER_VALIDATE_EMAIL) === false) {
            $skipped++;
            continue;
        }

        try {
            $newToken = generateUniqueReminderToken($conn);
        } catch (Throwable $e) {
            $failed++;
            $failedDetails[] = ['email' => $destEmail, 'error' => $e->getMessage()];
            continue;
        }

        $updateStmt->bind_param('ss', $newToken, $emailScol);
        if (!$updateStmt->execute()) {
            $failed++;
            $failedDetails[] = ['email' => $destEmail, 'error' => 'Errore aggiornamento token'];
            continue;
        }

        if ($needsProfile) {
            $actionUrl = appBaseUrl() . '/modulo.php?token=' . urlencode($newToken);
            $ok = sendActionEmail(
                $destEmail,
                'Promemoria: completa la registrazione su CVMajorana',
                'Completa la tua registrazione',
                'Hai iniziato la registrazione su CVMajorana ma non hai ancora completato la compilazione del tuo curriculum. Clicca sul pulsante qui sotto per riprendere da dove ti eri fermato.',
                'Completa la registrazione',
                $actionUrl,
                'Abbiamo rinnovato il tuo link: è valido per 48 ore. Se non desideri registrarti, puoi ignorare questa email.'
            );
        } else {
            $actionUrl = appBaseUrl() . '/php/checkMail.php?token=' . urlencode($newToken);
            $ok = sendActionEmail(
                $destEmail,
                'Promemoria: verifica la tua email su CVMajorana',
                'Verifica la tua email di contatto',
                'Il tuo curriculum su CVMajorana è pronto, ma il tuo indirizzo email personale non risulta ancora verificato. Confermalo cliccando sul pulsante qui sotto.',
                'Verifica email',
                $actionUrl,
                'Abbiamo rinnovato il tuo link: è valido per 48 ore. Se non hai richiesto tu questo account, puoi ignorare questa email.'
            );
        }
        if (!$ok) {
            $lastErr = error_get_last();
            $mailError = is_array($lastErr) && !empty($lastErr['message']) ? (string)$lastErr['message'] : 'mail() ha restituito false';
        }
    }

    if ($ok) {
        $sent++;
    } else {
        $failed++;
        $failedDetails[] = ['email' => $destEmail ?? $emailScol, 'error' => $mailError];
    }
}

if ($updateStmt) {
    $updateStmt->close();
}
mysqli_close($conn);

if ($sent === 0 && $failed > 0) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'sent' => $sent,
        'failed' => $failed,
        'skipped' => $skipped,
        'failedDetails' => $failedDetails,
        'message' => "Impossibile inviare il promemoria ({$failed} errori).",
    ]);
    exit;
}

if ($mode === 'single') {
    $msg = $sent > 0
        ? 'Promemoria inviato con successo (link rinnovato per 48 ore).'
        : 'Nessuna email inviata (account già attivo o email mancante).';
} elseif ($mode === 'update_single') {
    $msg = $sent > 0
        ? 'Promemoria di aggiornamento CV inviato con successo.'
        : 'Nessuna email inviata (account non attivo o email mancante).';
} else {
    $parts = ["{$sent} promemoria inviati"];
    if ($skipped > 0) {
        $parts[] = "{$skipped} saltati";
    }
    if ($failed > 0) {
        $parts[] = "{$failed} falliti";
    }
    $msg = implode(', ', $parts) . '.';
}

echo json_encode([
    'success' => true,
    'sent' => $sent,
    'failed' => $failed,
    'skipped' => $skipped,
    'failedDetails' => $failedDetails,
    'message' => $msg,
]);
exit;
