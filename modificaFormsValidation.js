// Seleziona gli elementi del form per email scolastica e personale
const emailScolastica = document.getElementById('emailScolastica');
const emailPersonale = document.getElementById('emailPersonale');
const dataNascita = document.getElementById('dataNascita');

const emailScolasticaFeedback = document.getElementById('emailScolasticaFeedback');
const emailPersonaleFeedback = document.getElementById('emailPersonaleFeedback');
const esperienzaFeedback = document.getElementById('esperienzaFeedback');
const dataNascitaFeedback = document.getElementById('dataNascitaFeedback');

// Funzione principale per la validazione del form
(function () {
  'use strict';

  // Trova tutti i form che necessitano di validazione
  var forms = document.querySelectorAll('.needs-validation');
  
  Array.from(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      // Impedisci l'invio del form se non è valido
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }

      // Controllo che l'email scolastica e quella personale siano diverse
      if (emailScolastica.value === emailPersonale.value) {
        emailScolastica.classList.add('is-invalid');
        emailPersonale.classList.add('is-invalid');
        emailPersonaleFeedback.style.display = "block";
        emailScolasticaFeedback.style.display = "block";
        event.preventDefault();
        event.stopPropagation();
      } else {
        emailScolastica.classList.remove('is-invalid');
        emailPersonale.classList.remove('is-invalid');
        emailPersonaleFeedback.style.display = "none";
        emailScolasticaFeedback.style.display = "none";
      }

      // Controllo che lo studente abbia almeno 16 anni
      const oggi = new Date();
      const nascita = new Date(dataNascita.value);
      let eta = oggi.getFullYear() - nascita.getFullYear();
      const mesi = oggi.getMonth() - nascita.getMonth();
      if (mesi < 0 || (mesi === 0 && oggi.getDate() < nascita.getDate())) {
        eta--;
      }

      if (eta < 16) {
        dataNascitaFeedback.style.display = "block";
        dataNascita.classList.add('is-invalid');
        event.preventDefault();
        event.stopPropagation();
      } else {
        dataNascita.classList.remove('is-invalid');
        dataNascitaFeedback.style.display = "none";
      }

      // Controllo sulle date di inizio e fine per ogni sezione di esperienza lavorativa
      var sections = form.querySelectorAll('.esperienzaLavorativa');
      for (let i = 0; i < sections.length; i++) {
          var dataInizio = sections[i].querySelector('.dataInizio').value;
          var dataFine = sections[i].querySelector('.dataFine').value;
          var dataFeedback = sections[i].querySelector('[id^="dataFeedback"]'); // Seleziona l'elemento con id che inizia con "dataFeedback"

          // Verifica se la data di inizio è maggiore della data di fine
          if (dataInizio && dataFine && dataInizio > dataFine) {
              dataFeedback.style.display = "block";  // Mostra il messaggio di errore
              sections[i].querySelector('.dataInizio').classList.add('is-invalid');
              sections[i].querySelector('.dataFine').classList.add('is-invalid');
              event.preventDefault();
              event.stopPropagation();
          } else {
              dataFeedback.style.display = "none";  // Nasconde il messaggio di errore
              sections[i].querySelector('.dataInizio').classList.remove('is-invalid');
              sections[i].querySelector('.dataFine').classList.remove('is-invalid');
          }
      }


      // Aggiunge lo stato di validazione al form
      //form.classList.add('was-validated');

    }, false);
  });
})();
