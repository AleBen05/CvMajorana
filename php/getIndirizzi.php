<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

header('Content-Type: application/json; charset=UTF-8');

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    echo json_encode([]);
    exit;
}

$indirizzi = [];
$res = mysqli_query($conn, 'SELECT nomeIndirizzo FROM indirizzi ORDER BY nomeIndirizzo ASC');
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $indirizzi[] = (string)$row['nomeIndirizzo'];
    }
    mysqli_free_result($res);
}

mysqli_close($conn);
echo json_encode($indirizzi, JSON_UNESCAPED_UNICODE);
