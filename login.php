<?php
    session_start();
    if(isset($_SESSION["user"]))
    {
        header("location: ./php/privato.php");
    }
   

?>


<!doctype html>
<html lang="it">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="./images/logoMajorana.webp" type="image/x-icon">
  <title>CVMajorana</title>
  <link href="./bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      min-width: 310px;
    }
  </style>
</head>

<body>
  <nav class="navbar bg-body-tertiary">
    <div class="container">
      <div class="navbar-brand">
        <img src="./images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30" class="d-inline-block align-text-top">
        <span class="font-weight-bold d-none d-sm-inline" id="5@Solution" style="font-weight: bold;">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span class="" id="home">CVMajorana</span>
      </div>
      <a class="btn btn-primary" href="./index.html">Home</a>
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

    <div class="row ">
      <div class="col custom-side"></div>
      <div class="col custom-col">
        <div class="d-flex justify-content-center">
          <img src="./images/logoMajorana.webp" alt="majorana" style="width:6rem" class="mt-4">
        </div>

        <h1 class="text-center mt-3">CVMajorana - Login</h1>
        <form action="./php/login.php" method="POST" class="border border-2 p-3 needs-validation" novalidate>
          <div class="py-2">
            <label class="form-label">Email scolastica</label>
            <input type="text" class="form-control" id="emailScolastica" name="emailScolastica" placeholder="name@example.com" required>
          </div>
          <div class="py-2">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>
          <div class="text-end">
            <button class="btn btn-primary mt-2" type="submit">Accedi</button>
            <a class="btn btn-primary mt-2" href="./registration.html">Registrati</a>
          </div>
        </form>
      </div>
      <div class="col custom-side"></div>

    </div>

  </div>
  <script src="./bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="./javascript/linkNavBar.js"></script>
  <script src="./javascript/formsValidation.js"></script>
</body>

</html>