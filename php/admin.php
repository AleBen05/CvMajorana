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
            <li><a class="dropdown-item" href="./adminStudenti.php">Gestione studenti</a></li>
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
      <div class="col custom-col">
        <div class="py-3"></div>
        <div class="accordion"></div>
      </div>
      <div class="col custom-side"></div>
    </div>
  </div>

  <div class="modal fade" id="modificaModalCertificazioni" tabindex="-1" aria-labelledby="modificaModalCertificazioniLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" onsubmit="event.preventDefault(); salvaModificheCertificazione();">
        <div class="modal-header">
          <h5 class="modal-title" id="modificaModalCertificazioniLabel">Modifica Certificazione</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
        </div>
        <div class="modal-body">
          <input type="text" class="form-control" id="nomeCertificazioneInput" placeholder="Nuova certificazione">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Chiudi</button>
          <button type="submit" class="btn btn-primary">Salva modifiche</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal fade" id="modificaModalUniversita" tabindex="-1" aria-labelledby="modificaModalUniversitaLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" onsubmit="event.preventDefault(); salvaModificheUniversita();">
        <div class="modal-header">
          <h5 class="modal-title" id="modificaModalUniversitaLabel">Modifica Università</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
        </div>
        <div class="modal-body">
          <input type="text" class="form-control" id="nomeUniversitaInput" placeholder="Nuova università">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Chiudi</button>
          <button type="submit" class="btn btn-primary">Salva modifiche</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal fade" id="modificaModalLingue" tabindex="-1" aria-labelledby="modificaModalLingueLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" onsubmit="event.preventDefault(); salvaModificheLingua();">
        <div class="modal-header">
          <h5 class="modal-title" id="modificaModalLingueLabel">Modifica Lingua</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
        </div>
        <div class="modal-body">
          <input type="text" class="form-control" id="nomeLinguaInput" placeholder="Nuova lingua">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Chiudi</button>
          <button type="submit" class="btn btn-primary">Salva modifiche</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal fade" id="modificaModalCertificazioniLingua" tabindex="-1" aria-labelledby="modificaModalCertificazioniLinguaLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" onsubmit="event.preventDefault(); salvaModificheCertificazioneLingua();">
        <div class="modal-header">
          <h5 class="modal-title" id="modificaModalCertificazioniLinguaLabel">Certificazione Linguistica</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
        </div>
        <div class="modal-body">
          <p class="small text-muted mb-2">Lingua: <strong id="certLinguaParentLabel"></strong></p>
          <input type="text" class="form-control" id="nomeCertificazioneLinguaInput" placeholder="Nome certificazione (es. IELTS, DELF)">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Chiudi</button>
          <button type="submit" class="btn btn-primary">Salva modifiche</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal fade" id="modificaModalIndirizzi" tabindex="-1" aria-labelledby="modificaModalIndirizziLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" onsubmit="event.preventDefault(); salvaModificheIndirizzo();">
        <div class="modal-header">
          <h5 class="modal-title" id="modificaModalIndirizziLabel">Modifica Indirizzo</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
        </div>
        <div class="modal-body">
          <input type="text" class="form-control" id="nomeIndirizzoInput" placeholder="Nuovo indirizzo">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Chiudi</button>
          <button type="submit" class="btn btn-primary">Salva modifiche</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal fade" id="modificaModalCompetenze" tabindex="-1" aria-labelledby="modificaModalCompetenzeLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" onsubmit="event.preventDefault(); salvaModificheCompetenza();">
        <div class="modal-header">
          <h5 class="modal-title" id="modificaModalCompetenzeLabel">Competenza Tecnica</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
        </div>
        <div class="modal-body">
          <p class="small text-muted mb-2">Indirizzo: <strong id="compIndirizzoParentLabel"></strong></p>
          <div class="mb-3">
            <label for="nomeCompetenzaInput" class="form-label">Codice / Nome competenza</label>
            <input type="text" class="form-control" id="nomeCompetenzaInput" placeholder="es. c5">
          </div>
          <div>
            <label for="descrizioneCompetenzaInput" class="form-label">Descrizione</label>
            <textarea class="form-control" id="descrizioneCompetenzaInput" rows="4" placeholder="Descrizione della competenza"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Chiudi</button>
          <button type="submit" class="btn btn-primary">Salva modifiche</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal fade" id="confermaEliminaModal" tabindex="-1" aria-labelledby="confermaEliminaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="confermaEliminaModalLabel">Conferma eliminazione</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
        </div>
        <div class="modal-body">
          <p class="mb-0" id="confermaEliminaMessaggio">Sei sicuro di voler eliminare questa voce?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
          <button type="button" class="btn btn-danger" id="confermaEliminaBtn">Elimina</button>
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
      <div class="toast-body">
        Modifica salvata con successo
      </div>
    </div>
  </div>

  <script src="../bootstrap/js/bootstrap.bundle.min.js?v=5.3.9"></script>
  <script src="../javascript/linkNavBar.js?v=<?php echo assetVersion('javascript/linkNavBar.js'); ?>"></script>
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
    var currentParent;
    var pendingDeleteAction = null;
    var certificazioniModal = new bootstrap.Modal(document.getElementById('modificaModalCertificazioni'));
    var universitaModal = new bootstrap.Modal(document.getElementById('modificaModalUniversita'));
    var lingueModal = new bootstrap.Modal(document.getElementById('modificaModalLingue'));
    var certificazioniLinguaModal = new bootstrap.Modal(document.getElementById('modificaModalCertificazioniLingua'));
    var indirizziModal = new bootstrap.Modal(document.getElementById('modificaModalIndirizzi'));
    var competenzeModal = new bootstrap.Modal(document.getElementById('modificaModalCompetenze'));
    var confermaEliminaModal = new bootstrap.Modal(document.getElementById('confermaEliminaModal'));

    // Porta il focus automaticamente sul campo principale all'apertura di ciascuna modale
    [
      ['modificaModalCertificazioni', 'nomeCertificazioneInput'],
      ['modificaModalUniversita', 'nomeUniversitaInput'],
      ['modificaModalLingue', 'nomeLinguaInput'],
      ['modificaModalCertificazioniLingua', 'nomeCertificazioneLinguaInput'],
      ['modificaModalIndirizzi', 'nomeIndirizzoInput'],
      ['modificaModalCompetenze', 'nomeCompetenzaInput']
    ].forEach(function(pair) {
      const modalEl = document.getElementById(pair[0]);
      const inputEl = document.getElementById(pair[1]);
      modalEl.addEventListener('shown.bs.modal', function() {
        inputEl.focus();
        inputEl.select();
      });
    });

    // Conferma eliminazione dalla modale Bootstrap
    document.getElementById('confermaEliminaBtn').addEventListener('click', function() {
      const actionToRun = pendingDeleteAction;
      pendingDeleteAction = null;
      confermaEliminaModal.hide();
      if (typeof actionToRun === 'function') {
        actionToRun();
      }
    });

    document.getElementById('confermaEliminaModal').addEventListener('hidden.bs.modal', function() {
      pendingDeleteAction = null;
    });

    function chiediConfermaElimina(messaggio, onConfirm) {
      document.getElementById('confermaEliminaMessaggio').textContent = messaggio;
      pendingDeleteAction = onConfirm;
      confermaEliminaModal.show();
    }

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
      const parent = btn.dataset.parent || '';
      const desc = btn.dataset.desc || '';

      if (action === 'edit' || action === 'add') {
        const value = action === 'add' ? 'add' : name;
        if (entity === 'Certificazione') {
          apriModificaModalCertificazioni(value);
        } else if (entity === 'Universita') {
          apriModificaModalUniversita(value);
        } else if (entity === 'Lingua') {
          apriModificaModalLingua(value);
        } else if (entity === 'CertificazioneLingua') {
          apriModificaModalCertificazioneLingua(parent, value);
        } else if (entity === 'Indirizzo') {
          apriModificaModalIndirizzo(value);
        } else if (entity === 'Competenza') {
          apriModificaModalCompetenza(parent, value, action === 'add' ? '' : desc);
        }
      } else if (action === 'delete') {
        if (entity === 'Certificazione') {
          chiediConfermaElimina('Sei sicuro di voler eliminare la certificazione "' + name + '"?', function() {
            eliminaCertificazioni(name);
          });
        } else if (entity === 'Universita') {
          chiediConfermaElimina('Sei sicuro di voler eliminare l\'università "' + name + '"?', function() {
            eliminaUniversita(name);
          });
        } else if (entity === 'Lingua') {
          chiediConfermaElimina('Sei sicuro di voler eliminare la lingua "' + name + '"?', function() {
            eliminaLingua(name);
          });
        } else if (entity === 'CertificazioneLingua') {
          chiediConfermaElimina('Sei sicuro di voler eliminare la certificazione "' + name + '" della lingua "' + parent + '"?', function() {
            eliminaCertificazioneLingua(parent, name);
          });
        } else if (entity === 'Indirizzo') {
          chiediConfermaElimina('Sei sicuro di voler eliminare l\'indirizzo "' + name + '"?', function() {
            eliminaIndirizzo(name);
          });
        } else if (entity === 'Competenza') {
          chiediConfermaElimina('Sei sicuro di voler eliminare la competenza "' + name + '" dell\'indirizzo "' + parent + '"?', function() {
            eliminaCompetenza(parent, name);
          });
        }
      }
    });

    function impostaTitoloModale(modalId, titolo, testoBottone) {
      const modalEl = document.getElementById(modalId);
      const titleEl = modalEl.querySelector('.modal-title');
      const submitBtn = modalEl.querySelector('button[type="submit"]');
      if (titleEl) titleEl.textContent = titolo;
      if (submitBtn) submitBtn.textContent = testoBottone;
    }

    function apriModificaModalCertificazioni(nomeCertificazione) {
      old = nomeCertificazione;
      const isAdd = nomeCertificazione === 'add';
      impostaTitoloModale('modificaModalCertificazioni', isAdd ? 'Aggiungi Certificazione' : 'Modifica Certificazione', isAdd ? 'Aggiungi' : 'Salva modifiche');
      const input = document.getElementById('nomeCertificazioneInput');
      input.value = isAdd ? '' : nomeCertificazione;
      certificazioniModal.show();
    }

    function apriModificaModalUniversita(nomeUniversita) {
      old = nomeUniversita;
      const isAdd = nomeUniversita === 'add';
      impostaTitoloModale('modificaModalUniversita', isAdd ? 'Aggiungi Università' : 'Modifica Università', isAdd ? 'Aggiungi' : 'Salva modifiche');
      const input = document.getElementById('nomeUniversitaInput');
      input.value = isAdd ? '' : nomeUniversita;
      universitaModal.show();
    }

    function apriModificaModalLingua(nomeLingua) {
      old = nomeLingua;
      const isAdd = nomeLingua === 'add';
      impostaTitoloModale('modificaModalLingue', isAdd ? 'Aggiungi Lingua' : 'Modifica Lingua', isAdd ? 'Aggiungi' : 'Salva modifiche');
      const input = document.getElementById('nomeLinguaInput');
      input.value = isAdd ? '' : nomeLingua;
      lingueModal.show();
    }

    function apriModificaModalCertificazioneLingua(nomeLingua, nomeCertificazione) {
      currentParent = nomeLingua;
      old = nomeCertificazione;
      const isAdd = nomeCertificazione === 'add';
      impostaTitoloModale('modificaModalCertificazioniLingua', isAdd ? 'Aggiungi Certificazione Linguistica' : 'Modifica Certificazione Linguistica', isAdd ? 'Aggiungi' : 'Salva modifiche');
      document.getElementById('certLinguaParentLabel').textContent = nomeLingua;
      const input = document.getElementById('nomeCertificazioneLinguaInput');
      input.value = isAdd ? '' : nomeCertificazione;
      certificazioniLinguaModal.show();
    }

    function apriModificaModalIndirizzo(nomeIndirizzo) {
      old = nomeIndirizzo;
      const isAdd = nomeIndirizzo === 'add';
      impostaTitoloModale('modificaModalIndirizzi', isAdd ? 'Aggiungi Indirizzo' : 'Modifica Indirizzo', isAdd ? 'Aggiungi' : 'Salva modifiche');
      const input = document.getElementById('nomeIndirizzoInput');
      input.value = isAdd ? '' : nomeIndirizzo;
      indirizziModal.show();
    }

    function apriModificaModalCompetenza(nomeIndirizzo, nomeCompetenza, descrizione) {
      currentParent = nomeIndirizzo;
      old = nomeCompetenza;
      const isAdd = nomeCompetenza === 'add';
      impostaTitoloModale('modificaModalCompetenze', isAdd ? 'Aggiungi Competenza Tecnica' : 'Modifica Competenza Tecnica', isAdd ? 'Aggiungi' : 'Salva modifiche');
      document.getElementById('compIndirizzoParentLabel').textContent = nomeIndirizzo;
      document.getElementById('nomeCompetenzaInput').value = isAdd ? '' : nomeCompetenza;
      document.getElementById('descrizioneCompetenzaInput').value = descrizione || '';
      competenzeModal.show();
    }

    function salvaModificheCertificazione() {
      const nomeCertificazione = document.getElementById('nomeCertificazioneInput').value;
      const nomeCertificazioneOld = old;
      adminPost('./aggiorna/aggiornaCertificazioni.php', { nomeCertificazione: nomeCertificazione, nomeCertificazioneOld: nomeCertificazioneOld })
        .then(function(response) {
          certificazioniModal.hide();
          aggiornaAccordation();
          mostraToast(response || 'Modifica salvata con successo');
        })
        .catch(function(err) {
          mostraToast(err.message || 'Errore durante il salvataggio della certificazione.', true);
        });
    }

    function salvaModificheUniversita() {
      const nomeUniversita = document.getElementById('nomeUniversitaInput').value;
      const nomeUniversitaOld = old;
      adminPost('./aggiorna/aggiornaUniversita.php', { nomeUniversita: nomeUniversita, nomeUniversitaOld: nomeUniversitaOld })
        .then(function(response) {
          universitaModal.hide();
          aggiornaAccordation();
          mostraToast(response || 'Modifica salvata con successo');
        })
        .catch(function(err) {
          mostraToast(err.message || "Errore durante il salvataggio dell'università.", true);
        });
    }

    function salvaModificheLingua() {
      const nomeLingua = document.getElementById('nomeLinguaInput').value;
      const nomeLinguaOld = old;
      adminPost('./aggiorna/aggiornaLingue.php', { nomeLingua: nomeLingua, nomeLinguaOld: nomeLinguaOld })
        .then(function(response) {
          lingueModal.hide();
          aggiornaAccordation();
          mostraToast(response || 'Modifica salvata con successo');
        })
        .catch(function(err) {
          mostraToast(err.message || 'Errore durante il salvataggio della lingua.', true);
        });
    }

    function salvaModificheCertificazioneLingua() {
      const nomeCertificazione = document.getElementById('nomeCertificazioneLinguaInput').value;
      adminPost('./aggiorna/aggiornaCertificazioniLingua.php', {
        nomeLingua: currentParent,
        nomeCertificazione: nomeCertificazione,
        nomeCertificazioneOld: old
      })
        .then(function(response) {
          certificazioniLinguaModal.hide();
          aggiornaAccordation();
          mostraToast(response || 'Modifica salvata con successo');
        })
        .catch(function(err) {
          mostraToast(err.message || 'Errore durante il salvataggio della certificazione linguistica.', true);
        });
    }

    function salvaModificheIndirizzo() {
      const nomeIndirizzo = document.getElementById('nomeIndirizzoInput').value;
      adminPost('./aggiorna/aggiornaIndirizzi.php', { nomeIndirizzo: nomeIndirizzo, nomeIndirizzoOld: old })
        .then(function(response) {
          indirizziModal.hide();
          aggiornaAccordation();
          mostraToast(response || 'Modifica salvata con successo');
        })
        .catch(function(err) {
          mostraToast(err.message || "Errore durante il salvataggio dell'indirizzo.", true);
        });
    }

    function salvaModificheCompetenza() {
      const nomeCompetenza = document.getElementById('nomeCompetenzaInput').value;
      const descrizioneCompetenza = document.getElementById('descrizioneCompetenzaInput').value;
      adminPost('./aggiorna/aggiornaCompetenze.php', {
        nomeIndirizzo: currentParent,
        nomeCompetenza: nomeCompetenza,
        nomeCompetenzaOld: old,
        descrizioneCompetenza: descrizioneCompetenza
      })
        .then(function(response) {
          competenzeModal.hide();
          aggiornaAccordation();
          mostraToast(response || 'Modifica salvata con successo');
        })
        .catch(function(err) {
          mostraToast(err.message || 'Errore durante il salvataggio della competenza.', true);
        });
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
    }

    function eliminaCertificazioneLingua(nomeLingua, nomeCertificazione) {
      adminPost('./aggiorna/aggiornaCertificazioniLingua.php', {
        nomeLingua: nomeLingua,
        nomeCertificazione: nomeCertificazione,
        nomeCertificazioneOld: 'del'
      })
        .then(function(response) {
          aggiornaAccordation();
          mostraToast(response || 'Cancellazione avvenuta con successo.');
        })
        .catch(function(err) {
          mostraToast(err.message || "Errore durante l'eliminazione della certificazione linguistica.", true);
        });
    }

    function eliminaIndirizzo(nomeIndirizzo) {
      adminPost('./aggiorna/aggiornaIndirizzi.php', { nomeIndirizzo: nomeIndirizzo, nomeIndirizzoOld: 'del' })
        .then(function(response) {
          aggiornaAccordation();
          mostraToast(response || 'Cancellazione avvenuta con successo.');
        })
        .catch(function(err) {
          mostraToast(err.message || "Errore durante l'eliminazione dell'indirizzo.", true);
        });
    }

    function eliminaCompetenza(nomeIndirizzo, nomeCompetenza) {
      adminPost('./aggiorna/aggiornaCompetenze.php', {
        nomeIndirizzo: nomeIndirizzo,
        nomeCompetenza: nomeCompetenza,
        nomeCompetenzaOld: 'del'
      })
        .then(function(response) {
          aggiornaAccordation();
          mostraToast(response || 'Cancellazione avvenuta con successo.');
        })
        .catch(function(err) {
          mostraToast(err.message || "Errore durante l'eliminazione della competenza.", true);
        });
    }

    function aggiornaAccordation() {
      const accordionEl = document.querySelector('.accordion');
      // Memorizza gli ID dei pannelli aperti per ripristinarli dopo il ricaricamento
      const openIds = Array.from(accordionEl.querySelectorAll('.collapse.show'))
        .map(function(el) { return el.id; })
        .filter(Boolean);

      adminPost('./aggiorna/aggiornaAccordation.php')
        .then(function(html) {
          accordionEl.innerHTML = html;
          openIds.forEach(function(id) {
            const target = document.getElementById(id);
            if (target) {
              target.classList.add('show');
              const toggleBtn = accordionEl.querySelector('[data-bs-target="#' + id + '"]');
              if (toggleBtn) {
                toggleBtn.classList.remove('collapsed');
                toggleBtn.setAttribute('aria-expanded', 'true');
              }
            }
          });
        })
        .catch(function(err) {
          console.error("Errore durante il caricamento dei dati dell'accordion:", err);
          mostraToast("Errore durante il caricamento dell'elenco.", true);
        });
    }
  </script>
</body>
</html>
