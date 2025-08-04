<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"] != "admin") {
    header("location: ../login.php");
    exit;
}

include "./config.php";

$conn = mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    die("Connessione al database fallita: " . mysqli_connect_error());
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
        <img src="../images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30" class="d-inline-block align-text-top" style="cursor: pointer;">
        <span class="font-weight-bold d-none d-sm-inline" id="5@Solution" style="font-weight: bold;">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span class="" id="home" style="cursor: pointer;">CVMajorana</span>
      </div>
      <a class="btn btn-primary" href="./logout.php">Logout</a>
      <a class="btn btn-primary" href="../index.html">Home</a>
    </div>
  </nav>
  <div class="container">
    <style>
      .custom-col {
        flex: 0 0 auto;
        width: 1400px;
        max-width: 100%;
      }
      .custom-side {
        flex-grow: 1;
      }
    </style>
    <div class="row">
      <div class="col custom-side"></div>
      <div class="col custom-col">
        <div class="py-3"></div>
        <div class="accordion">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCertificazioni" aria-expanded="false" aria-controls="collapseCertificazioni">
                <span>Certificazioni</span>
              </button>
            </h2>
            <div id="collapseCertificazioni" class="accordion-collapse collapse">
              <div class="accordion-body">
                <ul class="list-group">
                  <?php
                  $sql = "SELECT nomeCertificazione FROM certificazioniTecniche";
                  $result = mysqli_query($conn, $sql);

                  if ($result && mysqli_num_rows($result) > 0) {
                      while ($row = mysqli_fetch_assoc($result)) {
                          echo '<li class="list-group-item">';
                          echo htmlspecialchars($row['nomeCertificazione']);
                          echo '<div>';
                          echo '<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modificaModal" onclick="apriModificaModal(\''. htmlspecialchars($row["nomeCertificazione"]) .'\')">';
                          echo '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">';
                          echo '<path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"></path>';
                          echo '<path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"></path>';
                          echo '</svg>';
                          echo '</button>';
                          echo '<button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#eliminaModal'. htmlspecialchars($row["nomeCertificazione"]) .'">';
                          echo '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">';
                          echo '<path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"></path>';
                          echo '<path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"></path>';
                          echo '</svg>';
                          echo '</button>';
                          echo '</div>';
                          echo '</li>';
                      }
                  } else {
                      echo '<li class="list-group-item">Nessun risultato trovato.</li>';
                  }

                  
                  ?>
                </ul>
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUniversita" aria-expanded="false" aria-controls="collapseUniversita">
                <span>Università</span>
              </button>
            </h2>
            <div id="collapseUniversita" class="accordion-collapse collapse">
              <div class="accordion-body">
                <ul class="list-group">
                  <?php
                  //$sql = "SELECT nomeUniversita FROM universita";
                  $result = mysqli_query($conn, $sql);

                  if ($result && mysqli_num_rows($result) > 0) {
                      while ($row = mysqli_fetch_assoc($result)) {
                          echo '<li class="list-group-item">';
                          echo htmlspecialchars($row['nomeUniversita']);
                          echo '<div>';
                          echo '<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modificaModal" onclick="apriModificaModal(\''. htmlspecialchars($row["nomeUniversita"]) .'\')">';
                          echo '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">';
                          echo '<path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"></path>';
                          echo '<path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"></path>';
                          echo '</svg>';
                          echo '</button>';
                          echo '<button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#eliminaModal'. htmlspecialchars($row["nomeUniversita"]) .'">';
                          echo '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">';
                          echo '<path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"></path>';
                          echo '<path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"></path>';
                          echo '</svg>';
                          echo '</button>';
                          echo '</div>';
                          echo '</li>';
                      }
                  } else {
                      echo '<li class="list-group-item">Nessun risultato trovato.</li>';
                  }

                  
                  ?>
                </ul>
              </div>
            </div>
          </div>




        </div>
      </div>
      <div class="col custom-side"></div>
    </div>
  </div>

  <div class="modal fade" id="modificaModa" tabindex="-1" aria-labelledby="modificaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modificaModalLabel">Modifica Nome Certificazione</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="text" class="form-control" id="nomeCertificazioneInput" placeholder="Nuovo Nome Certificazione">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Chiudi</button>
          <button type="button" class="btn btn-primary">Salva modifiche</button>
        </div>
      </div>
    </div>
  </div>

  <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../javascript/linkNavBar.js"></script>
  <script>
    function apriModificaModal(nomeCertificazione) {
      var input = document.getElementById('nomeCertificazioneInput');
      input.value = nomeCertificazione;
      var modal = new bootstrap.Modal(document.getElementById('modificaModal'));
      modal.show();
    }
    
  </script>
</body>
</html>
