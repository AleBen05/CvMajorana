-<?php
  session_start();
  if(!isset($_SESSION["user"]))
  {
      header("location: ../login.php");
      exit;
  }
  else if($_SESSION["user"]=="admin")
  {
    header("location: ./admin.php");
    exit;
  }

  include "./config.php";

  $conn = mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
  if (!$conn) {
      die("Connessione al database fallita: " . mysqli_connect_error());
  }

  $sql = "SELECT nome FROM studenti WHERE email='{$_SESSION["user"]}'";
  $result = mysqli_query($conn, $sql);

  if ($result && mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);
      // Recupera i dati dal risultato della query
      $nome = $row['nome'];
  } else {
      mysqli_close($conn);
      header("location: ../login.php");
      exit;
  }
?>


<!doctype html>
<html lang="it">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="../images/logoMajorana.webp" type="image/x-icon">
  <title>CVMajorana</title>
  <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      min-width: 365px;
    }
  </style>
</head>

<body>
  <nav class="navbar bg-body-tertiary">
    <div class="container">
      <div class="navbar-brand">
        <img src="../images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30"
          class="d-inline-block align-text-top" style="cursor: pointer;">
        <span class="font-weight-bold d-none d-sm-inline" id="5@Solution" style="font-weight: bold; cursor: pointer;">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span class="" id="home" style="cursor: pointer;">CVMajorana</span>
      </div>
      <div>
        <div class="btn-group" role="group">
          <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
              <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"></path>
              <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"></path>
            </svg>
              <?php echo $nome; ?>
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="./privato.php">Gestione dati</a></li>
            <li><a class="dropdown-item" href="./logout.php">Logout</a></li>
          </ul>
        </div>
        <a class="btn btn-primary" href="../index.html">Home</a>
      </div>
    </div>
  </nav>
  <div class="container">

  <style>
      .custom-col {
        flex: 0 0 auto;
        width: 612px;
        max-width: 100%;
      }

      .custom-side {
        flex-grow: 1;
      }
    </style>

    <div class="row">
      <div class="col custom-side"></div>
      <div class="col custom-col">

        <h1 class="text-center mt-3">CVMajorana - Cambio password</h1>
        <form class="border border-2 p-3 needs-validation" novalidate>
            <div class="py-2">
                <label class="form-label">Email</label>
                <input type="text" class="form-control" id="email" name="email" placeholder="Email" value="<?php echo $_SESSION["user"]; ?>" readonly>
            
            </div>
            <div class="py-2">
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
            </div>
            <div id="hideSelection" style="display: none;">
                <div class="py-2">
                    <label class="form-label">Vecchia password</label>
                    <input type="password" class="form-control" id="oldPassword" name="oldPassword" required>
                </div>
                <div class="py-2">
                <label class="form-label">Nuova password</label>
                <input type="password" class="form-control" id="newPassword" name="newPassword" required>
                <div class="invalid-feedback">Le password non corrispondono.</div>
              </div>
              <div class="py-2">
                <label class="form-label">Conferma password</label>
                <input type="password" class="form-control" id="confermaPassword" name="confermaPassword" required>
                <div class="invalid-feedback">Le password non corrispondono.</div>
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
  <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../javascript/linkNavBar.js"></script>
  <script>
    const modificaPasswordBtn = document.getElementById("modificaPassword");
    const hideSection = document.getElementById("hideSelection");
    const salva = document.getElementById("salva");

    modificaPasswordBtn.addEventListener("click", function(event) {
        event.preventDefault();
        if (hideSection.style.display === "none") {
        hideSection.style.display = "block";
        } else {
        hideSection.style.display = "none";
        }
    });

    salva.addEventListener("click", function(event) {
      event.preventDefault();

      const oldPasswordField = document.getElementById('oldPassword');
      const newPasswordField = document.getElementById('newPassword');
      const confermaPasswordField = document.getElementById('confermaPassword');
      const newPassword = newPasswordField.value;
      const confermaPassword = confermaPasswordField.value;
      
      let valid = true;

      // Controllo se i campi sono vuoti
      if (newPassword === "" || confermaPassword === "") {
        newPasswordField.classList.add('is-invalid');
        newPasswordField.nextElementSibling.textContent = "La nuova password non può essere vuota.";
        newPasswordField.nextElementSibling.style.display = "block";
        valid = false;
        confermaPasswordField.classList.add('is-invalid');
        confermaPasswordField.nextElementSibling.textContent = "La conferma della password non può essere vuota.";
        confermaPasswordField.nextElementSibling.style.display = "block";
      } else {
        newPasswordField.classList.remove('is-invalid');
        newPasswordField.nextElementSibling.style.display = "none";
        confermaPasswordField.classList.remove('is-invalid');
        confermaPasswordField.nextElementSibling.style.display = "none";
      }

      // Controllo se le password corrispondono
      if (newPassword !== confermaPassword) {
        newPasswordField.classList.add('is-invalid');
        confermaPasswordField.classList.add('is-invalid');
        newPasswordField.nextElementSibling.textContent = "Le password non corrispondono.";
        confermaPasswordField.nextElementSibling.textContent = "Le password non corrispondono.";
        newPasswordField.nextElementSibling.style.display = "block";
        confermaPasswordField.nextElementSibling.style.display = "block";
        valid = false;
      }

      if (valid) {
          // Invia la richiesta AJAX
          const xhr = new XMLHttpRequest();
          xhr.open("POST", "./salvaNuovaPassword.php", true);
          xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
          xhr.onreadystatechange = function() {
              if (xhr.readyState === XMLHttpRequest.DONE) {
                  // Gestisci la risposta del server
                  if (xhr.status === 200) {
                      const response = JSON.parse(xhr.responseText);
                      alert(response.message); // Mostra il messaggio di successo o errore
                      if (response.success) {
                          // Se la password è cambiata con successo, puoi anche pulire i campi
                          oldPasswordField.value = '';
                          newPasswordField.value = '';
                          confermaPasswordField.value = '';
                      }
                  } else {
                      alert('Errore durante il cambio della password. Riprova.');
                  }
              }
          };
          xhr.send(`oldPassword=${encodeURIComponent(oldPasswordField.value)}&newPassword=${encodeURIComponent(newPassword)}&confermaPassword=${encodeURIComponent(confermaPassword)}`);

      }
    });


  </script>

</body>

</html>
