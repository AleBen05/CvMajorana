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
  <link href="{$prefix}/bootstrap/css/bootstrap.min.css" rel="stylesheet">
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
        <span class="font-weight-bold d-none d-sm-inline" id="5@Solution" style="font-weight: bold; cursor: pointer;">5@ Solutions</span>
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
  <script src="{$prefix}/bootstrap/js/bootstrap.bundle.min.js"></script>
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
