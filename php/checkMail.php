<?php
$emailToken=$_GET['token'];

include "./config.php";

$conn=mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
if(!$conn)
{
    echo "Connessione al database fallita";
    die();
}

$sql="UPDATE studenti SET emailToken='' WHERE emailToken='$emailToken';";


if(mysqli_query($conn,$sql))
{
    mysqli_close($conn);
}
else
{
    mysqli_close($conn);
    echo"Errore, registrazione non effettuata";
    die();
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
      min-width: 310px;
    }
  </style>
</head>

<body>
  <nav class="navbar bg-body-tertiary">
    <div class="container">
      <div class="navbar-brand">
        <img src="../images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30" class="d-inline-block align-text-top">
        <span class="font-weight-bold d-none d-sm-inline" id="5@Solution" style="font-weight: bold;" style="cursor: pointer;">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span class="" id="home">CVMajorana</span>
      </div>
      <a class="btn btn-primary" href="../index.html">Home</a>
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

        <h1 class="text-center" style="font-size: 50px; margin-top: 200px">Registrazione effettuata</h1>
        <div class="d-flex justify-content-center">
          <img src="../images/check.webp" alt="Check" id="check" style="width:9rem" class="mt-4">
        </div>

      </div>
      <div class="col custom-side"></div>

    </div>

  </div>
  <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../javascript/linkNavBar.js"></script>
  <script src="../javascript/registration.js"></script>

</body>

</html>