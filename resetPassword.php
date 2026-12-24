<?php

declare(strict_types=1);

require_once __DIR__ . '/php/config.php';
require_once __DIR__ . '/php/security.php';

startSecureSession();

$token = trim((string)($_GET['token'] ?? ''));

if ($token === '') {
    renderErrorPage(400, 'Link non valido', 'Token di recupero password mancante.', './recuperaPassword.php', 'Richiedi un nuovo link', '.');
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    renderErrorPage(500, 'Errore di connessione', 'Connessione al database fallita. Riprova più tardi.', './login.php', 'Vai al login', '.');
}

$stmt = $conn->prepare(
    "SELECT email
     FROM studenti
     WHERE passwordResetToken = ?
       AND passwordResetExpiresAt IS NOT NULL
       AND passwordResetExpiresAt > NOW()
       AND email <> 'admin'
     LIMIT 1"
);
if (!$stmt) {
    mysqli_close($conn);
    renderErrorPage(500, 'Errore interno', 'Servizio di recupero password temporaneamente non disponibile.', './login.php', 'Vai al login', '.');
}

$stmt->bind_param('s', $token);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
mysqli_close($conn);

if (!$row) {
    renderErrorPage(400, 'Link scaduto o non valido', 'Il link di recupero password non è valido, è scaduto oppure è già stato utilizzato.', './recuperaPassword.php', 'Richiedi un nuovo link', '.');
}
?>

<!doctype html>
<html lang="it">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="./images/logoMajorana.webp" type="image/webp">
  <title>CVMajorana - Nuova password</title>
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

        <h1 class="text-center mt-3">Imposta nuova password</h1>
        <div id="formFeedback" class="alert d-none mt-3" role="alert"></div>

        <form id="resetPasswordForm" class="border border-2 p-3 needs-validation" novalidate>
          <?php echo csrfField(); ?>
          <input type="hidden" name="token" value="<?php echo e($token); ?>">

          <div class="py-2">
            <label class="form-label" for="nuovaPassword">Nuova password</label>
            <div class="input-group">
              <input type="password" class="form-control" id="nuovaPassword" name="nuovaPassword" aria-describedby="passwordHelpBlock" required>
              <button type="button" class="input-group-text toggle-pwd" data-target="nuovaPassword" aria-label="Mostra o nascondi password">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash" viewBox="0 0 16 16">
                  <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/>
                  <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/>
                  <path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/>
                </svg>
              </button>
            </div>
            <div id="passwordHelpBlock" class="form-text">
              La password deve essere di almeno 8 caratteri, contenere almeno un numero, una lettera maiuscola e un carattere speciale. Non deve contenere spazi.
            </div>
          </div>

          <div class="py-2">
            <label class="form-label" for="confermaPassword">Conferma nuova password</label>
            <div class="input-group">
              <input type="password" class="form-control" id="confermaPassword" name="confermaPassword" required>
              <button type="button" class="input-group-text toggle-pwd" data-target="confermaPassword" aria-label="Mostra o nascondi conferma password">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash" viewBox="0 0 16 16">
                  <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/>
                  <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/>
                  <path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/>
                </svg>
              </button>
            </div>
          </div>

          <div class="text-end mt-2">
            <button type="submit" class="btn btn-success" id="submitBtn">Salva nuova password</button>
          </div>
        </form>

        <div id="loginLinkWrap" class="text-center mt-3 d-none">
          <a class="btn btn-primary" href="./login.php">Vai al login</a>
        </div>
      </div>
      <div class="col custom-side"></div>
    </div>
  </div>

  <script src="./bootstrap/js/bootstrap.bundle.min.js?v=5.3.9"></script>
  <script src="./javascript/linkNavBar.js?v=<?php echo assetVersion('javascript/linkNavBar.js'); ?>"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.getElementById('resetPasswordForm');
      const pwdInput = document.getElementById('nuovaPassword');
      const cpwdInput = document.getElementById('confermaPassword');
      const feedbackBox = document.getElementById('formFeedback');
      const submitBtn = document.getElementById('submitBtn');
      const loginLinkWrap = document.getElementById('loginLinkWrap');

      const eyeSlashIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash" viewBox="0 0 16 16"><path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/><path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/><path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/></svg>';
      const eyeIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/></svg>';

      document.querySelectorAll('.toggle-pwd').forEach(function(btn) {
        btn.addEventListener('click', function() {
          const target = document.getElementById(btn.dataset.target);
          if (target) {
            const mostra = target.type === 'password';
            target.type = mostra ? 'text' : 'password';
            btn.innerHTML = mostra ? eyeIcon : eyeSlashIcon;
          }
        });
      });

      function mostraFeedback(messaggio, tipo) {
        feedbackBox.className = 'alert alert-' + tipo + ' mt-3';
        feedbackBox.textContent = messaggio;
      }

      form.addEventListener('submit', function(event) {
        event.preventDefault();
        feedbackBox.className = 'alert d-none mt-3';

        const pwd = pwdInput.value;
        const cpwd = cpwdInput.value;

        const passwordValida = pwd.length >= 8 &&
          !/\s/.test(pwd) &&
          /[A-Z]/.test(pwd) &&
          /[0-9]/.test(pwd) &&
          /[^a-zA-Z0-9]/.test(pwd);

        if (!passwordValida) {
          pwdInput.classList.add('is-invalid');
          mostraFeedback('La password deve avere almeno 8 caratteri, una maiuscola, un numero, un carattere speciale e nessuno spazio.', 'danger');
          return;
        }
        if (pwd !== cpwd) {
          pwdInput.classList.add('is-invalid');
          cpwdInput.classList.add('is-invalid');
          mostraFeedback('Le password non corrispondono.', 'danger');
          return;
        }

        pwdInput.classList.remove('is-invalid');
        cpwdInput.classList.remove('is-invalid');
        submitBtn.disabled = true;

        const formData = new URLSearchParams(new FormData(form));
        fetch('./php/eseguiResetPassword.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
          body: formData.toString()
        })
          .then(function(res) {
            return res.json();
          })
          .then(function(data) {
            if (data.success) {
              mostraFeedback(data.message || 'Password aggiornata con successo.', 'success');
              form.classList.add('d-none');
              loginLinkWrap.classList.remove('d-none');
            } else {
              mostraFeedback(data.message || 'Impossibile aggiornare la password.', 'danger');
              submitBtn.disabled = false;
            }
          })
          .catch(function() {
            mostraFeedback("Errore durante l'invio della richiesta. Riprova più tardi.", 'danger');
            submitBtn.disabled = false;
          });
      });
    });
  </script>
</body>

</html>
