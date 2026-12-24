// Validazione lato client del modulo di modifica profilo (php/privato.php)
const emailScolastica = document.getElementById('emailScolastica');
const emailPersonale = document.getElementById('emailPersonale');
const dataNascita = document.getElementById('dataNascita');

const emailScolasticaFeedback = document.getElementById('emailScolasticaFeedback');
const emailPersonaleFeedback = document.getElementById('emailPersonaleFeedback');
const dataNascitaFeedback = document.getElementById('dataNascitaFeedback');
const salvaFeedback = document.getElementById('salvaFeedback');

(function () {
  'use strict';

  function impostaErrore(input, feedbackEl, messaggio) {
    if (!input) {
      return;
    }
    input.setCustomValidity(messaggio);
    input.classList.add('is-invalid');
    if (feedbackEl) {
      feedbackEl.textContent = messaggio;
      feedbackEl.style.display = 'block';
    }
  }

  function pulisciErrore(input, feedbackEl) {
    if (!input) {
      return;
    }
    input.setCustomValidity('');
    input.classList.remove('is-invalid');
    if (feedbackEl) {
      feedbackEl.style.display = '';
    }
  }

  // Trova tutti i form che necessitano di validazione
  var forms = document.querySelectorAll('.needs-validation');

  Array.from(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      var haErroriCustom = false;

      // Controllo che l'email scolastica e quella personale siano diverse
      if (emailScolastica && emailPersonale) {
        var emailScolVal = emailScolastica.value.trim().toLowerCase();
        var emailPersVal = emailPersonale.value.trim().toLowerCase();
        if (emailPersVal !== '' && emailScolVal === emailPersVal) {
          impostaErrore(
            emailPersonale,
            emailPersonaleFeedback,
            "L'email personale deve essere diversa da quella scolastica."
          );
          if (emailScolasticaFeedback) {
            emailScolasticaFeedback.style.display = 'none';
          }
          haErroriCustom = true;
        } else {
          pulisciErrore(emailPersonale, emailPersonaleFeedback);
          pulisciErrore(emailScolastica, emailScolasticaFeedback);
        }
      }

      // Controllo che lo studente abbia almeno 16 anni
      if (dataNascita && dataNascita.value) {
        const oggi = new Date();
        const nascita = new Date(dataNascita.value);
        let eta = oggi.getFullYear() - nascita.getFullYear();
        const mesi = oggi.getMonth() - nascita.getMonth();
        if (mesi < 0 || (mesi === 0 && oggi.getDate() < nascita.getDate())) {
          eta--;
        }

        if (eta < 16 || eta > 100) {
          impostaErrore(dataNascita, dataNascitaFeedback, "La data di nascita deve corrispondere a un'età compresa tra 16 e 100 anni.");
          haErroriCustom = true;
        } else {
          pulisciErrore(dataNascita, dataNascitaFeedback);
        }
      }

      // Controllo sulle date di inizio e fine per ogni sezione di esperienza lavorativa
      var sections = form.querySelectorAll('.esperienzaLavorativa');
      for (let i = 0; i < sections.length; i++) {
        var dataInizioInput = sections[i].querySelector('.dataInizio');
        var dataFineInput = sections[i].querySelector('.dataFine');
        var dataFeedback = sections[i].querySelector('.dataFeedback, [id^="dataFeedback"]');
        var dataInizio = dataInizioInput ? dataInizioInput.value : '';
        var dataFine = dataFineInput ? dataFineInput.value : '';

        if (dataInizio && dataFine && dataInizio > dataFine) {
          impostaErrore(
            dataInizioInput,
            dataFeedback,
            'La data di inizio non può essere successiva alla data di fine.'
          );
          if (dataFineInput) {
            dataFineInput.classList.add('is-invalid');
          }
          haErroriCustom = true;
        } else {
          pulisciErrore(dataInizioInput, dataFeedback);
          if (dataFineInput) {
            dataFineInput.classList.remove('is-invalid');
          }
        }
      }

      if (haErroriCustom || !form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();

        // Scorre e porta il focus al primo campo non valido per rendere chiaro cosa blocca il salvataggio
        var primoErrore = form.querySelector('.is-invalid, :invalid');
        if (salvaFeedback) {
          var labelText = '';
          if (primoErrore) {
            var container = primoErrore.closest('.py-2') || primoErrore.parentElement;
            var labelEl = container ? container.querySelector('label') : null;
            if (labelEl) {
              labelText = labelEl.textContent.trim();
            }
          }
          salvaFeedback.textContent = labelText
            ? 'Impossibile salvare: controlla il campo "' + labelText + '" e gli altri campi evidenziati in rosso.'
            : 'Impossibile salvare: controlla i campi evidenziati in rosso.';
          salvaFeedback.classList.remove('d-none');
        }
        if (primoErrore && typeof primoErrore.scrollIntoView === 'function') {
          primoErrore.scrollIntoView({ behavior: 'smooth', block: 'center' });
          if (typeof primoErrore.focus === 'function') {
            primoErrore.focus({ preventScroll: true });
          }
        }
      } else if (salvaFeedback) {
        salvaFeedback.classList.add('d-none');
      }

      // Aggiunge lo stato di validazione Bootstrap al form
      form.classList.add('was-validated');
    }, false);

    // Pulisce gli errori personalizzati mentre l'utente modifica i campi
    form.addEventListener('input', function (event) {
      var target = event.target;
      if (salvaFeedback) {
        salvaFeedback.classList.add('d-none');
      }
      if (target && (target.id === 'emailPersonale' || target.id === 'dataNascita')) {
        var fb = target.id === 'emailPersonale' ? emailPersonaleFeedback : dataNascitaFeedback;
        pulisciErrore(target, fb);
      } else if (target && (target.classList.contains('dataInizio') || target.classList.contains('dataFine'))) {
        var expRow = target.closest('.esperienzaLavorativa');
        if (expRow) {
          var di = expRow.querySelector('.dataInizio');
          var df = expRow.querySelector('.dataFine');
          var dfb = expRow.querySelector('.dataFeedback, [id^="dataFeedback"]');
          pulisciErrore(di, dfb);
          if (df) {
            df.classList.remove('is-invalid');
          }
        }
      }
    });
  });
})();
