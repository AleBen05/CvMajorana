<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

header('Content-Type: application/json; charset=UTF-8');

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    echo json_encode(['error' => 'Connessione al database fallita.']);
    exit;
}

$sql = 'SELECT nomeCertificazione, nomeLingua FROM certificazioniLingua ORDER BY nomeLingua ASC, nomeCertificazione ASC';
$result = mysqli_query($conn, $sql);

$certificazioniPerLingua = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $lingua = $row['nomeLingua'];
        $nomeCertificazione = $row['nomeCertificazione'];
        if (!isset($certificazioniPerLingua[$lingua])) {
            $certificazioniPerLingua[$lingua] = [];
        }
        $certificazioniPerLingua[$lingua][] = $nomeCertificazione;
    }
}

mysqli_close($conn);
echo json_encode($certificazioniPerLingua);
exit;
