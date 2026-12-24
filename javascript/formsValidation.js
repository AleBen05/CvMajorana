(function () {
  'use strict';

  var forms = document.querySelectorAll('.needs-validation');
  var pwd = document.querySelector('#password'); // Password
  var cpwd = document.querySelector('#confermaPassword'); // Conferma password
  var emailScolastica = document.querySelector('#emailScolastica'); // Email scolastica
  var emailPersonale = document.querySelector('#emailPersonale'); // Email di contatto
  var dataNascita = document.querySelector('#dataNascita'); // Data di nascita
  var salvaFeedback = document.querySelector('#salvaFeedback'); // Banner riepilogo errori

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

  Array.from(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      var haErroriCustom = false;

      // Controllo sulle date di inizio e fine del PCTO / esperienze lavorative
      var sections = form.querySelectorAll('.esperienzaLavorativa');
      for (var i = 0; i < sections.length; i++) {
        var dataInizioInput = sections[i].querySelector('.dataInizio');
        var dataFineInput = sections[i].querySelector('.dataFine');
        var dataFeedback = sections[i].querySelector('.dataFeedback');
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

      // Controllo complessità e corrispondenza password
      var pwdFeedback = form.querySelector('#passwordFeedback');
      var cpwdFeedback = form.querySelector('#confermaPasswordFeedback');
      if (pwd && cpwd) {
        var passwordValida = pwd.value.length >= 8 &&
          !/\s/.test(pwd.value) &&
          /[A-Z]/.test(pwd.value) &&
          /[0-9]/.test(pwd.value) &&
          /[^a-zA-Z0-9]/.test(pwd.value);

        if (!passwordValida) {
          impostaErrore(
            pwd,
            pwdFeedback,
            'La password deve avere almeno 8 caratteri, una maiuscola, un numero, un carattere speciale e nessuno spazio.'
          );
          pulisciErrore(cpwd, cpwdFeedback);
          haErroriCustom = true;
        } else if (pwd.value !== cpwd.value) {
          pulisciErrore(pwd, pwdFeedback);
          impostaErrore(cpwd, cpwdFeedback, 'I valori dei campi password non corrispondono.');
          haErroriCustom = true;
        } else {
          pulisciErrore(pwd, pwdFeedback);
          pulisciErrore(cpwd, cpwdFeedback);
        }
      }

      // Controllo che l'email scolastica non sia uguale all'email di contatto
      var emailPersonaleFeedback = form.querySelector('#emailPersonaleFeedback');
      if (emailScolastica && emailPersonale) {
        var emailScolVal = emailScolastica.value.trim().toLowerCase();
        var emailPersVal = emailPersonale.value.trim().toLowerCase();
        if (emailPersVal !== '' && emailScolVal === emailPersVal) {
          impostaErrore(
            emailPersonale,
            emailPersonaleFeedback,
            "L'email di contatto non può essere uguale all'email scolastica."
          );
          haErroriCustom = true;
        } else {
          pulisciErrore(emailPersonale, emailPersonaleFeedback);
        }
      }

      // Controllo che lo studente abbia un'età compresa tra 16 e 100 anni
      var dataNascitaFeedback = form.querySelector('#dataNascitaFeedback');
      if (dataNascita && dataNascita.value) {
        var today = new Date();
        var birthDate = new Date(dataNascita.value);
        var age = today.getFullYear() - birthDate.getFullYear();
        var monthDiff = today.getMonth() - birthDate.getMonth();
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
          age--;
        }
        if (age < 16 || age > 100) {
          impostaErrore(dataNascita, dataNascitaFeedback, "La data di nascita deve corrispondere a un'età compresa tra 16 e 100 anni.");
          haErroriCustom = true;
        } else {
          pulisciErrore(dataNascita, dataNascitaFeedback);
        }
      }

      if (haErroriCustom || !form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();

        // Scorre e porta il focus al primo campo non valido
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

      form.classList.add('was-validated');
    }, false);

    // Rimuove lo stato di errore personalizzato mentre l'utente corregge i campi
    form.addEventListener('input', function (event) {
      var target = event.target;
      if (salvaFeedback) {
        salvaFeedback.classList.add('d-none');
      }
      if (target && (target.id === 'password' || target.id === 'confermaPassword' || target.id === 'emailPersonale' || target.id === 'dataNascita')) {
        target.setCustomValidity('');
        target.classList.remove('is-invalid');
        var fb = form.querySelector('#' + target.id + 'Feedback');
        if (fb) {
          fb.style.display = '';
        }
      } else if (target && (target.classList.contains('dataInizio') || target.classList.contains('dataFine'))) {
        var expRow = target.closest('.esperienzaLavorativa');
        if (expRow) {
          var di = expRow.querySelector('.dataInizio');
          var df = expRow.querySelector('.dataFine');
          var dfb = expRow.querySelector('.dataFeedback');
          pulisciErrore(di, dfb);
          if (df) {
            df.classList.remove('is-invalid');
          }
        }
      }
    });
  });
})();
