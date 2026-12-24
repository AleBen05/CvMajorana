<?php

declare(strict_types=1);

require_once __DIR__ . '/php/security.php';

startSecureSession();
if (isset($_SESSION['user'])) {
    header('Location: ' . ($_SESSION['user'] === 'admin' ? './php/admin.php' : './php/privato.php'));
    exit;
}
?>

<!doctype html>
<html lang="it">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="./images/logoMajorana.webp" type="image/webp">
  <title>CVMajorana - Recupera password</title>
  <link href="./bootstrap/css/bootstrap.min.css?v=5.3.9" rel="stylesheet">
  <style>
    body {
      min-width: 310px;
    }

    .custom-col {
      flex: 0 0 auto;
      width: 612px;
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
        <img src="./images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30" class="d-inline-block align-text-top" style="cursor: pointer;">
        <span class="fw-bold d-none d-sm-inline">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span id="home" style="cursor: pointer;">CVMajorana</span>
      </div>
      <a class="btn btn-primary" href="./index.html">Home</a>
    </div>
  </nav>
  <div class="container">
    <div class="row">
      <div class="col custom-side"></div>
      <div class="col custom-col">
        <div class="d-flex justify-content-center">
          <img src="./images/logoMajorana.webp" alt="majorana" style="width:6rem" class="mt-4">
        </div>

        <h1 class="text-center mt-3">Recupera password</h1>
        <p class="text-center text-muted small">
          Inserisci la tua email scolastica o personale. Se associata a un account studente attivo, riceverai un link valido per 1 ora.
        </p>

        <div id="resetFeedback" class="alert d-none" role="alert"></div>

        <form id="recuperaPasswordForm" class="border border-2 p-3 needs-validation" novalidate>
          <?php echo csrfField(); ?>
          <div class="py-2">
            <label class="form-label" for="email">Email scolastica o personale</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="nome@majorana.org" required>
            <div class="invalid-feedback" id="emailFeedback">
              Inserisci un indirizzo email valido.
            </div>
          </div>
          <div class="d-flex justify-content-between align-items-center mt-2">
            <a class="btn btn-outline-secondary" href="./login.php">Torna al login</a>
            <button type="submit" class="btn btn-primary" id="submitBtn">Invia link di recupero</button>
          </div>
        </form>
      </div>
      <div class="col custom-side"></div>
    </div>
  </div>
  <script src="./bootstrap/js/bootstrap.bundle.min.js?v=5.3.9"></script>
  <script src="./javascript/linkNavBar.js?v=<?php echo assetVersion('javascript/linkNavBar.js'); ?>"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.getElementById('recuperaPasswordForm');
      const emailInput = document.getElementById('email');
      const emailFeedback = document.getElementById('emailFeedback');
      const feedbackBox = document.getElementById('resetFeedback');
      const submitBtn = document.getElementById('submitBtn');

      function mostraFeedback(messaggio, tipo) {
        feedbackBox.className = 'alert alert-' + tipo;
        feedbackBox.textContent = messaggio;
      }

      form.addEventListener('submit', function(event) {
        event.preventDefault();
        feedbackBox.className = 'alert d-none';

        const emailVal = emailInput.value.trim();
        if (emailVal === '' || !emailInput.checkValidity()) {
          emailInput.classList.add('is-invalid');
          emailFeedback.style.display = 'block';
          return;
        }
        emailInput.classList.remove('is-invalid');
        emailFeedback.style.display = 'none';

        submitBtn.disabled = true;
        const formData = new URLSearchParams(new FormData(form));

        fetch('./php/richiediResetPassword.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
          body: formData.toString()
        })
          .then(function(res) {
            return res.json();
          })
          .then(function(data) {
            if (data.success) {
              mostraFeedback(data.message, 'success');
              emailInput.value = '';
            } else {
              mostraFeedback(data.message || 'Impossibile completare la richiesta.', 'danger');
            }
          })
          .catch(function() {
            mostraFeedback("Errore durante l'invio della richiesta. Riprova più tardi.", 'danger');
          })
          .finally(function() {
            submitBtn.disabled = false;
          });
      });
    });
  </script>
</body>

</html>
