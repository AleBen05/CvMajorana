<?php
    require_once __DIR__ . '/php/security.php';
    startSecureSession();
    if (isset($_SESSION['user'])) {
        header('Location: ' . ($_SESSION['user'] === 'admin' ? './php/admin.php' : './php/privato.php'));
        exit;
    }

    $alreadyRegistered = (($_GET['msg'] ?? '') === 'already_registered');
    $prefillEmail = trim((string)($_GET['email'] ?? ''));
?>

<!doctype html>
<html lang="it">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="./images/logoMajorana.webp" type="image/webp">
  <title>CVMajorana</title>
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

        <h1 class="text-center mt-3">CVMajorana - Login</h1>
        <?php if ($alreadyRegistered): ?>
          <div class="alert alert-info mt-3" role="alert">
            Questa email risulta già registrata. Puoi accedere direttamente qui sotto oppure usare <strong>Password dimenticata?</strong>.
          </div>
        <?php endif; ?>
        <form id="loginForm" class="border border-2 p-3 needs-validation" novalidate>
          <?php echo csrfField(); ?>
          <div class="py-2">
            <label class="form-label" for="emailScolastica">Email</label>
            <input type="text" class="form-control" id="emailScolastica" name="emailScolastica" placeholder="@majorana.org" value="<?php echo e($prefillEmail); ?>" required>
            <div id="emailFeedback" class="invalid-feedback">
              Inserisci la tua email.
            </div>
          </div>
          <div class="py-2">
            <label class="form-label" for="password">Password</label>
            <div class="input-group has-validation">
              <input type="password" class="form-control" id="password" name="password" required>
              <button type="button" class="input-group-text" id="togglePasswordBtn" aria-label="Mostra o nascondi password">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash" viewBox="0 0 16 16">
                  <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/>
                  <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/>
                  <path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/>
                </svg>
              </button>
              <div id="passwordFeedback" class="invalid-feedback">
                Credenziali non corrette, login non effettuato.
              </div>
            </div>
          </div>
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2">
            <a class="small text-decoration-none" href="./recuperaPassword.php">Password dimenticata?</a>
            <div>
              <button id="loginButton" class="btn btn-primary" type="submit">Accedi</button>
              <a class="btn btn-primary" href="./registration.html">Registrati</a>
            </div>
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
      const loginForm = document.getElementById('loginForm');
      const emailInput = document.getElementById('emailScolastica');
      const passwordInput = document.getElementById('password');
      const emailFeedback = document.getElementById('emailFeedback');
      const passwordFeedback = document.getElementById('passwordFeedback');
      const togglePasswordBtn = document.getElementById('togglePasswordBtn');
      const loginButton = document.getElementById('loginButton');

      const eyeSlashIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash" viewBox="0 0 16 16"><path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/><path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/><path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/></svg>';
      const eyeIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/></svg>';

      togglePasswordBtn.addEventListener('click', function() {
        const mostra = passwordInput.type === 'password';
        passwordInput.type = mostra ? 'text' : 'password';
        togglePasswordBtn.innerHTML = mostra ? eyeIcon : eyeSlashIcon;
      });

      loginForm.addEventListener('submit', function(event) {
        event.preventDefault();

        const emailVal = emailInput.value.trim();
        const passwordVal = passwordInput.value;
        let valid = true;

        if (emailVal === '') {
          emailInput.classList.add('is-invalid');
          emailInput.classList.remove('is-valid');
          emailFeedback.textContent = 'Inserisci la tua email.';
          emailFeedback.style.display = 'block';
          valid = false;
        } else {
          emailInput.classList.remove('is-invalid');
          emailFeedback.style.display = 'none';
        }

        if (passwordVal === '') {
          passwordInput.classList.add('is-invalid');
          passwordFeedback.textContent = 'Inserisci la password.';
          passwordFeedback.style.display = 'block';
          valid = false;
        } else {
          passwordInput.classList.remove('is-invalid');
          passwordFeedback.style.display = 'none';
        }

        if (!valid) {
          return;
        }

        loginButton.disabled = true;
        const formData = new URLSearchParams(new FormData(loginForm));
        fetch('./php/login.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
          body: formData.toString()
        })
          .then(function(res) {
            return res.json();
          })
          .then(function(response) {
            if (response.success) {
              emailInput.classList.add('is-valid');
              emailInput.classList.remove('is-invalid');
              passwordInput.classList.remove('is-invalid');
              window.location.href = response.redirectUrl;
            } else {
              emailInput.classList.add('is-invalid');
              emailInput.classList.remove('is-valid');
              passwordInput.classList.add('is-invalid');
              passwordFeedback.textContent = response.message || 'Credenziali non corrette.';
              passwordFeedback.style.display = 'block';
              emailFeedback.style.display = 'none';
              loginButton.disabled = false;
            }
          })
          .catch(function() {
            passwordInput.classList.add('is-invalid');
            passwordFeedback.textContent = "Errore durante l'invio della richiesta. Riprova più tardi.";
            passwordFeedback.style.display = 'block';
            loginButton.disabled = false;
          });
      });
    });
  </script>
</body>

</html>
