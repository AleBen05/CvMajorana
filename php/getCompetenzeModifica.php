<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

startSecureSession();

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    exit('Sessione non valida.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metodo non consentito.');
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    exit('Connessione al database fallita.');
}

$indirizzo = trim((string)($_POST['indirizzo'] ?? ''));
// Gli studenti possono leggere solo le proprie competenze; l'admin può indicare lo studente da modificare
if ($_SESSION['user'] === 'admin') {
    $email = trim((string)($_POST['email'] ?? ''));
} else {
    $email = (string)$_SESSION['user'];
}

$stmtp = $conn->prepare('SELECT nomeCompetenza FROM possiede WHERE email = ?');
$stmtp->bind_param('s', $email);
$stmtp->execute();
$resultp = $stmtp->get_result();
$competenzeUtente = [];
if ($resultp) {
    while ($rowp = $resultp->fetch_assoc()) {
        $competenzeUtente[] = $rowp['nomeCompetenza'];
    }
}
$stmtp->close();

$stmt = $conn->prepare('SELECT nomeCompetenza, descrizioneCompetenza FROM competenze WHERE nomeIndirizzo = ? ORDER BY nomeCompetenza ASC');
$stmt->bind_param('s', $indirizzo);
$stmt->execute();
$result = $stmt->get_result();

$cont = 0;
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $nomeRaw = $row['nomeCompetenza'];
        $nome = e($nomeRaw);
        $desc = e($row['descrizioneCompetenza']);
        $checked = in_array($nomeRaw, $competenzeUtente, true) ? ' checked' : '';
        echo "<div class=\"form-check\">";
        echo "<input class=\"form-check-input\" type=\"checkbox\" value=\"{$nome}\" id=\"competenza{$cont}\" name=\"competenze[]\"{$checked}>";
        echo "<label class=\"form-check-label\" for=\"competenza{$cont}\">{$desc}</label>";
        echo "</div>";
        $cont++;
    }
}

$stmt->close();
mysqli_close($conn);
