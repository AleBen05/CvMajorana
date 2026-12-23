<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

startSecureSession();
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$csrf = csrfToken();
?>

<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e($csrf); ?>">
  <link rel="icon" href="../images/logoMajorana.webp" type="image/webp">
  <title>CVMajorana</title>
  <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      min-width: 365px;
    }
  </style>
</head>
<body>
  <nav class="navbar bg-body-tertiary">
    <div class="container">
      <div class="navbar-brand">
        <img src="../images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30" class="d-inline-block align-text-top" style="cursor: pointer;">
        <span class="font-weight-bold d-none d-sm-inline" id="5@Solution" style="font-weight: bold; cursor: pointer;">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span class="" id="home" style="cursor: pointer;">CVMajorana</span>
      </div>
      <div>
        <a class="btn btn-outline-primary" href="./cambiaPassword.php">Cambia password</a>
        <a class="btn btn-primary" href="./logout.php">Logout</a>
        <a class="btn btn-primary" href="../index.html">Home</a>
      </div>
    </div>
  </nav>
  <div class="container">
    <style>
      .custom-col {
        flex: 0 0 auto;
        width: 1400px;
        max-width: 100%;
      }
      .custom-side {
        flex-grow: 1;
      }
    </style>
    <div class="row">
      <div class="col custom-side"></div>
      <div class="col custom-col">
        <div class="py-3"></div>
        <div class="accordion">

          </div>




        </div>
      </div>
      <div class="col custom-side"></div>
    </div>
  </div>

  <div class="modal fade" id="modificaModalCertificazioni" tabindex="-1" aria-labelledby="modificaModalCertificazioniLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modificaModalCertificazioniLabel">Modifica Certificazione</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="text" class="form-control" id="nomeCertificazioneInput" placeholder="Nuova certificazione">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Chiudi</button>
          <button type="button" class="btn btn-primary" onclick="salvaModificheCertificazione()">Salva modifiche</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modificaModalUniversita" tabindex="-1" aria-labelledby="modificaModalUniversitaLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modificaModalUniversitaLabel">Modifica Università</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="text" class="form-control" id="nomeUniversitaInput" placeholder="Nuova università">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Chiudi</button>
          <button type="button" class="btn btn-primary" onclick="salvaModificheUniversita()">Salva modifiche</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modificaModalLingue" tabindex="-1" aria-labelledby="modificaModalLingueLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modificaModalLingueLabel">Modifica Lingua</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="text" class="form-control" id="nomeLinguaInput" placeholder="Nuova lingua">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Chiudi</button>
          <button type="button" class="btn btn-primary" onclick="salvaModificheLingua()">Salva modifiche</button>
        </div>
      </div>
    </div>
  </div>

  <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
    <div id="liveToast" class="toast bg-success text-white" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="3000">
      <div class="toast-header">
        <strong class="me-auto">Successo</strong>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
      <div class="toast-body">
        Modifica salvata con successo
      </div>
    </div>
  </div>

  <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../javascript/linkNavBar.js"></script>
  <script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const toastEl = document.getElementById('liveToast');
    const toastLive = new bootstrap.Toast(toastEl);

    function mostraToast(messaggio, isError = false) {
      toastEl.classList.toggle('bg-success', !isError);
      toastEl.classList.toggle('bg-danger', isError);
      toastEl.querySelector('.toast-header strong').textContent = isError ? 'Errore' : 'Successo';
      toastEl.querySelector('.toast-body').textContent = messaggio;
      toastLive.show();
    }

    function adminPost(url, params) {
      const body = new URLSearchParams(params || {});
      return fetch(url, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
          'X-CSRF-Token': csrfToken
        },
        body: body.toString()
      }).then(function(response) {
        return response.text().then(function(text) {
          if (!response.ok) {
            throw new Error(text || 'Errore nella richiesta.');
          }
          return text;
        });
      });
    }

    var old;
    var certificazioniModal = new bootstrap.Modal(document.getElementById('modificaModalCertificazioni'));
    var universitaModal = new bootstrap.Modal(document.getElementById('modificaModalUniversita'));
    var lingueModal = new bootstrap.Modal(document.getElementById('modificaModalLingue'));

    document.addEventListener('DOMContentLoaded', function() {
      aggiornaAccordation();
    });

    document.addEventListener('click', function(event) {
      const btn = event.target.closest('.admin-action-btn');
      if (!btn) {
        return;
      }
      const action = btn.dataset.action;
      const entity = btn.dataset.entity;
      const name = btn.dataset.name;

      if (action === 'edit' || action === 'add') {
        const value = action === 'add' ? 'add' : name;
        if (entity === 'Certificazione') {
          apriModificaModalCertificazioni(value);
        } else if (entity === 'Universita') {
          apriModificaModalUniversita(value);
        } else if (entity === 'Lingua') {
          apriModificaModalLingua(value);
        }
      } else if (action === 'delete') {
        if (entity === 'Certificazione') {
          eliminaCertificazioni(name);
        } else if (entity === 'Universita') {
          eliminaUniversita(name);
        } else if (entity === 'Lingua') {
          eliminaLingua(name);
        }
      }
    });

    function apriModificaModalCertificazioni(nomeCertificazione) {
      old = nomeCertificazione;
      const input = document.getElementById('nomeCertificazioneInput');
      input.value = nomeCertificazione === 'add' ? '' : nomeCertificazione;
      certificazioniModal.show();
    }

    function apriModificaModalUniversita(nomeUniversita) {
      old = nomeUniversita;
      const input = document.getElementById('nomeUniversitaInput');
      input.value = nomeUniversita === 'add' ? '' : nomeUniversita;
      universitaModal.show();
    }

    function apriModificaModalLingua(nomeLingua) {
      old = nomeLingua;
      const input = document.getElementById('nomeLinguaInput');
      input.value = nomeLingua === 'add' ? '' : nomeLingua;
      lingueModal.show();
    }

    function salvaModificheCertificazione() {
      const nomeCertificazione = document.getElementById('nomeCertificazioneInput').value;
      const nomeCertificazioneOld = old;
      adminPost('./aggiorna/aggiornaCertificazioni.php', { nomeCertificazione: nomeCertificazione, nomeCertificazioneOld: nomeCertificazioneOld })
        .then(function(response) {
          aggiornaAccordation();
          mostraToast(response || 'Modifica salvata con successo');
        })
        .catch(function(err) {
          mostraToast(err.message || 'Errore durante il salvataggio della certificazione.', true);
        });
      certificazioniModal.hide();
    }

    function salvaModificheUniversita() {
      const nomeUniversita = document.getElementById('nomeUniversitaInput').value;
      const nomeUniversitaOld = old;
      adminPost('./aggiorna/aggiornaUniversita.php', { nomeUniversita: nomeUniversita, nomeUniversitaOld: nomeUniversitaOld })
        .then(function(response) {
          aggiornaAccordation();
          mostraToast(response || 'Modifica salvata con successo');
        })
        .catch(function(err) {
          mostraToast(err.message || "Errore durante il salvataggio dell'università.", true);
        });
      universitaModal.hide();
    }

    function salvaModificheLingua() {
      const nomeLingua = document.getElementById('nomeLinguaInput').value;
      const nomeLinguaOld = old;
      adminPost('./aggiorna/aggiornaLingue.php', { nomeLingua: nomeLingua, nomeLinguaOld: nomeLinguaOld })
        .then(function(response) {
          aggiornaAccordation();
          mostraToast(response || 'Modifica salvata con successo');
        })
        .catch(function(err) {
          mostraToast(err.message || 'Errore durante il salvataggio della lingua.', true);
        });
      lingueModal.hide();
    }

    function eliminaCertificazioni(nomeCertificazione) {
      adminPost('./aggiorna/aggiornaCertificazioni.php', { nomeCertificazione: nomeCertificazione, nomeCertificazioneOld: 'del' })
        .then(function(response) {
          aggiornaAccordation();
          mostraToast(response || 'Cancellazione avvenuta con successo.');
        })
        .catch(function(err) {
          mostraToast(err.message || "Errore durante l'eliminazione della certificazione.", true);
        });
      certificazioniModal.hide();
    }

    function eliminaUniversita(nomeUniversita) {
      adminPost('./aggiorna/aggiornaUniversita.php', { nomeUniversita: nomeUniversita, nomeUniversitaOld: 'del' })
        .then(function(response) {
          aggiornaAccordation();
          mostraToast(response || 'Cancellazione avvenuta con successo.');
        })
        .catch(function(err) {
          mostraToast(err.message || "Errore durante l'eliminazione dell'università.", true);
        });
      universitaModal.hide();
    }

    function eliminaLingua(nomeLingua) {
      adminPost('./aggiorna/aggiornaLingue.php', { nomeLingua: nomeLingua, nomeLinguaOld: 'del' })
        .then(function(response) {
          aggiornaAccordation();
          mostraToast(response || 'Cancellazione avvenuta con successo.');
        })
        .catch(function(err) {
          mostraToast(err.message || "Errore durante l'eliminazione della lingua.", true);
        });
      lingueModal.hide();
    }

    function aggiornaAccordation() {
      adminPost('./aggiorna/aggiornaAccordation.php')
        .then(function(html) {
          document.querySelector('.accordion').innerHTML = html;
        })
        .catch(function(err) {
          console.error("Errore durante il caricamento dei dati dell'accordion:", err);
          mostraToast("Errore durante il caricamento dell'elenco.", true);
        });
    }
  </script>
</body>
</html>
