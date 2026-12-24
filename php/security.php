<?php

declare(strict_types=1);

/**
 * Invia intestazioni HTTP di sicurezza standard sulle risposte web.
 */
function sendSecurityHeaders(): void
{
    if (PHP_SAPI === 'cli' || headers_sent()) {
        return;
    }

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

sendSecurityHeaders();

/**
 * Avvia una sessione PHP con impostazioni di sicurezza per il cookie.
 */
function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443)
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    );

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/**
 * Azzera completamente la sessione corrente e il relativo cookie (es. account rimosso/rinominato).
 */
function clearUserSession(): void
{
    startSecureSession();
    $_SESSION = [];
    if (PHP_SAPI !== 'cli' && !headers_sent() && ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => (bool)$params['secure'],
            'httponly' => (bool)$params['httponly'],
            'samesite' => $params['samesite'] ?: 'Lax',
        ]);
    }
    session_destroy();
}

/**
 * Escape sicuro per output HTML/attributi contro XSS.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Restituisce (o genera) il token CSRF associato alla sessione corrente.
 */
function csrfToken(): string
{
    startSecureSession();
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Restituisce il campo HTML hidden contenente il token CSRF.
 */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

/**
 * Verifica il token CSRF inviato via POST o header X-CSRF-Token.
 */
function verifyCsrfToken(?string $token = null): bool
{
    startSecureSession();
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        return false;
    }

    if ($token === null) {
        $token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    }

    if (!is_string($token) || $token === '') {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Termina la richiesta con 403 se il token CSRF non è valido.
 */
function requireValidCsrf(bool $asJson = false, string $assetPrefix = '..'): void
{
    if (verifyCsrfToken()) {
        return;
    }

    if ($asJson) {
        http_response_code(403);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success' => false, 'message' => 'Token di sicurezza non valido. Ricarica la pagina e riprova.']);
        exit;
    }

    renderErrorPage(
        403,
        'Richiesta non valida',
        'Token di sicurezza mancante o scaduto. Ricarica la pagina e riprova.',
        $assetPrefix . '/index.html',
        'Torna alla home',
        $assetPrefix
    );
}

/**
 * Termina la richiesta con 403 in testo semplice (per endpoint AJAX testuali, es. toast admin).
 */
function requireValidCsrfText(): void
{
    if (verifyCsrfToken()) {
        return;
    }

    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Token di sicurezza mancante o scaduto. Ricarica la pagina e riprova.');
}

/**
 * Renderizza una pagina HTML di errore coerente con Bootstrap e termina lo script.
 */
function renderErrorPage(
    int $statusCode,
    string $title,
    string $message,
    string $backHref = '../index.html',
    string $backLabel = 'Torna alla home',
    string $assetPrefix = '..'
): never {
    http_response_code($statusCode);
    if (PHP_SAPI !== 'cli' && !headers_sent()) {
        header('Content-Type: text/html; charset=UTF-8');
    }

    $prefix = rtrim($assetPrefix, '/');
    $alertClass = $statusCode >= 500 ? 'alert-danger' : 'alert-warning';
    $titleEsc = e($title);
    $messageEsc = e($message);
    $backHrefEsc = e($backHref);
    $backLabelEsc = e($backLabel);
    $homeHrefEsc = e($prefix . '/index.html');

    echo <<<HTML
<!doctype html>
<html lang="it">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="{$prefix}/images/logoMajorana.webp" type="image/webp">
  <title>CVMajorana - {$titleEsc}</title>
  <link href="{$prefix}/bootstrap/css/bootstrap.min.css?v=5.3.9" rel="stylesheet">
  <style>
    body {
      min-width: 310px;
    }
    .custom-col {
      flex: 0 0 auto;
      width: 612px;
      max-width: 100%;
    }
    .custom-side {
      flex-grow: 1;
    }
  </style>
</head>

<body>
  <nav class="navbar bg-body-tertiary">
    <div class="container">
      <div class="navbar-brand">
        <img src="{$prefix}/images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30" class="d-inline-block align-text-top" style="cursor: pointer;">
        <span class="fw-bold d-none d-sm-inline">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span id="home" style="cursor: pointer;">CVMajorana</span>
      </div>
      <a class="btn btn-primary" href="{$homeHrefEsc}">Home</a>
    </div>
  </nav>
  <div class="container">
    <div class="row">
      <div class="col custom-side"></div>
      <div class="col custom-col mt-5">
        <div class="d-flex justify-content-center mb-3">
          <img src="{$prefix}/images/logoMajorana.webp" alt="Logo Majorana" style="width: 5rem;">
        </div>
        <div class="card border-2 shadow-sm">
          <div class="card-body p-4 text-center">
            <h1 class="h3 mb-3">{$titleEsc}</h1>
            <div class="alert {$alertClass} mb-4" role="alert">
              {$messageEsc}
            </div>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
              <a class="btn btn-primary" href="{$backHrefEsc}">{$backLabelEsc}</a>
              <a class="btn btn-outline-secondary" href="{$homeHrefEsc}">Home</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col custom-side"></div>
    </div>
  </div>
  <script src="{$prefix}/bootstrap/js/bootstrap.bundle.min.js?v=5.3.9"></script>
  <script src="{$prefix}/javascript/linkNavBar.js"></script>
</body>

</html>
HTML;
    exit;
}

/**
 * Restituisce l'indirizzo IP del client (troncato a 45 caratteri per IPv4/IPv6).
 */
function getClientIp(): string
{
    $ip = trim((string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    if ($ip === '') {
        return 'unknown';
    }
    return substr($ip, 0, 45);
}

/**
 * Verifica se l'azione/chiave ha raggiunto il limite massimo di tentativi nella finestra temporale.
 * Fail-open se la tabella rate_limits non è ancora presente sul database.
 */
function isRateLimited(mysqli $conn, string $action, string $key, int $maxAttempts, int $windowSeconds): bool
{
    $stmt = $conn->prepare(
        'SELECT COUNT(*) AS attempts
         FROM rate_limits
         WHERE action = ?
           AND rateKey = ?
           AND attemptedAt >= DATE_SUB(NOW(), INTERVAL ? SECOND)'
    );
    if (!$stmt) {
        return false;
    }

    $normalizedKey = substr(strtolower(trim($key)), 0, 255);
    $stmt->bind_param('ssi', $action, $normalizedKey, $windowSeconds);
    if (!$stmt->execute()) {
        $stmt->close();
        return false;
    }
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return ((int)($row['attempts'] ?? 0)) >= $maxAttempts;
}

/**
 * Registra un tentativo per il rate limiting e pulisce le righe più vecchie di 2 ore.
 */
function recordRateLimitAttempt(mysqli $conn, string $action, string $key): void
{
    $normalizedKey = substr(strtolower(trim($key)), 0, 255);
    $stmt = $conn->prepare('INSERT INTO rate_limits (action, rateKey, attemptedAt) VALUES (?, ?, NOW())');
    if ($stmt) {
        $stmt->bind_param('ss', $action, $normalizedKey);
        $stmt->execute();
        $stmt->close();
    }

    // Pulizia periodica delle righe scadute
    @$conn->query('DELETE FROM rate_limits WHERE attemptedAt < DATE_SUB(NOW(), INTERVAL 2 HOUR)');
}

/**
 * Azzera i tentativi registrati per una specifica azione/chiave (es. dopo login riuscito).
 */
function clearRateLimitAttempts(mysqli $conn, string $action, string $key): void
{
    $normalizedKey = substr(strtolower(trim($key)), 0, 255);
    $stmt = $conn->prepare('DELETE FROM rate_limits WHERE action = ? AND rateKey = ?');
    if ($stmt) {
        $stmt->bind_param('ss', $action, $normalizedKey);
        $stmt->execute();
        $stmt->close();
    }
}

/**
 * Genera un token casuale crittograficamente sicuro (esadecimale).
 */
function generateSecureToken(int $bytes = 32): string
{
    return bin2hex(random_bytes($bytes));
}

/**
 * Restituisce una stringa versione (timestamp filemtime) per il cache-busting degli asset statici.
 */
function assetVersion(string $relativePath): string
{
    $root = dirname(__DIR__);
    $fullPath = $root . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($relativePath, '/\\'));
    $mtime = @filemtime($fullPath);
    return $mtime !== false ? (string)$mtime : '1';
}

/**
 * Formatta nome/cognome in Title Case rispettando i caratteri accentati UTF-8.
 */
function formatPersonName(string $raw): string
{
    $trimmed = trim($raw);
    if ($trimmed === '') {
        return '';
    }
    if (function_exists('mb_convert_case')) {
        return mb_convert_case($trimmed, MB_CASE_TITLE, 'UTF-8');
    }
    return ucwords(strtolower($trimmed));
}

/**
 * Invia un'email in formato testo UTF-8 con intestazioni standard dell'applicazione.
 */
function sendAppEmail(string $to, string $subject, string $body): bool
{
    $headers = "From: CVMajorana <CVMajorana@majorana.org>\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/plain; charset=UTF-8\r\n";
    $headers .= "Content-Language: it-IT\r\n";

    return mail($to, $subject, $body, $headers);
}

/**
 * Chiave simmetrica derivata dalla configurazione per cifrare i token pubblici degli studenti.
 */
function studentPublicTokenKey(): string
{
    global $dbpwd, $dbname;
    $seed = (defined('APP_TOKEN_SECRET') && is_string(APP_TOKEN_SECRET) && APP_TOKEN_SECRET !== '')
        ? APP_TOKEN_SECRET
        : ((string)($dbpwd ?? '') . '|' . (string)($dbname ?? '') . '|cvmajorana_public_student_v1');
    return hash('sha256', $seed, true);
}

/**
 * Codifica l'email studente in un token opaco cifrato e autenticato (evita di esporre l'email nel DOM pubblico).
 */
function encodeStudentPublicToken(string $email): string
{
    $key = studentPublicTokenKey();
    if (function_exists('openssl_encrypt')) {
        $iv = random_bytes(16);
        $cipher = openssl_encrypt($email, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
        if ($cipher !== false) {
            $mac = hash_hmac('sha256', $iv . $cipher, $key, true);
            return rtrim(strtr(base64_encode($iv . $mac . $cipher), '+/', '-_'), '=');
        }
    }
    $mac = hash_hmac('sha256', $email, $key, true);
    return rtrim(strtr(base64_encode($mac . $email), '+/', '-_'), '=');
}

/**
 * Decodifica e verifica un token pubblico studente, restituendo l'email originale o null se non valido.
 */
function decodeStudentPublicToken(string $token): ?string
{
    $token = trim($token);
    if ($token === '') {
        return null;
    }
    $pad = strlen($token) % 4;
    if ($pad > 0) {
        $token .= str_repeat('=', 4 - $pad);
    }
    $raw = base64_decode(strtr($token, '-_', '+/'), true);
    if ($raw === false) {
        return null;
    }

    $key = studentPublicTokenKey();
    if (function_exists('openssl_decrypt') && strlen($raw) > 48) {
        $iv = substr($raw, 0, 16);
        $mac = substr($raw, 16, 32);
        $cipher = substr($raw, 48);
        $expectedMac = hash_hmac('sha256', $iv . $cipher, $key, true);
        if (hash_equals($expectedMac, $mac)) {
            $plain = openssl_decrypt($cipher, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
            return ($plain !== false && $plain !== '') ? $plain : null;
        }
        return null;
    }

    if (strlen($raw) > 32) {
        $mac = substr($raw, 0, 32);
        $plain = substr($raw, 32);
        $expectedMac = hash_hmac('sha256', $plain, $key, true);
        if (hash_equals($expectedMac, $mac) && $plain !== '') {
            return $plain;
        }
    }
    return null;
}

/**
 * Restituisce l'URL base dell'applicazione (senza slash finale).
 * Configurabile tramite la costante APP_BASE_URL in php/config.php.
 */
function appBaseUrl(): string
{
    if (defined('APP_BASE_URL') && is_string(APP_BASE_URL) && trim(APP_BASE_URL) !== '') {
        return rtrim(trim(APP_BASE_URL), '/');
    }

    return 'https://cvmajorana.altervista.org';
}

/**
 * Valida i campi principali del profilo studente (lato server).
 * Restituisce null se valido, oppure un messaggio d'errore leggibile in italiano.
 */
function validateStudentProfileData(
    string $nome,
    string $cognome,
    string $regione,
    string $provincia,
    string $dataNascita,
    string $indirizzoScolastico,
    array $postData
): ?string {
    if ($nome === '' || $cognome === '' || $regione === '' || $provincia === '' || $indirizzoScolastico === '') {
        return 'Compila tutti i campi obbligatori (nome, cognome, regione, provincia e indirizzo scolastico).';
    }

    // Verifica formato data di nascita e età minima 16 anni
    $birthDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dataNascita);
    $birthErrors = DateTimeImmutable::getLastErrors();
    if (
        !$birthDate
        || ($birthErrors !== false && ($birthErrors['warning_count'] > 0 || $birthErrors['error_count'] > 0))
    ) {
        return 'Data di nascita non valida.';
    }

    $today = new DateTimeImmutable('today');
    $age = $birthDate->diff($today)->y;
    if ($birthDate > $today || $age < 16 || $age > 100) {
        return 'La data di nascita deve corrispondere a un\'età compresa tra 16 e 100 anni.';
    }

    // Almeno una competenza linguistica obbligatoria e livello valido
    $allowedLivelli = ['Principiante', 'Intermedio', 'Avanzato', 'Madrelingua'];
    $lingue = is_array($postData['lingua'] ?? null) ? $postData['lingua'] : [];
    $livelli = is_array($postData['livello'] ?? null) ? $postData['livello'] : [];
    $validLangs = 0;
    foreach ($lingue as $key => $lang) {
        if (trim((string)$lang) !== '') {
            $liv = trim((string)($livelli[$key] ?? ''));
            if (!in_array($liv, $allowedLivelli, true)) {
                return 'Seleziona un livello valido per ogni competenza linguistica.';
            }
            $validLangs++;
        }
    }
    if ($validLangs < 1) {
        return 'Inserisci almeno una competenza linguistica.';
    }

    // Almeno un'esperienza lavorativa/PCTO obbligatoria e date coerenti
    $aziende = is_array($postData['azienda'] ?? null) ? $postData['azienda'] : [];
    $dateInizio = is_array($postData['dataInizio'] ?? null) ? $postData['dataInizio'] : [];
    $dateFine = is_array($postData['dataFine'] ?? null) ? $postData['dataFine'] : [];
    $validExps = 0;
    foreach ($aziende as $key => $azienda) {
        $aziendaVal = trim((string)$azienda);
        $di = trim((string)($dateInizio[$key] ?? ''));
        $df = trim((string)($dateFine[$key] ?? ''));
        if ($aziendaVal === '' && $di === '' && $df === '') {
            continue;
        }
        if ($aziendaVal === '' || $di === '' || $df === '') {
            return 'Completa azienda, data di inizio e data di fine per ogni esperienza lavorativa.';
        }
        $dStart = DateTimeImmutable::createFromFormat('!Y-m-d', $di);
        $dStartErr = DateTimeImmutable::getLastErrors();
        $dEnd = DateTimeImmutable::createFromFormat('!Y-m-d', $df);
        $dEndErr = DateTimeImmutable::getLastErrors();
        if (
            !$dStart || !$dEnd
            || ($dStartErr !== false && ($dStartErr['warning_count'] > 0 || $dStartErr['error_count'] > 0))
            || ($dEndErr !== false && ($dEndErr['warning_count'] > 0 || $dEndErr['error_count'] > 0))
        ) {
            return 'Una delle date inserite nelle esperienze lavorative non è valida.';
        }
        if ($dStart > $dEnd) {
            return 'La data di inizio di un\'esperienza lavorativa non può essere successiva alla data di fine.';
        }
        $validExps++;
    }
    if ($validExps < 1) {
        return 'Inserisci almeno un\'esperienza lavorativa o PCTO.';
    }

    // Se è selezionata un'università (diversa da Nessuna), facoltà e status sono obbligatori
    $allowedStatusUni = ['Laurea Triennale', 'Laurea Magistrale', 'Laurea in corso'];
    $universitaList = is_array($postData['universita'] ?? null) ? $postData['universita'] : [];
    $facoltaList = is_array($postData['facoltaUniversita'] ?? null) ? $postData['facoltaUniversita'] : [];
    $statusList = is_array($postData['statusUniversita'] ?? null) ? $postData['statusUniversita'] : [];
    foreach ($universitaList as $key => $uni) {
        $uniVal = trim((string)$uni);
        if ($uniVal !== '' && $uniVal !== 'Nessuna') {
            $facVal = trim((string)($facoltaList[$key] ?? ''));
            $statVal = trim((string)($statusList[$key] ?? ''));
            if ($facVal === '') {
                return 'Inserisci la facoltà per ogni università selezionata.';
            }
            if (!in_array($statVal, $allowedStatusUni, true)) {
                return 'Seleziona uno status valido per ogni percorso universitario.';
            }
        }
    }

    return null;
}

/**
 * Verifica i requisiti minimi di complessità della password.
 * Almeno 8 caratteri, una maiuscola, un numero, un carattere speciale, nessuno spazio.
 */
function isValidPassword(string $password): bool
{
    if (strlen($password) < 8) {
        return false;
    }
    if (preg_match('/\s/', $password)) {
        return false;
    }
    if (!preg_match('/[A-Z]/', $password)) {
        return false;
    }
    if (!preg_match('/[0-9]/', $password)) {
        return false;
    }
    if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
        return false;
    }
    return true;
}

/**
 * Verifica una password supportando password_hash() e migrando automaticamente
 * eventuali vecchi hash MD5 legacy al primo accesso valido.
 * Nota DB: la colonna studenti.password deve essere VARCHAR(255).
 */
function verifyPasswordWithLegacyUpgrade(mysqli $conn, string $email, string $plainPassword, ?string $storedHash): bool
{
    if ($storedHash === null || $storedHash === '') {
        return false;
    }

    if (password_verify($plainPassword, $storedHash)) {
        if (password_needs_rehash($storedHash, PASSWORD_DEFAULT)) {
            $newHash = password_hash($plainPassword, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('UPDATE studenti SET password = ? WHERE email = ?');
            if ($stmt) {
                $stmt->bind_param('ss', $newHash, $email);
                $stmt->execute();
                $stmt->close();
            }
        }
        return true;
    }

    // Compatibilità temporanea con vecchi hash MD5 (32 caratteri esadecimali)
    if (preg_match('/^[a-f0-9]{32}$/i', $storedHash) && hash_equals(strtolower($storedHash), md5($plainPassword))) {
        $newHash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('UPDATE studenti SET password = ? WHERE email = ?');
        if ($stmt) {
            $stmt->bind_param('ss', $newHash, $email);
            $stmt->execute();
            $stmt->close();
        }
        return true;
    }

    return false;
}

/**
 * Apre una connessione mysqli con charset utf8mb4.
 */
function openDbConnection(string $dbhost, string $dbuser, string $dbpwd, string $dbname): ?mysqli
{
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = @mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
    if (!$conn) {
        return null;
    }
    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}

/**
 * Esegue uno statement preparato e lancia RuntimeException con codice errore MySQL in caso di fallimento.
 * Necessario perché openDbConnection() usa MYSQLI_REPORT_OFF.
 */
function executeStmtOrThrow(mysqli_stmt|false $stmt, mysqli $conn): void
{
    if (!$stmt) {
        throw new RuntimeException($conn->error ?: 'Errore preparazione query.', (int)$conn->errno);
    }
    if (!$stmt->execute()) {
        $errno = (int)($stmt->errno ?: $conn->errno);
        $error = $stmt->error ?: $conn->error ?: 'Errore esecuzione query.';
        $stmt->close();
        throw new RuntimeException($error, $errno);
    }
}
