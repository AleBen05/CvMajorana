(function () {
  'use strict';

  var forms = document.querySelectorAll('.needs-validation');
  var pwd = document.querySelector('#password');  // Password
  var cpwd = document.querySelector('#confermaPassword'); // Conferma password
  var emailScolastica = document.querySelector('#emailScolastica'); // Email scolastica
  var emailPersonale = document.querySelector('#emailPersonale'); // Email di contatto
  var dataNascita = document.querySelector('#dataNascita'); // Data di nascita

  Array.from(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }

      // Controllo sulle date di inizio e fine del PCTO
      var sections = form.querySelectorAll('.esperienzaLavorativa');
      for (var i = 0; i < sections.length; i++) {
        var dataInizio = sections[i].querySelector('.dataInizio').value;
        var dataFine = sections[i].querySelector('.dataFine').value;

        if (dataInizio && dataFine && dataInizio > dataFine) {
          alert('La data di inizio non può essere successiva alla data di fine.');
          event.preventDefault();
          event.stopPropagation();
          return;
        }
      }

      // Controllo complessità e corrispondenza password
      var passwordValida = pwd.value.length >= 8 &&
        !/\s/.test(pwd.value) &&
        /[A-Z]/.test(pwd.value) &&
        /[0-9]/.test(pwd.value) &&
        /[^a-zA-Z0-9]/.test(pwd.value);

      if (!passwordValida) {
        alert('La password deve avere almeno 8 caratteri, una maiuscola, un numero, un carattere speciale e nessuno spazio.');
        pwd.classList.add('is-invalid');
        event.preventDefault();
        event.stopPropagation();
      } else if (pwd.value !== cpwd.value) {
        alert('I valori dei campi password non corrispondono.');
        pwd.classList.add('is-invalid');
        cpwd.classList.add('is-invalid');
        event.preventDefault();
        event.stopPropagation();
      } else {
        pwd.classList.remove('is-invalid');
        cpwd.classList.remove('is-invalid');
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
