<?php
  require_once __DIR__ . '/config.php';
  require_once __DIR__ . '/security.php';

  startSecureSession();
  if (!isset($_SESSION['user'])) {
      header('Location: ../login.php');
      exit;
  }

  $isAdmin = ($_SESSION['user'] === 'admin');

  $conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
  if (!$conn) {
      renderErrorPage(500, 'Errore di connessione', 'Connessione al database fallita. Riprova più tardi.', '../index.html', 'Torna alla home');
  }

  $stmt = $conn->prepare('SELECT nome FROM studenti WHERE email = ? LIMIT 1');
  if (!$stmt) {
      mysqli_close($conn);
      renderErrorPage(500, 'Errore interno', 'Si è verificato un errore interno del server. Riprova più tardi.', '../index.html', 'Torna alla home');
  }
  $stmt->bind_param('s', $_SESSION['user']);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result && $result->num_rows > 0) {
      $row = $result->fetch_assoc();
      $nome = $isAdmin ? 'Admin' : (string)($row['nome'] ?? '');
      $stmt->close();
  } else {
      $stmt->close();
      mysqli_close($conn);
      clearUserSession();
      header('Location: ../login.php');
      exit;
  }
  mysqli_close($conn);
?>


<!doctype html>
<html lang="it">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="../images/logoMajorana.webp" type="image/webp">
  <title>CVMajorana</title>
  <link href="../bootstrap/css/bootstrap.min.css?v=5.3.9" rel="stylesheet">
  <style>
    body {
      min-width: 365px;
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
        <img src="../images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30"
          class="d-inline-block align-text-top" style="cursor: pointer;">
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
              <?php echo e($nome); ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <?php if ($isAdmin): ?>
              <li><a class="dropdown-item" href="./admin.php">Tabelle admin</a></li>
              <li><a class="dropdown-item" href="./adminStudenti.php">Gestione studenti</a></li>
              <li><hr class="dropdown-divider"></li>
            <?php else: ?>
              <li><a class="dropdown-item" href="./privato.php">Gestione dati</a></li>
            <?php endif; ?>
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

        <h1 class="text-center mt-3">CVMajorana - Cambio password</h1>
        <div id="formFeedback" class="alert d-none mt-3" role="alert"></div>
        <form id="cambiaPasswordForm" class="border border-2 p-3 needs-validation" novalidate>
            <?php echo csrfField(); ?>
            <div class="py-2">
                <label class="form-label">Email</label>
                <input type="text" class="form-control" id="email" name="email" placeholder="Email" value="<?php echo e($_SESSION['user']); ?>" readonly>
            
            </div>
            <!-- <div class="py-2">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="password" name="password" value="********" readonly>
                    <button class="input-group-text" id="modificaPassword">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                            <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                            <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                        </svg>
                    </button>
                </div>
            </div> -->
            <div id="hideSelection" style="display: block;">
                <div class="py-2">
                    <label class="form-label">Vecchia password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="oldPassword" name="oldPassword" required>
                        <button type="button" class="input-group-text" onclick="togglePasswordVisibility(event, 'oldPassword')">
                          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash" viewBox="0 0 16 16">
                            <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/>
                            <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/>
                            <path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/>
                          </svg>
                        </button>
                    </div>
                    
                    <div class="invalid-feedback" id="oldPasswordFeedback">Le password non corrispondono.</div>
                </div>
                <div class="py-2">
                  <label class="form-label">Nuova password</label>
                  <div class="input-group">
                      <input type="password" class="form-control" id="newPassword" name="newPassword" required>
                      <button type="button" class="input-group-text" onclick="togglePasswordVisibility(event, 'newPassword')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash" viewBox="0 0 16 16">
                          <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/>
                          <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/>
                          <path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/>
                        </svg>
                      </button>
                  </div>
                <div class="invalid-feedback" id="newPasswordFeedback">Le password non corrispondono.</div>
              </div>
              <div class="py-2">
                <label class="form-label">Conferma password</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="confermaPassword" name="confermaPassword" required>
                      <button type="button" class="input-group-text" onclick="togglePasswordVisibility(event, 'confermaPassword')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash" viewBox="0 0 16 16">
                          <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/>
                          <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/>
                          <path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/>
                        </svg>
                      </button>
                  </div>
                
                <div class="invalid-feedback" id="confermaPasswordFeedback">Le password non corrispondono.</div>
              </div>

                <div class="text-end">
                    <button id="salva" class="btn btn-success mt-2" type="submit">Salva</button>
                </div>
            </div>
            
        </form>
      </div>
      <div class="col custom-side"></div>
    </div>

  </div>
  <script src="../bootstrap/js/bootstrap.bundle.min.js?v=5.3.9"></script>
  <script src="../javascript/linkNavBar.js?v=<?php echo assetVersion('javascript/linkNavBar.js'); ?>"></script>
  <script>
    /*const modificaPasswordBtn = document.getElementById("modificaPassword");
    const hideSection = document.getElementById("hideSelection");
    const salva = document.getElementById("salva");

    modificaPasswordBtn.addEventListener("click", function(event) {
        event.preventDefault();
        if (hideSection.style.display === "none") {
        hideSection.style.display = "block";
        } else {
        hideSection.style.display = "none";
        }
    });*/

    const eyeSlashIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash" viewBox="0 0 16 16"><path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/><path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/><path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/></svg>';
    const eyeIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/></svg>';

    function togglePasswordVisibility(event, id) {
      event.preventDefault();
      const input = document.getElementById(id);
      const mostra = input.type === 'password';
      input.type = mostra ? 'text' : 'password';
      const btn = event.currentTarget;
      if (btn) {
        btn.innerHTML = mostra ? eyeIcon : eyeSlashIcon;
      }
    }

    document.getElementById('cambiaPasswordForm').addEventListener('submit', function(event) {
      event.preventDefault();

      const oldPasswordField = document.getElementById('oldPassword');
      const newPasswordField = document.getElementById('newPassword');
      const confermaPasswordField = document.getElementById('confermaPassword');
      const oldPassword = oldPasswordField.value;
      const newPassword = newPasswordField.value;
      const confermaPassword = confermaPasswordField.value;

      const oldPasswordFeedback = document.getElementById('oldPasswordFeedback');
      const newPasswordFeedback = document.getElementById('newPasswordFeedback');
      const confermaPasswordFeedback = document.getElementById('confermaPasswordFeedback');
      const formFeedback = document.getElementById('formFeedback');

      formFeedback.className = 'alert d-none mt-3';
      formFeedback.textContent = '';

      let valid = true;

      if (oldPassword === '') {
        oldPasswordField.classList.add('is-invalid');
        oldPasswordFeedback.textContent = 'La vecchia password non può essere vuota.';
        oldPasswordFeedback.style.display = 'block';
        valid = false;
      } else {
        oldPasswordField.classList.remove('is-invalid');
        oldPasswordFeedback.style.display = 'none';
      }

      const passwordValida = newPassword.length >= 8 &&
        !/\s/.test(newPassword) &&
        /[A-Z]/.test(newPassword) &&
        /[0-9]/.test(newPassword) &&
        /[^a-zA-Z0-9]/.test(newPassword);

      if (newPassword === '') {
        newPasswordField.classList.add('is-invalid');
        newPasswordFeedback.textContent = 'La nuova password non può essere vuota.';
        newPasswordFeedback.style.display = 'block';
        valid = false;
      } else if (!passwordValida) {
        newPasswordField.classList.add('is-invalid');
        newPasswordFeedback.textContent = 'La nuova password deve avere almeno 8 caratteri, una maiuscola, un numero, un carattere speciale e nessuno spazio.';
        newPasswordFeedback.style.display = 'block';
        valid = false;
      } else {
        newPasswordField.classList.remove('is-invalid');
        newPasswordFeedback.style.display = 'none';
      }

      if (confermaPassword === '') {
        confermaPasswordField.classList.add('is-invalid');
        confermaPasswordFeedback.textContent = 'La conferma della password non può essere vuota.';
        confermaPasswordFeedback.style.display = 'block';
        valid = false;
      } else if (newPassword !== '' && passwordValida && newPassword !== confermaPassword) {
        newPasswordField.classList.add('is-invalid');
        confermaPasswordField.classList.add('is-invalid');
        newPasswordFeedback.textContent = 'Le password non corrispondono.';
        confermaPasswordFeedback.textContent = 'Le password non corrispondono.';
        newPasswordFeedback.style.display = 'block';
        confermaPasswordFeedback.style.display = 'block';
        valid = false;
      } else {
        confermaPasswordField.classList.remove('is-invalid');
        confermaPasswordFeedback.style.display = 'none';
      }

      if (!valid) {
        return;
      }

      const salvaBtn = document.getElementById('salva');
      if (salvaBtn) {
        salvaBtn.disabled = true;
      }

      const csrfInput = document.querySelector('input[name="csrf_token"]');
      const body = new URLSearchParams({
        csrf_token: csrfInput ? csrfInput.value : '',
        oldPassword: oldPassword,
        newPassword: newPassword,
        confermaPassword: confermaPassword
      });

      fetch('./salvaNuovaPassword.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
        body: body.toString()
      })
        .then(function(res) {
          return res.json();
        })
        .then(function(response) {
          if (!response.success) {
            const msg = response.message || 'Errore durante il cambio della password.';
            if (msg.includes('vecchia password')) {
              oldPasswordField.classList.add('is-invalid');
              oldPasswordFeedback.textContent = msg;
              oldPasswordFeedback.style.display = 'block';
            } else if (msg.includes('nuova password') || msg.includes('coincidono')) {
              newPasswordField.classList.add('is-invalid');
              confermaPasswordField.classList.add('is-invalid');
              newPasswordFeedback.textContent = msg;
              confermaPasswordFeedback.textContent = msg;
              newPasswordFeedback.style.display = 'block';
              confermaPasswordFeedback.style.display = 'block';
            } else {
              formFeedback.className = 'alert alert-danger mt-3';
              formFeedback.textContent = msg;
            }
          } else {
            oldPasswordField.value = '';
            newPasswordField.value = '';
            confermaPasswordField.value = '';
            formFeedback.className = 'alert alert-success mt-3';
            formFeedback.textContent = response.message || 'Password cambiata con successo!';
          }
        })
        .catch(function() {
          formFeedback.className = 'alert alert-danger mt-3';
          formFeedback.textContent = 'Errore durante il cambio della password. Riprova.';
        })
        .finally(function() {
          if (salvaBtn) {
            salvaBtn.disabled = false;
          }
        });
    });



  </script>

</body>

</html>
