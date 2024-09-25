(function () {
  'use strict';

  var forms = document.querySelectorAll('.needs-validation');

  Array.from(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }

      // Controllo sulle date
      var sections = form.querySelectorAll('.esperienzaLavorativa');
      for (var i = 0; i < sections.length; i++) {
        var dataInizio = sections[i].querySelector('.dataInizio').value;
        var dataFine = sections[i].querySelector('.dataFine').value;

        if (dataInizio > dataFine) {
          alert('La data di inizio non può essere successiva alla data di fine.');
          event.preventDefault();
          event.stopPropagation();
          return;
        }
      }

      // Controllo che l'email scolastica non sia uguale all'email di contatto
      if (emailScolastica.value === emailPersonale.value) {
        alert('L\'email scolastica non può essere uguale all\'email di contatto.');
        emailScolastica.classList.add('is-invalid');
        emailPersonale.classList.add('is-invalid');
        event.preventDefault();
        event.stopPropagation();
      } else {
        emailScolastica.classList.remove('is-invalid');
        emailPersonale.classList.remove('is-invalid');
      }

      // Controllo che lo studente abbia almeno 16 anni
      var today = new Date();
      var birthDate = new Date(dataNascita.value);
      var age = today.getFullYear() - birthDate.getFullYear();
      var monthDiff = today.getMonth() - birthDate.getMonth();
      if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
      }
      if (age < 16) {
        alert('Lo studente deve avere almeno 16 anni.');
        dataNascita.classList.add('is-invalid');
        event.preventDefault();
        event.stopPropagation();
      } else {
        dataNascita.classList.remove('is-invalid');
      }

      form.classList.add('was-validated');

    }, false);
  });
})();
