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
  <link rel="icon" href="../images/logoMajorana.webp" type="image/x-icon">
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
        <span class="font-weight-bold d-none d-sm-inline" id="5@Solution" style="font-weight: bold;" style="cursor: pointer;">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span class="" id="home" style="cursor: pointer;">CVMajorana</span>
      </div>
      <div>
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
          <h5 class="modal-title" id="modificaModalLabel">Modifica Certificazione</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="text" class="form-control" id="nomeCertificazioneInput" placeholder="Nuovo certificazione">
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
          <h5 class="modal-title" id="modificaModalLabel">Modifica Università</h5>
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

  <div class="modal fade" id="modificaModalLingue" tabindex="-1" aria-labelledby="modificaModalUniversitaLingue" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modificaModalLabel">Modifica Lingua</h5>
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
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    $.ajaxSetup({
      headers: {
        'X-CSRF-Token': csrfToken
      }
    });

    const toastEl = document.getElementById('liveToast');
    const toastLive = new bootstrap.Toast(toastEl);

    function mostraToast(messaggio, isError = false) {
      toastEl.classList.toggle('bg-success', !isError);
      toastEl.classList.toggle('bg-danger', isError);
      toastEl.querySelector('.toast-header strong').textContent = isError ? 'Errore' : 'Successo';
      toastEl.querySelector('.toast-body').textContent = messaggio;
      toastLive.show();
    }

    var old;
    var certificazioniModal = new bootstrap.Modal(document.getElementById('modificaModalCertificazioni'));
    var universitaModal = new bootstrap.Modal(document.getElementById('modificaModalUniversita'));
    var lingueModal = new bootstrap.Modal(document.getElementById('modificaModalLingue'));

    document.addEventListener('DOMContentLoaded', function() {
      aggiornaAccordation();
    });

    $(document).on('click', '.admin-action-btn', function() {
      const action = this.dataset.action;
      const entity = this.dataset.entity;
      const name = this.dataset.name;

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
        var input = document.getElementById('nomeCertificazioneInput');
        input.value = nomeCertificazione === 'add' ? '' : nomeCertificazione;
        certificazioniModal.show();
    }

    function apriModificaModalUniversita(nomeUniversita) {
        old = nomeUniversita;
        var input = document.getElementById('nomeUniversitaInput');
        input.value = nomeUniversita === 'add' ? '' : nomeUniversita;
        universitaModal.show();
    }

    function apriModificaModalLingua(nomeLingua) {
        old = nomeLingua;
        var input = document.getElementById('nomeLinguaInput');
        input.value = nomeLingua === 'add' ? '' : nomeLingua;
        lingueModal.show();
    }

    function salvaModificheCertificazione() {
      var nomeCertificazione = $('#nomeCertificazioneInput').val();
      var nomeCertificazioneOld = old;
      $.post('./aggiorna/aggiornaCertificazioni.php', { nomeCertificazione: nomeCertificazione, nomeCertificazioneOld: nomeCertificazioneOld })
          .done(function(response) {
            aggiornaAccordation();
            mostraToast(response || 'Modifica salvata con successo');
          })
          .fail(function(xhr) {
            mostraToast(xhr.responseText || 'Errore durante il salvataggio della certificazione.', true);
          });
      certificazioniModal.hide();
    }

    function salvaModificheUniversita() {
      var nomeUniversita = $('#nomeUniversitaInput').val();
      var nomeUniversitaOld = old;
      $.post('./aggiorna/aggiornaUniversita.php', { nomeUniversita: nomeUniversita, nomeUniversitaOld: nomeUniversitaOld })
          .done(function(response) {
            aggiornaAccordation();
            mostraToast(response || 'Modifica salvata con successo');
          })
          .fail(function(xhr) {
            mostraToast(xhr.responseText || "Errore durante il salvataggio dell'università.", true);
          });
      universitaModal.hide();
    }

    function salvaModificheLingua() {
      var nomeLingua = $('#nomeLinguaInput').val();
      var nomeLinguaOld = old;
      $.post('./aggiorna/aggiornaLingue.php', { nomeLingua: nomeLingua, nomeLinguaOld: nomeLinguaOld })
          .done(function(response) {
            aggiornaAccordation();
            mostraToast(response || 'Modifica salvata con successo');
          })
          .fail(function(xhr) {
            mostraToast(xhr.responseText || 'Errore durante il salvataggio della lingua.', true);
          });
      lingueModal.hide();
    }

    function eliminaCertificazioni(nomeCertificazione) {
      $.post('./aggiorna/aggiornaCertificazioni.php', { nomeCertificazione: nomeCertificazione, nomeCertificazioneOld: 'del' })
          .done(function(response) {
            aggiornaAccordation();
            mostraToast(response || 'Cancellazione avvenuta con successo.');
          })
          .fail(function(xhr) {
            mostraToast(xhr.responseText || "Errore durante l'eliminazione della certificazione.", true);
          });
      certificazioniModal.hide();
    }

    function eliminaUniversita(nomeUniversita) {
      $.post('./aggiorna/aggiornaUniversita.php', { nomeUniversita: nomeUniversita, nomeUniversitaOld: 'del' })
          .done(function(response) {
            aggiornaAccordation();
            mostraToast(response || 'Cancellazione avvenuta con successo.');
          })
          .fail(function(xhr) {
            mostraToast(xhr.responseText || "Errore durante l'eliminazione dell'università.", true);
          });
      universitaModal.hide();
    }

    function eliminaLingua(nomeLingua) {
      $.post('./aggiorna/aggiornaLingue.php', { nomeLingua: nomeLingua, nomeLinguaOld: 'del' })
          .done(function(response) {
            aggiornaAccordation();
            mostraToast(response || 'Cancellazione avvenuta con successo.');
          })
          .fail(function(xhr) {
            mostraToast(xhr.responseText || "Errore durante l'eliminazione della lingua.", true);
          });
      lingueModal.hide();
    }

    function aggiornaAccordation() {
      $.ajax({
          url: './aggiorna/aggiornaAccordation.php',
          type: 'POST',
          success: function(data) {
              $('.accordion').html(data);
          },
          error: function(xhr, status, error) {
              console.error('Errore durante il caricamento dei dati dell\'accordione:', error);
          }
      });
    }



  </script>
</body>
</html>
