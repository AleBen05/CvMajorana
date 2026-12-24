<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    renderErrorPage(500, 'Errore di connessione', 'Connessione al database fallita. Riprova più tardi.', '../home.php', "Torna all'elenco");
}

$indirizzoParam = (string)($_GET['i'] ?? '%');

$anniUscita = [];
$anniResult = mysqli_query($conn, "SELECT DISTINCT annoUscita FROM studenti WHERE annoUscita IS NOT NULL AND nome IS NOT NULL AND email <> 'admin' ORDER BY annoUscita DESC");
if ($anniResult) {
    while ($row = mysqli_fetch_assoc($anniResult)) {
        $anniUscita[] = (string)$row['annoUscita'];
    }
    mysqli_free_result($anniResult);
}
?>

<!doctype html>
<html lang="it">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="../images/logoMajorana.webp" type="image/webp">
  <title>CVMajorana</title>
  <link href="../bootstrap/css/bootstrap.min.css?v=5.3.9" rel="stylesheet">
  <style>
    body {
      min-width: 351px;
    }

    @media (min-width: 1000px) {
      .navbar-toggler {
        display: none;
      }
    }

    .navbar-brand {
      margin-left: 300px;
      max-width: 100vw;
    }

    @media (max-width: 999.98px) {
      .custom-filtri {
        display: none;
      }

      .navbar-brand {
        margin-left: 0;
      }
    }

    .custom-filtri {
      flex: 0 0 auto;
      width: 300px;
      max-width: 100vw;
      min-height: calc(100vh - 56px);
      max-height: calc(100vh - 56px);
      overflow-y: auto;
      background-color: #f8f9fa;
    }

    .custom-col {
      flex-grow: 1;
    }

    .accordion {
      max-height: 86vh;
      overflow-y: auto;
    }

  </style>
</head>

<body>
  <nav class="navbar bg-body-tertiary">
    <div class="container-fluid">
      <div class="navbar-brand">
        <img src="../images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30" class="d-inline-block align-text-top" style="cursor: pointer;">
        <span class="d-none d-sm-inline fw-bold">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span><?php echo ($indirizzoParam === '%') ? 'Tutti gli indirizzi' : e($indirizzoParam); ?></span>
      </div>
      <a class="btn btn-primary" href="../home.php">Torna all'elenco</a>
    </div>
  </nav>



  <div class="container-fluid">
    <div class="row">
      <div class="col custom-filtri">
        <h4><strong><img src="../images/iconaFiltri.webp" alt="Filtri" style="width:1.5rem"> Filtri</strong></h4>
        <div class="row">
          <div class="col-12">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Voto del Diploma (≥)</label>
              <div class="range-wrap">
                <div class="row">
                  <div class="col-8">
                    <input type="range" class="form-range" id="range" min="60" max="100" step="1" value="60">
                  </div>
                  <div class="col">
                    <div class="range-value" id="votoUscita">60</div>
                  </div>
                </div>
              </div>
              <label class="form-label" style="font-weight: bold;">Lode</label>
              <div class="form-check">
                <input class="form-check-input" style="height: 34px; width: 34px;" type="checkbox" value="" name="lode" id="lode" disabled>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="py-2">
              <label class="form-label" for="annoUscitaBtn" style="font-weight: bold;">Anno del Diploma</label>
              <div class="dropdown">
                <button class="form-select text-start text-truncate" type="button" id="annoUscitaBtn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                  Tutti
                </button>
                <div class="dropdown-menu w-100 p-2 shadow-sm" id="annoUscitaGroup">
                  <?php if (empty($anniUscita)): ?>
                    <div class="small text-muted px-1">Nessun anno disponibile</div>
                  <?php else: ?>
                    <?php foreach ($anniUscita as $annoRaw): $anno = e($annoRaw); ?>
                      <div class="form-check py-1">
                        <input class="form-check-input anno-uscita-check" type="checkbox" id="annoUscita_<?php echo $anno; ?>" value="<?php echo $anno; ?>" checked>
                        <label class="form-check-label w-100" for="annoUscita_<?php echo $anno; ?>"><?php echo $anno; ?></label>
                      </div>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="py-2">
              <div id="statusUniversitaGroup">
                <label class="form-label" style="font-weight: bold;">Laurea</label>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="statusLaureaTriennale" value="Laurea Triennale" checked>
                  <label class="form-check-label" for="statusLaureaTriennale">Laurea Triennale</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="statusLaureaMagistrale" value="Laurea Magistrale" checked>
                  <label class="form-check-label" for="statusLaureaMagistrale">Laurea Magistrale</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="statusLaureaInCorso" value="Laurea in corso" checked>
                  <label class="form-check-label" for="statusLaureaInCorso">Laurea in corso</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="statusLaureaNessuna" value="Nessuna" checked>
                  <label class="form-check-label" for="statusLaureaNessuna">Nessuna</label>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="py-2">
              <label class="form-label" for="ordinaPer" style="font-weight: bold;">Ordina per</label>
              <select id="ordinaPer" class="form-select" name="ordinaPer">
                <option value="cognome_asc" selected>Cognome (A → Z)</option>
                <option value="voto_desc">Voto (dal più alto)</option>
                <option value="voto_asc">Voto (dal più basso)</option>
                <option value="anno_desc">Anno (più recente)</option>
                <option value="anno_asc">Anno (meno recente)</option>
              </select>
            </div>
          </div>
          <div class="col-12">
            <div class="py-2">
              <label class="form-label" for="raggruppaPer" style="font-weight: bold;">Raggruppa per</label>
              <select id="raggruppaPer" class="form-select" name="raggruppaPer">
                <option value="nessuno" selected>Nessuno</option>
                <option value="anno">Anno di diploma</option>
              </select>
            </div>
          </div>
          <div class="text-end">
            <button type="button" class="btn btn-md btn-danger" id="azzera">Azzera</button>
            <button type="button" class="btn btn-md btn-success" id="applica">Applica</button>
          </div>
        </div>
      </div>
      <div class="col custom-col">
        <nav class="navbar bg-body-tertiary mt-2 mb-2 rounded">
          <div class="container-fluid">
            <div class="d-flex w-100" role="search">
              <input class="form-control me-2 flex-grow-1" type="search" placeholder="Nome Cognome" aria-label="Cerca studente" id="search">
              <button class="btn btn-outline-success" type="button" id="searchB">Cerca</button>
              <button class="navbar-toggler ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Apri filtri">
                <img src="../images/iconaFiltri.webp" alt="Icona filtri" style="width: 30px; height: 30px;">
              </button>
            </div>
            <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
              <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                  <div class="py-2">
                    <label class="form-label" style="font-weight: bold;">Voto del Diploma (≥)</label>
                    <div class="range-wrap">
                      <div class="row">
                        <div class="col-11">
                          <input type="range" class="form-range" id="rangeM" min="60" max="100" step="1" value="60">
                        </div>
                        <div class="col">
                          <div class="range-value" id="votoUscitaM">60</div>
                        </div>
                      </div>
                    </div>
                    <label class="form-label" style="font-weight: bold;">Lode</label>
                    <div class="form-check">
                      <input class="form-check-input" style="height: 34px; width: 34px;" type="checkbox" value="" name="lodeM" id="lodeM" disabled>
                    </div>
                  </div>
                </li>
                <li class="nav-item">
                  <div class="py-2">
                    <label class="form-label" for="annoUscitaBtnM" style="font-weight: bold;">Anno del Diploma</label>
                    <div class="dropdown">
                      <button class="form-select text-start text-truncate" type="button" id="annoUscitaBtnM" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                        Tutti
                      </button>
                      <div class="dropdown-menu w-100 p-2 shadow-sm" id="annoUscitaGroupM">
                        <?php if (empty($anniUscita)): ?>
                          <div class="small text-muted px-1">Nessun anno disponibile</div>
                        <?php else: ?>
                          <?php foreach ($anniUscita as $annoRaw): $anno = e($annoRaw); ?>
                            <div class="form-check py-1">
                              <input class="form-check-input anno-uscita-check-m" type="checkbox" id="annoUscitaM_<?php echo $anno; ?>" value="<?php echo $anno; ?>" checked>
                              <label class="form-check-label w-100" for="annoUscitaM_<?php echo $anno; ?>"><?php echo $anno; ?></label>
                            </div>
                          <?php endforeach; ?>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </li>
                <li class="nav-item">
                  <div class="py-2">
                    <div id="statusUniversitaGroupM">
                      <label class="form-label" style="font-weight: bold;">Laurea</label>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="statusLaureaTriennaleM" value="Laurea Triennale" checked>
                        <label class="form-check-label" for="statusLaureaTriennaleM">Laurea Triennale</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="statusLaureaMagistraleM" value="Laurea Magistrale" checked>
                        <label class="form-check-label" for="statusLaureaMagistraleM">Laurea Magistrale</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="statusLaureaInCorsoM" value="Laurea in corso" checked>
                        <label class="form-check-label" for="statusLaureaInCorsoM">Laurea in corso</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="statusLaureaNessunaM" value="Nessuna" checked>
                        <label class="form-check-label" for="statusLaureaNessunaM">Nessuna</label>
                      </div>
                    </div>
                  </div>
                </li>
                <li class="nav-item">
                  <div class="py-2">
                    <label class="form-label" for="ordinaPerM" style="font-weight: bold;">Ordina per</label>
                    <select id="ordinaPerM" class="form-select" name="ordinaPerM">
                      <option value="cognome_asc" selected>Cognome (A → Z)</option>
                      <option value="voto_desc">Voto (dal più alto)</option>
                      <option value="voto_asc">Voto (dal più basso)</option>
                      <option value="anno_desc">Anno (più recente)</option>
                      <option value="anno_asc">Anno (meno recente)</option>
                    </select>
                  </div>
                </li>
                <li class="nav-item">
                  <div class="py-2">
                    <label class="form-label" for="raggruppaPerM" style="font-weight: bold;">Raggruppa per</label>
                    <select id="raggruppaPerM" class="form-select" name="raggruppaPerM">
                      <option value="nessuno" selected>Nessuno</option>
                      <option value="anno">Anno di diploma</option>
                    </select>
                  </div>
                </li>
                <li class="nav-item">
                  <div class="py-2">
                    <div class="text-end">
                      <button type="button" class="btn btn-sm btn-danger" id="azzeraM">Azzera</button>
                      <button type="button" class="btn btn-sm btn-success" id="applicaM">Applica</button>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </div>
        </nav>
        <div class="accordion">
          <script>
            var activeSearchController = null;
            var latestSearchSeq = 0;

            function inviaRichiesta() {
              var votoUscita = document.getElementById('votoUscita').textContent;
              var annoCheckboxes = document.querySelectorAll('#annoUscitaGroup .anno-uscita-check');
              var selectedAnni = [];
              annoCheckboxes.forEach(function(checkbox) {
                if (checkbox.checked) {
                  selectedAnni.push(checkbox.value);
                }
              });
              // Se tutti gli anni sono selezionati (o non ci sono anni), invia ['%'] per includere eventuali profili senza anno
              var annoUscita = (annoCheckboxes.length === 0 || selectedAnni.length === annoCheckboxes.length)
                ? ['%']
                : selectedAnni;
              var lode = document.getElementById('lode').checked ? 'true' : 'false';
              var urlParams = new URLSearchParams(window.location.search);
              var indirizzo = urlParams.get('i');
              var search = document.getElementById('search').value;
              var statusUniversita = [];
              var checkboxes = document.querySelectorAll('#statusUniversitaGroup .form-check-input');
              checkboxes.forEach(function(checkbox) {
                if (checkbox.checked) {
                  statusUniversita.push(checkbox.value);
                }
              });
              var ordinaPer = document.getElementById('ordinaPer').value;
              var raggruppaPer = document.getElementById('raggruppaPer').value;

              var data = JSON.stringify({
                votoUscita: votoUscita,
                annoUscita: annoUscita,
                lode: lode,
                indirizzo: indirizzo,
                search: search,
                statusUniversita: statusUniversita,
                ordinaPer: ordinaPer,
                raggruppaPer: raggruppaPer
              });

              if (activeSearchController) {
                activeSearchController.abort();
              }
              activeSearchController = new AbortController();
              var requestSeq = ++latestSearchSeq;
              var accordionEl = document.getElementsByClassName('accordion')[0];
              accordionEl.innerHTML = '<div class="text-center py-4 text-muted">Caricamento...</div>';

              fetch('accordation.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json; charset=UTF-8' },
                body: data,
                signal: activeSearchController.signal
              })
                .then(function(response) {
                  if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                  }
                  return response.text();
                })
                .then(function(html) {
                  if (requestSeq !== latestSearchSeq) {
                    return;
                  }
                  accordionEl.innerHTML = html;
                })
                .catch(function(err) {
                  if (err && err.name === 'AbortError') {
                    return;
                  }
                  if (requestSeq !== latestSearchSeq) {
                    return;
                  }
                  accordionEl.innerHTML = '<div class="alert alert-danger mb-0">Errore durante il caricamento degli studenti. Riprova.</div>';
                });
            }

            document.getElementsByClassName('accordion')[0].addEventListener('show.bs.collapse', function(event) {
              var collapseEl = event.target;
              if (!collapseEl.classList.contains('accordion-collapse') || collapseEl.dataset.loaded === 'true' || collapseEl.dataset.loading === 'true') {
                return;
              }
              var studentToken = collapseEl.dataset.student;
              if (!studentToken) {
                return;
              }
              collapseEl.dataset.loading = 'true';
              var bodyEl = collapseEl.querySelector('.accordion-body');
              fetch('viewInfoStudent.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                body: 'token=' + encodeURIComponent(studentToken)
              })
                .then(function(response) {
                  if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                  }
                  return response.text();
                })
                .then(function(html) {
                  bodyEl.innerHTML = html;
                  collapseEl.dataset.loaded = 'true';
                })
                .catch(function() {
                  bodyEl.innerHTML = '<div class="alert alert-danger mb-0">Errore durante il caricamento dei dettagli.</div>';
                })
                .finally(function() {
                  collapseEl.dataset.loading = 'false';
                });
            });

            window.addEventListener('load', inviaRichiesta);
            document.getElementById('searchB').addEventListener('click', inviaRichiesta);
            document.getElementById('applica').addEventListener('click', inviaRichiesta);
            document.getElementById('applicaM').addEventListener('click', inviaRichiesta);
            var searchTimeout;
            var searchEl = document.getElementById('search');
            searchEl.addEventListener('input', function() {
              clearTimeout(searchTimeout);
              searchTimeout = setTimeout(inviaRichiesta, 300);
            });
            searchEl.addEventListener('keydown', function(event) {
              if (event.key === 'Enter') {
                event.preventDefault();
                clearTimeout(searchTimeout);
                inviaRichiesta();
              }
            });

          </script>
        </div>
      </div>
    </div>
  </div>
  <script src="../bootstrap/js/bootstrap.bundle.min.js?v=5.3.9"></script>
  <script src="../javascript/linkNavBar.js?v=<?php echo assetVersion('javascript/linkNavBar.js'); ?>"></script>
  <script src="../javascript/filtri.js?v=<?php echo assetVersion('javascript/filtri.js'); ?>"></script>
</body>

</html>

<?php
mysqli_close($conn);
?>
