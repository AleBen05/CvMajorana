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

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    exit('Connessione al database fallita.');
}

const ICON_EDIT = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16"><path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"></path><path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"></path></svg>';
const ICON_DELETE = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"></path><path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"></path></svg>';
const ICON_ADD = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/></svg>';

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
            echo '<span>' . $nome . '</span>';
            echo '<div class="text-nowrap ms-2">';
            echo '<button type="button" class="btn btn-primary me-2 admin-action-btn" data-action="edit" data-entity="' . $elementoEsc . '" data-name="' . $nome . '" aria-label="Modifica ' . $nome . '" title="Modifica">' . ICON_EDIT . '</button>';
            echo '<button type="button" class="btn btn-danger admin-action-btn" data-action="delete" data-entity="' . $elementoEsc . '" data-name="' . $nome . '" aria-label="Elimina ' . $nome . '" title="Elimina">' . ICON_DELETE . '</button>';
            echo '</div>';
            echo '</li>';
        }
    } else {
        echo '<li class="list-group-item">Nessun risultato trovato.</li>';
    }

    echo '<li class="list-group-item d-flex justify-content-between align-items-center">';
    echo '<span>Aggiungi ' . $titoloEsc . '</span>';
    echo '<div>';
    echo '<button type="button" class="btn btn-success admin-action-btn" data-action="add" data-entity="' . $elementoEsc . '" data-name="add" aria-label="Aggiungi ' . $titoloEsc . '" title="Aggiungi">' . ICON_ADD . '</button>';
    echo '</div>';
    echo '</li>';

    echo '        </ul>
                </div>
            </div>
        </div>';
}

function creaAccordionLingue(mysqli $conn): void
{
    $certsByLang = [];
    $certRes = mysqli_query($conn, 'SELECT nomeLingua, nomeCertificazione FROM certificazioniLingua ORDER BY nomeLingua ASC, nomeCertificazione ASC');
    if ($certRes) {
        while ($cRow = mysqli_fetch_assoc($certRes)) {
            $certsByLang[$cRow['nomeLingua']][] = $cRow['nomeCertificazione'];
        }
        mysqli_free_result($certRes);
    }

    echo '<div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLingua" aria-expanded="false" aria-controls="collapseLingua">
                    <span>Lingue</span>
                </button>
            </h2>
            <div id="collapseLingua" class="accordion-collapse collapse">
                <div class="accordion-body">
                    <ul class="list-group">';

    $result = mysqli_query($conn, 'SELECT nomeLingua FROM lingue ORDER BY nomeLingua ASC');
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $linguaRaw = (string)$row['nomeLingua'];
            $linguaEsc = e($linguaRaw);
            $certs = $certsByLang[$linguaRaw] ?? [];
            $count = count($certs);
            // ID stabile basato sul nome della lingua (evita di riaprire la lingua sbagliata dopo inserimenti/eliminazioni)
            $subId = 'collapseLangCert_' . substr(md5($linguaRaw), 0, 10);

            echo '<li class="list-group-item">';
            echo '<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">';
            echo '<div class="d-flex align-items-center gap-2">';
            echo '<span class="fw-semibold">' . $linguaEsc . '</span>';
            echo '<button type="button" class="btn btn-sm btn-outline-secondary collapsed" data-bs-toggle="collapse" data-bs-target="#' . $subId . '" aria-expanded="false" aria-controls="' . $subId . '">Certificazioni (' . $count . ')</button>';
            echo '</div>';
            echo '<div class="text-nowrap">';
            echo '<button type="button" class="btn btn-primary me-2 admin-action-btn" data-action="edit" data-entity="Lingua" data-name="' . $linguaEsc . '" aria-label="Modifica lingua ' . $linguaEsc . '" title="Modifica">' . ICON_EDIT . '</button>';
            echo '<button type="button" class="btn btn-danger admin-action-btn" data-action="delete" data-entity="Lingua" data-name="' . $linguaEsc . '" aria-label="Elimina lingua ' . $linguaEsc . '" title="Elimina">' . ICON_DELETE . '</button>';
            echo '</div>';
            echo '</div>';

            echo '<div id="' . $subId . '" class="collapse mt-2">';
            echo '<ul class="list-group list-group-flush border rounded">';
            if ($count > 0) {
                foreach ($certs as $certRaw) {
                    $certEsc = e($certRaw);
                    $isSystemCert = in_array(strtolower($certRaw), ['nessuna', 'altro'], true);
                    echo '<li class="list-group-item d-flex justify-content-between align-items-center bg-light">';
                    echo '<span>' . $certEsc . '</span>';
                    echo '<div class="text-nowrap ms-2">';
                    if ($isSystemCert) {
                        echo '<span class="badge text-bg-secondary">Di sistema</span>';
                    } else {
                        echo '<button type="button" class="btn btn-sm btn-primary me-2 admin-action-btn" data-action="edit" data-entity="CertificazioneLingua" data-parent="' . $linguaEsc . '" data-name="' . $certEsc . '" aria-label="Modifica certificazione ' . $certEsc . '" title="Modifica">' . ICON_EDIT . '</button>';
                        echo '<button type="button" class="btn btn-sm btn-danger admin-action-btn" data-action="delete" data-entity="CertificazioneLingua" data-parent="' . $linguaEsc . '" data-name="' . $certEsc . '" aria-label="Elimina certificazione ' . $certEsc . '" title="Elimina">' . ICON_DELETE . '</button>';
                    }
                    echo '</div>';
                    echo '</li>';
                }
            } else {
                echo '<li class="list-group-item bg-light text-muted">Nessuna certificazione associata.</li>';
            }
            echo '<li class="list-group-item d-flex justify-content-between align-items-center bg-light">';
            echo '<span>Aggiungi certificazione per ' . $linguaEsc . '</span>';
            echo '<button type="button" class="btn btn-sm btn-success admin-action-btn" data-action="add" data-entity="CertificazioneLingua" data-parent="' . $linguaEsc . '" data-name="add" aria-label="Aggiungi certificazione per ' . $linguaEsc . '" title="Aggiungi">' . ICON_ADD . '</button>';
            echo '</li>';
            echo '</ul>';
            echo '</div>';
            echo '</li>';
        }
        mysqli_free_result($result);
    } else {
        echo '<li class="list-group-item">Nessun risultato trovato.</li>';
    }

    echo '<li class="list-group-item d-flex justify-content-between align-items-center">';
    echo '<span>Aggiungi Lingue</span>';
    echo '<button type="button" class="btn btn-success admin-action-btn" data-action="add" data-entity="Lingua" data-name="add" aria-label="Aggiungi lingua" title="Aggiungi">' . ICON_ADD . '</button>';
    echo '</li>';

    echo '        </ul>
                </div>
            </div>
        </div>';
}

function creaAccordionIndirizzi(mysqli $conn): void
{
    $compByIndirizzo = [];
    $compRes = mysqli_query($conn, 'SELECT nomeIndirizzo, nomeCompetenza, descrizioneCompetenza FROM competenze ORDER BY nomeIndirizzo ASC, nomeCompetenza ASC');
    if ($compRes) {
        while ($cRow = mysqli_fetch_assoc($compRes)) {
            $compByIndirizzo[$cRow['nomeIndirizzo']][] = [
                'nome' => (string)$cRow['nomeCompetenza'],
                'descrizione' => (string)$cRow['descrizioneCompetenza'],
            ];
        }
        mysqli_free_result($compRes);
    }

    echo '<div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseIndirizzo" aria-expanded="false" aria-controls="collapseIndirizzo">
                    <span>Indirizzi</span>
                </button>
            </h2>
            <div id="collapseIndirizzo" class="accordion-collapse collapse">
                <div class="accordion-body">
                    <ul class="list-group">';

    $result = mysqli_query($conn, 'SELECT nomeIndirizzo FROM indirizzi ORDER BY nomeIndirizzo ASC');
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $indRaw = (string)$row['nomeIndirizzo'];
            $indEsc = e($indRaw);
            $comps = $compByIndirizzo[$indRaw] ?? [];
            $count = count($comps);
            // ID stabile basato sul nome dell'indirizzo
            $subId = 'collapseIndComp_' . substr(md5($indRaw), 0, 10);

            echo '<li class="list-group-item">';
            echo '<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">';
            echo '<div class="d-flex align-items-center gap-2">';
            echo '<span class="fw-semibold">' . $indEsc . '</span>';
            echo '<button type="button" class="btn btn-sm btn-outline-secondary collapsed" data-bs-toggle="collapse" data-bs-target="#' . $subId . '" aria-expanded="false" aria-controls="' . $subId . '">Competenze (' . $count . ')</button>';
            echo '</div>';
            echo '<div class="text-nowrap">';
            echo '<button type="button" class="btn btn-primary me-2 admin-action-btn" data-action="edit" data-entity="Indirizzo" data-name="' . $indEsc . '" aria-label="Modifica indirizzo ' . $indEsc . '" title="Modifica">' . ICON_EDIT . '</button>';
            echo '<button type="button" class="btn btn-danger admin-action-btn" data-action="delete" data-entity="Indirizzo" data-name="' . $indEsc . '" aria-label="Elimina indirizzo ' . $indEsc . '" title="Elimina">' . ICON_DELETE . '</button>';
            echo '</div>';
            echo '</div>';

            echo '<div id="' . $subId . '" class="collapse mt-2">';
            echo '<ul class="list-group list-group-flush border rounded">';
            if ($count > 0) {
                foreach ($comps as $comp) {
                    $codiceEsc = e($comp['nome']);
                    $descEsc = e($comp['descrizione']);
                    echo '<li class="list-group-item d-flex justify-content-between align-items-start bg-light gap-3">';
                    echo '<div><strong>' . $codiceEsc . '</strong><div class="small text-muted">' . $descEsc . '</div></div>';
                    echo '<div class="text-nowrap">';
                    echo '<button type="button" class="btn btn-sm btn-primary me-2 admin-action-btn" data-action="edit" data-entity="Competenza" data-parent="' . $indEsc . '" data-name="' . $codiceEsc . '" data-desc="' . $descEsc . '" aria-label="Modifica competenza ' . $codiceEsc . '" title="Modifica">' . ICON_EDIT . '</button>';
                    echo '<button type="button" class="btn btn-sm btn-danger admin-action-btn" data-action="delete" data-entity="Competenza" data-parent="' . $indEsc . '" data-name="' . $codiceEsc . '" aria-label="Elimina competenza ' . $codiceEsc . '" title="Elimina">' . ICON_DELETE . '</button>';
                    echo '</div>';
                    echo '</li>';
                }
            } else {
                echo '<li class="list-group-item bg-light text-muted">Nessuna competenza associata.</li>';
            }
            echo '<li class="list-group-item d-flex justify-content-between align-items-center bg-light">';
            echo '<span>Aggiungi competenza per ' . $indEsc . '</span>';
            echo '<button type="button" class="btn btn-sm btn-success admin-action-btn" data-action="add" data-entity="Competenza" data-parent="' . $indEsc . '" data-name="add" aria-label="Aggiungi competenza per ' . $indEsc . '" title="Aggiungi">' . ICON_ADD . '</button>';
            echo '</li>';
            echo '</ul>';
            echo '</div>';
            echo '</li>';
        }
        mysqli_free_result($result);
    } else {
        echo '<li class="list-group-item">Nessun risultato trovato.</li>';
    }

    echo '<li class="list-group-item d-flex justify-content-between align-items-center">';
    echo '<span>Aggiungi Indirizzi</span>';
    echo '<button type="button" class="btn btn-success admin-action-btn" data-action="add" data-entity="Indirizzo" data-name="add" aria-label="Aggiungi indirizzo" title="Aggiungi">' . ICON_ADD . '</button>';
    echo '</li>';

    echo '        </ul>
                </div>
            </div>
        </div>';
}

creaAccordion('Certificazioni', 'Certificazione', 'SELECT nomeCertificazione FROM certificazioniTecniche ORDER BY nomeCertificazione ASC', $conn);
creaAccordion('Università', 'Universita', 'SELECT nomeUniversita FROM universita ORDER BY nomeUniversita ASC', $conn);
creaAccordionLingue($conn);
creaAccordionIndirizzi($conn);

mysqli_close($conn);
