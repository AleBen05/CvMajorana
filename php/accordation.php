<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metodo non consentito.');
}

$data = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($data)) {
    http_response_code(400);
    exit('Richiesta JSON non valida.');
}

$votoUscita = max(60, min(100, (int)($data['votoUscita'] ?? 60)));
$rawAnno = $data['annoUscita'] ?? '%';
$lode = (string)($data['lode'] ?? 'false');
$indirizzo = isset($data['indirizzo']) && $data['indirizzo'] !== '' ? (string)$data['indirizzo'] : '%';
$search = trim((string)($data['search'] ?? ''));
$selectedStatus = is_array($data['statusUniversita'] ?? null) ? $data['statusUniversita'] : [];
$ordinaPer = (string)($data['ordinaPer'] ?? 'cognome_asc');
$raggruppaPer = (string)($data['raggruppaPer'] ?? 'nessuno');

if (!in_array($raggruppaPer, ['nessuno', 'anno'], true)) {
    $raggruppaPer = 'nessuno';
}

$orderClause = match ($ordinaPer) {
    'voto_desc' => 's.votoMaturita IS NULL ASC, s.votoMaturita DESC, s.lode DESC, s.cognome ASC, s.nome ASC',
    'voto_asc' => 's.votoMaturita IS NULL ASC, s.votoMaturita ASC, s.lode ASC, s.cognome ASC, s.nome ASC',
    'anno_desc' => 's.annoUscita IS NULL ASC, s.annoUscita DESC, s.cognome ASC, s.nome ASC',
    'anno_asc' => 's.annoUscita IS NULL ASC, s.annoUscita ASC, s.cognome ASC, s.nome ASC',
    default => 's.cognome ASC, s.nome ASC',
};

if ($raggruppaPer === 'anno') {
    $groupDir = ($ordinaPer === 'anno_asc') ? 'ASC' : 'DESC';
    $orderClause = "s.annoUscita IS NULL ASC, s.annoUscita {$groupDir}, {$orderClause}";
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    exit('Connessione al database fallita.');
}

$sql = "SELECT DISTINCT s.email, s.nome, s.cognome, s.votoMaturita, s.lode, s.annoUscita, s.indirizzoScolastico
        FROM studenti AS s
        LEFT JOIN frequenta AS u ON s.email = u.email
        WHERE s.nome IS NOT NULL
          AND s.email <> 'admin'";

$types = '';
$params = [];

if ($votoUscita > 60) {
    $sql .= ' AND s.votoMaturita >= ?';
    $types .= 'i';
    $params[] = $votoUscita;
} else {
    $sql .= ' AND (s.votoMaturita IS NULL OR s.votoMaturita >= ?)';
    $types .= 'i';
    $params[] = $votoUscita;
}

if (is_array($rawAnno)) {
    $selectedAnni = [];
    $allYears = false;
    foreach ($rawAnno as $a) {
        if (!is_string($a) && !is_int($a)) {
            continue;
        }
        $aStr = trim((string)$a);
        if ($aStr === '%') {
            $allYears = true;
            break;
        }
        if ($aStr !== '' && preg_match('/^\d{4}$/', $aStr)) {
            $selectedAnni[] = $aStr;
        }
    }
    if (!$allYears) {
        if (!empty($selectedAnni)) {
            $placeholders = implode(', ', array_fill(0, count($selectedAnni), '?'));
            $sql .= " AND s.annoUscita IN ({$placeholders})";
            $types .= str_repeat('s', count($selectedAnni));
            foreach ($selectedAnni as $aVal) {
                $params[] = $aVal;
            }
        } else {
            $sql .= ' AND 1 = 0';
        }
    }
} else {
    $annoStr = trim((string)$rawAnno);
    if ($annoStr !== '' && $annoStr !== '%') {
        $sql .= ' AND s.annoUscita = ?';
        $types .= 's';
        $params[] = $annoStr;
    }
}

if ($indirizzo !== '%') {
    $sql .= ' AND s.indirizzoScolastico = ?';
    $types .= 's';
    $params[] = $indirizzo;
}

if ($lode === 'true') {
    $sql .= ' AND s.lode = 1';
}

if ($search !== '') {
    $searchTerms = array_filter(preg_split('/\s+/', $search) ?: [], static fn(string $t): bool => $t !== '');
    foreach ($searchTerms as $term) {
        $escapedTerm = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term);
        $like = '%' . $escapedTerm . '%';
        $sql .= ' AND (s.nome LIKE ? OR s.cognome LIKE ?)';
        $types .= 'ss';
        $params[] = $like;
        $params[] = $like;
    }
}

$allowedStatus = ['Laurea Triennale', 'Laurea Magistrale', 'Laurea in corso'];
$statusConditions = [];
foreach ($selectedStatus as $status) {
    if (!is_string($status)) {
        continue;
    }
    if ($status === 'Nessuna') {
        $statusConditions[] = 'u.statusUniversita IS NULL';
    } elseif (in_array($status, $allowedStatus, true)) {
        $statusConditions[] = 'u.statusUniversita = ?';
        $types .= 's';
        $params[] = $status;
    }
}

if (!empty($statusConditions)) {
    $sql .= ' AND (' . implode(' OR ', $statusConditions) . ')';
} else {
    $sql .= ' AND 1 = 0';
}

$sql .= ' ORDER BY ' . $orderClause;

$stmt = $conn->prepare($sql);
if (!$stmt) {
    mysqli_close($conn);
    http_response_code(500);
    exit('Errore interno del server.');
}

$stmt->bind_param($types, ...$params);
$stmt->execute();
$results = $stmt->get_result();

$rows = [];
if ($results) {
    while ($mainRow = $results->fetch_assoc()) {
        $rows[] = $mainRow;
    }
}

$stmt->close();
mysqli_close($conn);

$showIndirizzo = ($indirizzo === '%');

if (count($rows) > 0) {
    $totalCount = count($rows);
    $countLabel = $totalCount === 1 ? '1 studente trovato' : $totalCount . ' studenti trovati';
    // Usa <p> (non <div>) per non rompere il selettore CSS :first-of-type di Bootstrap su .accordion-item
    echo '<p class="small text-muted px-2 pb-2 mb-0">' . $countLabel . '</p>';

    $renderStudentItem = static function (array $mainRow, int $contId) use ($showIndirizzo): void {
        $nomeCognome = e(($mainRow['nome'] ?? '') . ' ' . ($mainRow['cognome'] ?? ''));
        $votoLabel = ($mainRow['votoMaturita'] !== null && $mainRow['votoMaturita'] !== '')
            ? e($mainRow['votoMaturita']) . '/100' . ((int)($mainRow['lode'] ?? 0) === 1 ? ' con lode' : '')
            : 'N/D';
        $anno = ($mainRow['annoUscita'] !== null && $mainRow['annoUscita'] !== '') ? e($mainRow['annoUscita']) : 'N/D';
        $indLabel = ($mainRow['indirizzoScolastico'] !== null && $mainRow['indirizzoScolastico'] !== '') ? e($mainRow['indirizzoScolastico']) : 'N/D';
        $studentToken = e(encodeStudentPublicToken((string)$mainRow['email']));
        echo '<div class="accordion-item">';
        echo '<h2 class="accordion-header">';
        echo '<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse' . $contId . '" aria-expanded="false" aria-controls="collapse' . $contId . '">';
        if ($showIndirizzo) {
            echo '<span class="col-4 pe-2">' . $nomeCognome . '</span>';
            echo '<span class="col-3 pe-2 text-muted small d-none d-sm-inline">' . $indLabel . '</span>';
            echo '<span class="col-2 pe-2">' . $votoLabel . '</span>';
            echo '<span class="col-2">' . $anno . '</span>';
        } else {
            echo '<span class="col-5">' . $nomeCognome . '</span>';
            echo '<span class="col-3">' . $votoLabel . '</span>';
            echo '<span class="col-3">' . $anno . '</span>';
        }
        echo '</button>';
        echo '</h2>';
        echo '<div id="collapse' . $contId . '" class="accordion-collapse collapse" data-student="' . $studentToken . '">';
        echo '<div class="accordion-body"><div class="text-center py-3 text-muted">Caricamento...</div></div>';
        echo '</div>';
        echo '</div>';
    };

    $contId = 0;
    if ($raggruppaPer === 'anno') {
        $groups = [];
        foreach ($rows as $mainRow) {
            $annoKey = (string)($mainRow['annoUscita'] ?? 'N/D');
            $groups[$annoKey][] = $mainRow;
        }
        foreach ($groups as $annoKey => $groupRows) {
            $countGroup = count($groupRows);
            echo '<div class="mb-3">';
            echo '<div class="d-flex justify-content-between align-items-center px-3 py-2 mb-1 bg-light border rounded">';
            echo '<strong>Anno di diploma: ' . e($annoKey) . '</strong>';
            echo '<span class="badge text-bg-secondary">' . $countGroup . '</span>';
            echo '</div>';
            echo '<div class="accordion">';
            foreach ($groupRows as $mainRow) {
                $renderStudentItem($mainRow, $contId);
                $contId++;
            }
            echo '</div>';
            echo '</div>';
        }
    } else {
        foreach ($rows as $mainRow) {
            $renderStudentItem($mainRow, $contId);
            $contId++;
        }
    }
} else {
    echo 'Nessun risultato trovato.';
}
