<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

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

$stmt = $conn->prepare('SELECT nomeCompetenza, descrizioneCompetenza FROM competenze WHERE nomeIndirizzo = ? ORDER BY nomeCompetenza ASC');
if (!$stmt) {
    mysqli_close($conn);
    http_response_code(500);
    exit('Errore interno del server.');
}
$stmt->bind_param('s', $indirizzo);
$stmt->execute();
$result = $stmt->get_result();

$cont = 0;
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $nome = e($row['nomeCompetenza']);
        $desc = e($row['descrizioneCompetenza']);
        echo "<div class=\"form-check\">";
        echo "<input class=\"form-check-input\" type=\"checkbox\" value=\"{$nome}\" id=\"competenza{$cont}\" name=\"competenze[]\">";
        echo "<label class=\"form-check-label\" for=\"competenza{$cont}\">{$desc}</label>";
        echo "</div>";
        $cont++;
    }
}

$stmt->close();
mysqli_close($conn);
