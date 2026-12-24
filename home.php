<?php

declare(strict_types=1);

require_once __DIR__ . '/php/config.php';
require_once __DIR__ . '/php/security.php';

$indirizzi = [];
$dbError = false;

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if ($conn) {
    $res = mysqli_query($conn, 'SELECT nomeIndirizzo FROM indirizzi ORDER BY nomeIndirizzo ASC');
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $indirizzi[] = (string)$row['nomeIndirizzo'];
        }
        mysqli_free_result($res);
    } else {
        $dbError = true;
    }
    mysqli_close($conn);
} else {
    $dbError = true;
}

// Mappa immagini dedicate per gli indirizzi principali (fallback su immagine generica per nuovi indirizzi)
$imagesByIndirizzo = [
    'Liceo Scienze Applicate' => './images/indirizzoLiceo.webp',
    'Elettronica Elettrotecnica' => './images/IndirizzoElettronica.webp',
    'Informatica' => './images/indirizzoInformatica.webp',
    'Logistica' => './images/indirizzoLogistica.webp',
    'Turismo' => './images/indirizzoTuristico.webp',
    'Professionale Elettrico' => './images/indirizzoProfessionale.webp',
];
?>
<!doctype html>
<html lang="it">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Consulta i curriculum degli studenti diplomati dell'IIS Ettore Majorana di Seriate per indirizzo scolastico.">
  <link rel="icon" href="./images/logoMajorana.webp" type="image/webp">
  <title>CVMajorana - Indirizzi</title>
  <link href="./bootstrap/css/bootstrap.min.css?v=5.3.9" rel="stylesheet">
  <style>
    body {
      min-width: 310px;
    }
    h1 {
      font-size: 3em;
    }
  </style>
</head>

<body>
  <nav class="navbar bg-body-tertiary">
    <div class="container">
      <div class="navbar-brand">
        <img src="./images/logoMajorana.webp" alt="Logo IIS Ettore Majorana" id="logoNavBar" width="30" height="30" class="d-inline-block align-text-top" style="cursor: pointer;">
        <span class="d-none d-sm-inline fw-bold">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span id="home" style="cursor: pointer;">CVMajorana</span>
      </div>
      <a class="btn btn-primary" href="./index.html">Home</a>
    </div>
  </nav>

  <main class="container">
    <h1 class="text-center mb-5 mt-5">CVMajorana</h1>
    <div class="row justify-content-center">
      <div class="col-xxl-3 col-xl-4 col-lg-auto align-self-center mb-4">
        <div class="card text-center mx-auto" style="width: 18rem;">
          <img src="./images/indirizzoInformatico.webp" class="card-img-top h-auto" width="991" height="554" fetchpriority="high" alt="Tutti gli indirizzi">
          <div class="card-body d-flex flex-column">
            <h2 class="card-title h5 mt-2">Tutti gli indirizzi</h2>
            <a href="./php/viewStudents.php?i=%25" class="btn btn-primary mt-auto" aria-label="Consulta gli studenti di tutti gli indirizzi">Consulta</a>
          </div>
        </div>
      </div>
      <div class="col-xxl-9 col-xl-8 col-lg">
        <?php if ($dbError): ?>
          <div class="alert alert-danger" role="alert">
            Impossibile caricare l'elenco degli indirizzi dal database. Riprova più tardi.
          </div>
        <?php elseif (count($indirizzi) === 0): ?>
          <div class="alert alert-info" role="alert">
            Nessun indirizzo scolastico disponibile al momento.
          </div>
        <?php else: ?>
          <div class="row justify-content-center" id="indirizziCardsRow">
            <?php foreach ($indirizzi as $nome): ?>
              <?php
                $imgSrc = $imagesByIndirizzo[$nome] ?? './images/indirizzoInformatico.webp';
                $nomeEsc = e($nome);
                $hrefEsc = './php/viewStudents.php?i=' . rawurlencode($nome);
              ?>
              <div class="col-auto mb-4 mx-auto d-flex">
                <div class="card text-center h-100" style="width: 18rem;">
                  <img src="<?php echo e($imgSrc); ?>" class="card-img-top h-auto" width="991" height="554" decoding="async" alt="<?php echo $nomeEsc; ?>">
                  <div class="card-body d-flex flex-column">
                    <h2 class="card-title h5 mt-2"><?php echo $nomeEsc; ?></h2>
                    <a href="<?php echo e($hrefEsc); ?>" class="btn btn-primary mt-auto" aria-label="Consulta gli studenti di <?php echo $nomeEsc; ?>">Consulta</a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <script src="./bootstrap/js/bootstrap.bundle.min.js?v=5.3.9"></script>
  <script src="./javascript/linkNavBar.js?v=<?php echo assetVersion('javascript/linkNavBar.js'); ?>"></script>
</body>

</html>
