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

requireValidCsrf(false);

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    exit('Connessione al database fallita.');
}

function creaAccordion(string $titolo, string $elemento, string $sql, mysqli $conn): void
{
    $titoloEsc = e($titolo);
    $elementoEsc = e($elemento);

    echo "<div class=\"accordion-item\">
            <h2 class=\"accordion-header\">
                <button class=\"accordion-button collapsed\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#collapse{$elementoEsc}\" aria-expanded=\"false\" aria-controls=\"collapse{$elementoEsc}\">
                    <span>{$titoloEsc}</span>
                </button>
            </h2>
            <div id=\"collapse{$elementoEsc}\" class=\"accordion-collapse collapse\">
                <div class=\"accordion-body\">
                    <ul class=\"list-group\">";

    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $nome = e($row["nome{$elemento}"]);
            echo '<li class="list-group-item d-flex justify-content-between align-items-center">';
            echo $nome;
            echo '<div>';
            echo '<button type="button" class="btn btn-primary me-2 admin-action-btn" data-action="edit" data-entity="' . $elementoEsc . '" data-name="' . $nome . '">';
            echo '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">';
            echo '<path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"></path>';
            echo '<path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"></path>';
            echo '</svg>';
            echo '</button>';
            echo '<button type="button" class="btn btn-danger admin-action-btn" data-action="delete" data-entity="' . $elementoEsc . '" data-name="' . $nome . '">';
            echo '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">';
            echo '<path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"></path>';
            echo '<path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"></path>';
            echo '</svg>';
            echo '</button>';
            echo '</div>';
            echo '</li>';
        }
    } else {
        echo '<li class="list-group-item">Nessun risultato trovato.</li>';
    }

    echo "<li class=\"list-group-item d-flex justify-content-between align-items-center\">
            Aggiungi {$titoloEsc}
            <div>";
    echo '<button type="button" class="btn btn-success admin-action-btn" data-action="add" data-entity="' . $elementoEsc . '" data-name="add">';
    echo '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">';
    echo '<path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>';
    echo '</svg>';
    echo '</button>';
    echo "</div>
        </li>";

    echo "        </ul>
                </div>
            </div>
        </div>";
}

creaAccordion('Certificazioni', 'Certificazione', 'SELECT nomeCertificazione FROM certificazioniTecniche', $conn);
creaAccordion('Università', 'Universita', 'SELECT nomeUniversita FROM universita', $conn);
creaAccordion('Lingue', 'Lingua', 'SELECT nomeLingua FROM lingue', $conn);

mysqli_close($conn);
