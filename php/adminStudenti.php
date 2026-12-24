<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

startSecureSession();
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$csrf = csrfToken();
$msgParam = (string)($_GET['msg'] ?? '');

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    renderErrorPage(500, 'Errore di connessione', 'Connessione al database fallita.', './admin.php', 'Torna al pannello admin');
}

$studenti = [];
$pendingCount = 0;
$activeCount = 0;
$res = mysqli_query(
    $conn,
    "SELECT email, emailPersonale, emailToken, nome, cognome, indirizzoScolastico, annoUscita, votoMaturita, lode, password
     FROM studenti
     WHERE email <> 'admin'
     ORDER BY (nome IS NULL) ASC, cognome ASC, nome ASC, email ASC"
);
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $studenti[] = $row;
        $nCheck = trim((string)($row['nome'] ?? ''));
        $pCheck = !empty($row['password']);
        $tCheck = trim((string)($row['emailToken'] ?? '')) !== '';
        if ($nCheck === '' || !$pCheck) {
            $pendingCount++;
        } elseif ($tCheck && trim((string)($row['emailPersonale'] ?? '')) !== '') {
            $pendingCount++;
        } elseif (!$tCheck) {
            $activeCount++;
        }
    }
    mysqli_free_result($res);
}
mysqli_close($conn);
?>

<!doctype html>
<html lang="it">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e($csrf); ?>">
  <link rel="icon" href="../images/logoMajorana.webp" type="image/webp">
  <title>CVMajorana - Gestione Studenti</title>
  <link href="../bootstrap/css/bootstrap.min.css?v=5.3.9" rel="stylesheet">
  <style>
    body {
      min-width: 365px;
    }
    .custom-col {
      flex: 0 0 auto;
      width: 1400px;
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
        <img src="../images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30" class="d-inline-block align-text-top" style="cursor: pointer;">
        <span class="fw-bold d-none d-sm-inline">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span id="home" style="cursor: pointer;">CVMajorana</span>
      </div>
      <div>
        <div class="btn-group" role="group">
          <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
              <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"></path>
              <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"></path>
            </svg>
            Admin
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="./admin.php">Tabelle admin</a></li>
            <li><a class="dropdown-item" href="./cambiaPassword.php">Cambia password</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="./logout.php">Logout</a></li>
          </ul>
        </div>
        <a class="btn btn-primary" href="../index.html">Home</a>
      </div>
    </div>
  </nav>

  <div class="container">
    <div class="row">
      <div class="col custom-side"></div>
      <div class="col custom-col py-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
          <h1 class="h3 mb-0">Gestione Studenti <span class="badge text-bg-secondary" id="studentiCount"><?php echo count($studenti); ?></span></h1>
          <div class="d-flex gap-2 flex-wrap">
            <div class="btn-group">
              <button type="button" class="btn btn-outline-primary dropdown-toggle" id="promemoriaDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false" <?php echo ($pendingCount === 0 && $activeCount === 0) ? 'disabled' : ''; ?>>
                Invia promemoria
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <button type="button" class="dropdown-item" id="inviaPromemoriaTuttiBtn" <?php echo $pendingCount === 0 ? 'disabled' : ''; ?>>
                    Studenti in attesa (<span id="pendingCountSpan"><?php echo $pendingCount; ?></span>)
                  </button>
                </li>
                <li>
                  <button type="button" class="dropdown-item" id="inviaPromemoriaAggiornaBtn" <?php echo $activeCount === 0 ? 'disabled' : ''; ?>>
                    Aggiornamento CV agli attivi (<span id="activeCountSpan"><?php echo $activeCount; ?></span>)
                  </button>
                </li>
              </ul>
            </div>
            <a class="btn btn-success" href="./adminStudenteForm.php?mode=add">+ Aggiungi studente</a>
          </div>
        </div>

        <?php if ($msgParam === 'created'): ?>
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            Studente creato con successo.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
          </div>
        <?php elseif ($msgParam === 'updated'): ?>
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            Dati dello studente aggiornati con successo.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
          </div>
        <?php endif; ?>

        <div class="row g-2 mb-3">
          <div class="col-12 col-md-8">
            <input type="search" id="searchStudenti" class="form-control" placeholder="Cerca per nome, cognome, email scolastica o personale...">
          </div>
          <div class="col-12 col-md-4">
            <select id="filterStato" class="form-select">
              <option value="tutti" selected>Tutti gli stati</option>
              <option value="attivo">Solo attivi</option>
              <option value="attesa">In attesa di completamento / verifica</option>
            </select>
          </div>
        </div>

        <div class="table-responsive border rounded">
          <table class="table table-hover align-middle mb-0" id="tabellaStudenti">
            <thead class="table-light">
              <tr>
                <th>Studente</th>
                <th>Email scolastica</th>
                <th>Indirizzo</th>
                <th>Anno</th>
                <th class="text-center">Stato</th>
                <th class="text-end">Azioni</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($studenti) === 0): ?>
                <tr>
                  <td colspan="6" class="text-center text-muted py-4">Nessuno studente presente nel database.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($studenti as $s): ?>
                  <?php
                    $emailVal = (string)$s['email'];
                    $nomeVal = trim((string)($s['nome'] ?? '') . ' ' . (string)($s['cognome'] ?? ''));
                    $emailPers = (string)($s['emailPersonale'] ?? '');
                    $indirizzoVal = (string)($s['indirizzoScolastico'] ?? '');
                    $annoVal = (string)($s['annoUscita'] ?? '');
                    $hasPassword = !empty($s['password']);
                    $hasToken = trim((string)($s['emailToken'] ?? '')) !== '';
                    $isAttivo = ($nomeVal !== '' && $hasPassword && !$hasToken);
                    $statoCode = $isAttivo ? 'attivo' : 'attesa';
                    $searchText = strtolower($nomeVal . ' ' . $emailVal . ' ' . $emailPers . ' ' . $indirizzoVal . ' ' . $annoVal);
                  ?>
                  <tr data-stato="<?php echo $statoCode; ?>" data-search="<?php echo e($searchText); ?>" data-email="<?php echo e($emailVal); ?>">
                    <td class="fw-semibold"><?php echo $nomeVal !== '' ? e($nomeVal) : '<span class="text-muted fst-italic">Profilo non compilato</span>'; ?></td>
                    <td>
                      <div><?php echo e($emailVal); ?></div>
                      <?php if ($emailPers !== ''): ?>
                        <div class="small text-muted"><?php echo e($emailPers); ?></div>
                      <?php endif; ?>
                    </td>
                    <td><?php echo $indirizzoVal !== '' ? e($indirizzoVal) : '—'; ?></td>
                    <td><?php echo $annoVal !== '' ? e($annoVal) : '—'; ?></td>
                    <td class="text-center text-nowrap">
                      <?php if ($isAttivo): ?>
                        <span class="badge text-bg-success">Attivo</span>
                      <?php elseif ($nomeVal === ''): ?>
                        <span class="badge text-bg-warning">Da compilare</span>
                      <?php elseif (!$hasPassword): ?>
                        <span class="badge text-bg-warning">Senza password</span>
                      <?php else: ?>
                        <span class="badge text-bg-info">Da verificare</span>
                      <?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                      <?php
                        $needsProfile = ($nomeVal === '' || !$hasPassword);
                        $canRemindPending = !$isAttivo && ($needsProfile || $emailPers !== '');
                        $remindDest = $needsProfile ? $emailVal : ($emailPers !== '' ? $emailPers : $emailVal);
                      ?>
                      <?php if ($canRemindPending): ?>
                        <button type="button" class="btn btn-sm btn-warning me-1 remind-student-btn" data-mode="single" data-email="<?php echo e($emailVal); ?>" data-dest="<?php echo e($remindDest); ?>" data-label="<?php echo e($nomeVal !== '' ? $nomeVal . ' (' . $remindDest . ')' : $remindDest); ?>" data-kind="<?php echo $needsProfile ? 'compilare' : 'verificare'; ?>" aria-label="Invia promemoria a <?php echo e($remindDest); ?>" title="Invia promemoria">
                          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16"><path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"/></svg>
                        </button>
                      <?php elseif ($isAttivo): ?>
                        <button type="button" class="btn btn-sm btn-outline-info me-1 remind-update-btn" data-mode="update_single" data-email="<?php echo e($emailVal); ?>" data-dest="<?php echo e($remindDest); ?>" data-label="<?php echo e($nomeVal . ' (' . $remindDest . ')'); ?>" aria-label="Invia promemoria aggiornamento CV a <?php echo e($remindDest); ?>" title="Promemoria aggiornamento CV">
                          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16"><path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"/></svg>
                        </button>
                      <?php endif; ?>
                      <a class="btn btn-sm btn-primary me-1" href="./adminStudenteForm.php?email=<?php echo urlencode($emailVal); ?>" aria-label="Modifica <?php echo e($emailVal); ?>" title="Modifica">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16"><path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"></path><path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"></path></svg>
                      </a>
                      <button type="button" class="btn btn-sm btn-danger delete-student-btn" data-email="<?php echo e($emailVal); ?>" data-label="<?php echo e($nomeVal !== '' ? $nomeVal . ' (' . $emailVal . ')' : $emailVal); ?>" aria-label="Elimina <?php echo e($emailVal); ?>" title="Elimina">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"></path><path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"></path></svg>
                      </button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
        <div id="noMatchMsg" class="text-center text-muted py-3 d-none">Nessuno studente corrisponde ai filtri selezionati.</div>
      </div>
      <div class="col custom-side"></div>
    </div>
  </div>

  <!-- Modale conferma invio promemoria -->
  <div class="modal fade" id="confermaPromemoriaModal" tabindex="-1" aria-labelledby="confermaPromemoriaLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="confermaPromemoriaLabel">Invia promemoria email</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
        </div>
        <div class="modal-body">
          <p class="mb-0" id="confermaPromemoriaMsg"></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
          <button type="button" class="btn btn-primary" id="confermaPromemoriaBtn">Invia email</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modale conferma eliminazione studente -->
  <div class="modal fade" id="confermaEliminaStudenteModal" tabindex="-1" aria-labelledby="confermaEliminaStudenteLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-danger" id="confermaEliminaStudenteLabel">Elimina studente</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
        </div>
        <div class="modal-body">
          <p class="mb-0" id="confermaEliminaStudenteMsg"></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
          <button type="button" class="btn btn-danger" id="confermaEliminaStudenteBtn">Elimina definitivamente</button>
        </div>
      </div>
    </div>
  </div>

  <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
    <div id="liveToast" class="toast bg-success text-white" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="3000">
      <div class="toast-header">
        <strong class="me-auto">Successo</strong>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Chiudi"></button>
      </div>
      <div class="toast-body"></div>
    </div>
  </div>

  <script src="../bootstrap/js/bootstrap.bundle.min.js?v=5.3.9"></script>
  <script src="../javascript/linkNavBar.js?v=<?php echo assetVersion('javascript/linkNavBar.js'); ?>"></script>
  <script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const searchInput = document.getElementById('searchStudenti');
    const filterStato = document.getElementById('filterStato');
    const tbody = document.querySelector('#tabellaStudenti tbody');
    const countBadge = document.getElementById('studentiCount');
    const noMatchMsg = document.getElementById('noMatchMsg');
    const toastEl = document.getElementById('liveToast');
    const toastLive = new bootstrap.Toast(toastEl);
    const deleteModal = new bootstrap.Modal(document.getElementById('confermaEliminaStudenteModal'));
    const remindModal = new bootstrap.Modal(document.getElementById('confermaPromemoriaModal'));
    const remindDropdownBtn = document.getElementById('promemoriaDropdownBtn');
    const remindAllBtn = document.getElementById('inviaPromemoriaTuttiBtn');
    const remindUpdateAllBtn = document.getElementById('inviaPromemoriaAggiornaBtn');
    const confirmRemindBtn = document.getElementById('confermaPromemoriaBtn');
    let pendingDeleteEmail = null;
    let pendingRemind = null;

    function mostraToast(messaggio, isError = false) {
      toastEl.classList.toggle('bg-success', !isError);
      toastEl.classList.toggle('bg-danger', isError);
      toastEl.querySelector('.toast-header strong').textContent = isError ? 'Errore' : 'Successo';
      toastEl.querySelector('.toast-body').textContent = messaggio;
      toastLive.show();
    }

    function applicaFiltri() {
      const q = searchInput.value.trim().toLowerCase();
      const stato = filterStato.value;
      const rows = tbody.querySelectorAll('tr[data-email]');
      let visible = 0;

      rows.forEach(function(row) {
        const matchQ = q === '' || row.dataset.search.indexOf(q) !== -1;
        const matchStato = stato === 'tutti' || row.dataset.stato === stato;
        const show = matchQ && matchStato;
        row.classList.toggle('d-none', !show);
        if (show) {
          visible++;
        }
      });

      countBadge.textContent = String(visible);
      noMatchMsg.classList.toggle('d-none', rows.length === 0 || visible > 0);
    }

    searchInput.addEventListener('input', applicaFiltri);
    filterStato.addEventListener('change', applicaFiltri);

    if (remindAllBtn) {
      remindAllBtn.addEventListener('click', function() {
        const count = tbody.querySelectorAll('.remind-student-btn').length;
        if (count === 0) {
          return;
        }
        pendingRemind = { mode: 'all', email: '' };
        document.getElementById('confermaPromemoriaMsg').textContent =
          'Vuoi inviare un\'email di promemoria a tutti i ' + count + ' studenti in attesa (sia "Da compilare" che "Da verificare")? I vecchi link verranno rinnovati con scadenza 48 ore.';
        remindModal.show();
      });
    }

    if (remindUpdateAllBtn) {
      remindUpdateAllBtn.addEventListener('click', function() {
        const count = tbody.querySelectorAll('.remind-update-btn').length;
        if (count === 0) {
          return;
        }
        pendingRemind = { mode: 'update_all', email: '' };
        document.getElementById('confermaPromemoriaMsg').textContent =
          'Vuoi inviare un\'email per invitare tutti i ' + count + ' studenti attivi ad aggiornare le informazioni del proprio CV? (Usa l\'email personale verificata se presente, altrimenti quella scolastica.)';
        remindModal.show();
      });
    }

    tbody.addEventListener('click', function(event) {
      const remindBtn = event.target.closest('.remind-student-btn');
      if (remindBtn) {
        pendingRemind = { mode: 'single', email: remindBtn.dataset.email };
        const azione = remindBtn.dataset.kind === 'compilare'
          ? 'completare la registrazione'
          : 'verificare l\'email personale';
        document.getElementById('confermaPromemoriaMsg').textContent =
          'Vuoi inviare un\'email di promemoria a "' + remindBtn.dataset.label + '" per ' + azione + '? Il link sarà rinnovato con scadenza 48 ore.';
        remindModal.show();
        return;
      }

      const remindUpdateBtn = event.target.closest('.remind-update-btn');
      if (remindUpdateBtn) {
        pendingRemind = { mode: 'update_single', email: remindUpdateBtn.dataset.email };
        document.getElementById('confermaPromemoriaMsg').textContent =
          'Vuoi inviare a "' + remindUpdateBtn.dataset.label + '" un\'email di promemoria per aggiornare le informazioni del proprio CV?';
        remindModal.show();
        return;
      }

      const btn = event.target.closest('.delete-student-btn');
      if (!btn) {
        return;
      }
      pendingDeleteEmail = btn.dataset.email;
      document.getElementById('confermaEliminaStudenteMsg').textContent =
        'Sei sicuro di voler eliminare definitivamente "' + btn.dataset.label + '" e tutti i dati collegati (esperienze, lingue, competenze, certificazioni e università)?';
      deleteModal.show();
    });

    function inviaRichiestaPromemoria(mode, payload) {
      const body = new URLSearchParams({ mode: mode });
      if (Array.isArray(payload)) {
        body.set('emails', JSON.stringify(payload));
      } else {
        body.set('email', payload || '');
      }
      return fetch('./aggiorna/inviaPromemoriaAdmin.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
          'X-CSRF-Token': csrfToken
        },
        body: body.toString()
      }).then(function(res) {
        return res.json().then(function(data) { return { ok: res.ok, data: data }; });
      });
    }

    confirmRemindBtn.addEventListener('click', async function() {
      if (!pendingRemind) {
        return;
      }
      const reqData = pendingRemind;
      pendingRemind = null;
      confirmRemindBtn.disabled = true;
      if (remindAllBtn) remindAllBtn.disabled = true;
      if (remindUpdateAllBtn) remindUpdateAllBtn.disabled = true;
      if (remindDropdownBtn) remindDropdownBtn.disabled = true;
      remindModal.hide();

      const originalDropdownHtml = remindDropdownBtn ? remindDropdownBtn.innerHTML : '';

      try {
        if (reqData.mode === 'all' || reqData.mode === 'update_all') {
          const batchMode = reqData.mode === 'update_all' ? 'update_batch' : 'batch';
          const selector = reqData.mode === 'update_all' ? '.remind-update-btn' : '.remind-student-btn';
          const targets = Array.from(tbody.querySelectorAll(selector)).map(function(btn) {
            return { email: btn.dataset.email, label: btn.dataset.label || btn.dataset.email };
          });

          if (targets.length === 0) {
            mostraToast('Nessuno studente idoneo trovato.', true);
            return;
          }

          const CHUNK_SIZE = 2;
          const PAUSE_MS = 700;
          let sentCount = 0;
          let skippedCount = 0;
          const failedList = [];

          // Invio a mini-lotti da 2 email con pausa breve per velocizzare evitando il limite di raffica
          for (let i = 0; i < targets.length; i += CHUNK_SIZE) {
            const chunk = targets.slice(i, i + CHUNK_SIZE);
            const processed = Math.min(i + chunk.length, targets.length);
            if (remindDropdownBtn) {
              remindDropdownBtn.textContent = 'Invio ' + processed + '/' + targets.length + '...';
            }
            try {
              const result = await inviaRichiestaPromemoria(batchMode, chunk.map(function(t) { return t.email; }));
              if (result.data) {
                sentCount += Number(result.data.sent || 0);
                skippedCount += Number(result.data.skipped || 0);
                const details = Array.isArray(result.data.failedDetails) ? result.data.failedDetails : [];
                if (details.length > 0) {
                  details.forEach(function(d) {
                    failedList.push((d.email || 'sconosciuto') + (d.error ? ' (' + d.error + ')' : ''));
                  });
                } else if (!result.ok || !result.data.success || (result.data.failed || 0) > 0) {
                  chunk.forEach(function(t) { failedList.push(t.label); });
                }
              } else {
                chunk.forEach(function(t) { failedList.push(t.label); });
              }
            } catch (e) {
              chunk.forEach(function(t) { failedList.push(t.label); });
            }

            if (i + CHUNK_SIZE < targets.length) {
              await new Promise(function(resolve) { setTimeout(resolve, PAUSE_MS); });
            }
          }

          const parts = [sentCount + ' promemoria inviati'];
          if (skippedCount > 0) parts.push(skippedCount + ' saltati');
          if (failedList.length > 0) {
            parts.push(failedList.length + ' falliti: ' + failedList.join(', '));
          }
          mostraToast(parts.join(', ') + '.', failedList.length > 0);
        } else {
          const result = await inviaRichiestaPromemoria(reqData.mode, reqData.email);
          if (!result.ok || !result.data.success) {
            throw new Error(result.data.message || "Impossibile inviare il promemoria.");
          }
          mostraToast(result.data.message || 'Promemoria inviato con successo.', (result.data.failed || 0) > 0);
        }
      } catch (err) {
        mostraToast(err.message || "Errore durante l'invio del promemoria.", true);
      } finally {
        if (remindDropdownBtn) {
          remindDropdownBtn.innerHTML = originalDropdownHtml;
        }
        confirmRemindBtn.disabled = false;
        aggiornaContatorePromemoria();
      }
    });

    function aggiornaContatorePromemoria() {
      const pendingCount = tbody.querySelectorAll('.remind-student-btn').length;
      const activeCount = tbody.querySelectorAll('.remind-update-btn').length;
      const pSpan = document.getElementById('pendingCountSpan');
      const aSpan = document.getElementById('activeCountSpan');
      if (pSpan) pSpan.textContent = String(pendingCount);
      if (aSpan) aSpan.textContent = String(activeCount);
      if (remindAllBtn) remindAllBtn.disabled = pendingCount === 0;
      if (remindUpdateAllBtn) remindUpdateAllBtn.disabled = activeCount === 0;
      if (remindDropdownBtn) remindDropdownBtn.disabled = (pendingCount === 0 && activeCount === 0);
    }

    document.getElementById('confermaEliminaStudenteBtn').addEventListener('click', function() {
      if (!pendingDeleteEmail) {
        return;
      }
      const emailToDelete = pendingDeleteEmail;
      pendingDeleteEmail = null;
      deleteModal.hide();

      const body = new URLSearchParams({ email: emailToDelete });
      fetch('./aggiorna/eliminaStudenteAdmin.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
          'X-CSRF-Token': csrfToken
        },
        body: body.toString()
      })
        .then(function(res) { return res.json().then(function(data) { return { ok: res.ok, data: data }; }); })
        .then(function(result) {
          if (!result.ok || !result.data.success) {
            throw new Error(result.data.message || "Impossibile eliminare lo studente.");
          }
          const row = tbody.querySelector('tr[data-email="' + CSS.escape(emailToDelete) + '"]');
          if (row) {
            row.remove();
          }
          applicaFiltri();
          aggiornaContatorePromemoria();
          mostraToast(result.data.message || 'Studente eliminato con successo.');
        })
        .catch(function(err) {
          mostraToast(err.message || "Errore durante l'eliminazione dello studente.", true);
        });
    });
  </script>
</body>

</html>
