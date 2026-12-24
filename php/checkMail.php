<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

$emailToken = trim((string)($_GET['token'] ?? ''));

if ($emailToken === '') {
    renderErrorPage(400, 'Link non valido', 'Token di verifica mancante.', '../login.php', 'Vai al login');
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    renderErrorPage(500, 'Errore di connessione', 'Connessione al database fallita. Riprova più tardi.', '../index.html', 'Torna alla home');
}

// Verifica che il token appartenga a un profilo già compilato (non a una registrazione ancora in sospeso)
$stmt = $conn->prepare(
    "UPDATE studenti
     SET emailToken = '', emailTokenExpiresAt = NULL
     WHERE emailToken = ?
       AND nome IS NOT NULL
       AND password IS NOT NULL
       AND emailTokenExpiresAt IS NOT NULL
       AND emailTokenExpiresAt > NOW()"
);
if (!$stmt) {
    mysqli_close($conn);
    renderErrorPage(500, 'Errore interno', 'Si è verificato un errore interno del server. Riprova più tardi.', '../index.html', 'Torna alla home');
}

$stmt->bind_param('s', $emailToken);
$ok = $stmt->execute();
$affected = $stmt->affected_rows;
$stmt->close();
mysqli_close($conn);

if (!$ok || $affected !== 1) {
    renderErrorPage(400, 'Verifica non riuscita', 'Token di verifica non valido, scaduto o già utilizzato.', '../login.php', 'Vai al login');
}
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
        <img src="../images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30" class="d-inline-block align-text-top" style="cursor: pointer;">
        <span class="fw-bold d-none d-sm-inline">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span id="home" style="cursor: pointer;">CVMajorana</span>
      </div>
      <a class="btn btn-primary" href="../index.html">Home</a>
    </div>
  </nav>
  <div class="container">

    <div class="row ">
      <div class="col custom-side"></div>
      <div class="col custom-col">

        <h1 class="text-center" style="font-size: 50px; margin-top: 160px">Registrazione effettuata</h1>
        <div class="d-flex justify-content-center">
          <img src="../images/check.webp" alt="Check" id="check" style="width:9rem" class="mt-4">
        </div>
        <div class="d-flex justify-content-center mt-4">
          <a class="btn btn-primary" href="../login.php">Vai al login</a>
        </div>

      </div>
      <div class="col custom-side"></div>

    </div>

  </div>
  <script src="../bootstrap/js/bootstrap.bundle.min.js?v=5.3.9"></script>
  <script src="../javascript/linkNavBar.js?v=<?php echo assetVersion('javascript/linkNavBar.js'); ?>"></script>

</body>

</html>
