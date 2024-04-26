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

    @media (min-width: 1000px) {
      .navbar-toggler {
        display: none;
      }
    }

    @media (max-width: 1000px) {
      .custom-filtri {
        display: none;
      }
    }
  </style>

</head>

<body>
  <nav class="navbar bg-body-tertiary">
    <div class="container">
      <div class="navbar-brand">
        <img src="../images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30"
          class="d-inline-block align-text-top" style="cursor: pointer;">
        <span class="font-weight-bold d-none d-sm-inline" id="5@Solution" style="font-weight: bold;">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span class="" id="home" style="cursor: pointer;">CVMajorana</span>
      </div>
      <a class="btn btn-primary" href="../index.html">Home</a>
    </div>
  </nav>





  <div class="container">

    <style>
      .custom-filtri {
        flex: 0 0 auto;
        width: 200px;
        max-width: 100vh;
        background-color: #f8f9fa;
      }

      .custom-col {
        flex-grow: 1;

      }
    </style>

    <div class="row">
      <div class="col custom-filtri">
        <!--Titolo-->
        <h4><strong><i class="fa-solid fa-filter"></i> Filtri</strong></h4>
        <!--Filtri-->

        <div class="row">
          <h5>Valutazione</h5>
          <div class="col-12">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Indirizzo</label>
              <form>
                <select id="indirizzo" class="form-select" name="indirizzo">
                  <option value="Informatica">Informatica</option>
                  <option value="Liceo Scienze Applicate">Liceo Scienze Applicate</option>
                  <option value="Trasporti e Logistica">Trasporti e Logistica</option>
                  <option value="Elettronica Elettrotecnica">Elettronica Elettrotecnica</option>
                  <option value="Economico Turistico">Economico Turistico</option>
                  <option value="Istruzione Professionale">Istruzione Professionale</option>
                </select>
              </form>
            </div>
          </div>
          <div class="col-12">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Voto di uscita</label>
              <div class="range-wrap">
                <div class="row">
                  <div class="col-8">
                    <input type="range" class="form-range" id="votoUscita" min="60" max="100" step="1" value="60">
                  </div>
                  <div class="col">
                    <div class="range-value" id="rangeV">60</div>
                  </div>
                </div>
                <!--<div class="range-value" id="rangeV">60</div>
                <input type="range" class="form-range" id="votoUscita" min="60" max="100" step="1" value="60">
                 <div class="row">
                  <div class="col">
                    <div class="range-value">60</div>
                  </div>
                  <div class="col">
                    <div class="text-end">
                      <div class="range-value">100</div>
                    </div>
                  </div>
                </div> -->
              </div>
            </div>

          </div>
          <div class="col-12">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Anno di Uscita</label>
              <form>
                <select id="anno" class="form-select" name="anno">
                  <option value="Informatica">Informatica</option>
                  <option value="Liceo Scienze Applicate">Liceo Scienze Applicate</option>
                  <option value="Trasporti e Logistica">Trasporti e Logistica</option>
                  <option value="Elettronica Elettrotecnica">Elettronica Elettrotecnica</option>
                  <option value="Economico Turistico">Economico Turistico</option>
                  <option value="Istruzione Professionale">Istruzione Professionale</option>
                </select>
              </form>
            </div>
          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Data di Nascita</label>
              <input type="date" class="form-control" id="dataNascita">
            </div>

          </div>
        </div>




      </div>


      <div class="col custom-col">

        <nav class="navbar bg-body-tertiary mt-2 mb-2 rounded">
          <div class="container-fluid">


            <div class="d-flex w-100" role="search">
              <input class="form-control me-2 flex-grow-1" type="search" placeholder="Search" aria-label="Search">
              <button class="btn btn-outline-success" type="submit">Search</button>
              <button class="navbar-toggler ms-2" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false"
                aria-label="Toggle navigation">
                <img src="../images/iconaFiltri.webp" alt="Custom Icon" style="width: 30px; height: 30px;">
              </button>
            </div>






            <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
              <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                  <div class="py-2">
                    <label class="form-label" style="font-weight: bold;">Indirizzo</label>
                    <form>
                      <select id="indirizzo" class="form-select" name="indirizzo">
                        <option value="Informatica">Informatica</option>
                        <option value="Liceo Scienze Applicate">Liceo Scienze Applicate</option>
                        <option value="Trasporti e Logistica">Trasporti e Logistica</option>
                        <option value="Elettronica Elettrotecnica">Elettronica Elettrotecnica</option>
                        <option value="Economico Turistico">Economico Turistico</option>
                        <option value="Istruzione Professionale">Istruzione Professionale
                          Manutenzione Ass. Tecnica</option>
                      </select>
                    </form>
                  </div>
                </li>
                <li class="nav-item">
                  <div class="py-2">
                    <label class="form-label" style="font-weight: bold;">Voto di uscita</label>
                    <div class="range-wrap">
                      <div class="row">
                        <div class="col-11">
                          <input type="range" class="form-range" id="votoUscita" min="60" max="100" step="1" value="60">
                        </div>
                        <div class="col">
                          <div class="range-value" id="rangeV">60</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>
                <li class="nav-item">
                  <div class="py-2">
                    <label class="form-label" style="font-weight: bold;">Anno di Uscita</label>
                    <form>
                      <select id="anno" class="form-select" name="anno">
                        <option value="Informatica">Informatica</option>
                        <option value="Liceo Scienze Applicate">Liceo Scienze Applicate</option>
                        <option value="Trasporti e Logistica">Trasporti e Logistica</option>
                        <option value="Elettronica Elettrotecnica">Elettronica Elettrotecnica</option>
                        <option value="Economico Turistico">Economico Turistico</option>
                        <option value="Istruzione Professionale">Istruzione Professionale</option>
                      </select>
                    </form>
                  </div>
                </li>
                <li class="nav-item">
                  <div class="py-2">
                    <label class="form-label" style="font-weight: bold;">Data di Nascita</label>
                    <input type="date" class="form-control" id="dataNascita">
                  </div>

                </li>


              </ul>
            </div>

          </div>
        </nav>

        <div class="accordion">

          <?php
            include "config.php";

            $conn = mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
            if (!$conn) {
                die("Connessione al database fallita: " . mysqli_connect_error());
            }

            // Query per selezionare i dati degli studenti
            $sql = "SELECT email, nome, cognome, votoMaturita, annoUscita FROM studenti";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Stampa i dati nell'HTML
                $cont=0;
                while($row = $result->fetch_assoc()) {
                    $cont++;
                    echo '<div class="accordion-item">';
                      echo '<h2 class="accordion-header">';
                        echo '<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse'.$cont.'" aria-expanded="false" aria-controls="collapse'.$cont.'">';
                          echo '<span class="col-5">'.$row["nome"].' '.$row["cognome"].'</span>';
                          echo '<span class="col-3">Voto: '.$row["votoMaturita"].'/100</span>';
                          echo '<span class="col-3">Anno di uscita: '.$row["annoUscita"].'</span>';
                        echo '</button>';
                      echo '</h2>';
                      echo '<div id="collapse'.$cont.'" class="accordion-collapse collapse">';
                        echo '<div class="accordion-body">';
                          echo '<strong>Testo del corpo per lo studente '.$row["nome"].'</strong>';
                        echo '</div>';
                      echo '</div>';
                    echo '</div>';
                }
            } else {
                echo "0 risultati";
            }
            $conn->close();
          ?>

        </div>

        <!-- <div class="accordion">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                aria-expanded="false" aria-controls="collapseOne">

                <span class="col-5">
                  Luca Finazzi
                </span>
                <span class="col-3">
                  Voto: 80/100
                </span>
                <span class="col-3">
                  Anno di uscita: 2023/2024
                </span>

              </button>
            </h2>








            <div id="collapseOne" class="accordion-collapse collapse">
              <div class="accordion-body">
                <strong>This is the first item's accordion body.</strong>
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                Accordion Item #2
              </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse">
              <div class="accordion-body">
                <strong>This is the second item's accordion body.</strong>
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                Accordion Item #3
              </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse">
              <div class="accordion-body">
                <strong>This is the third item's accordion body ffffffffffffffffffff ffffffffffffffffffffff
                  fffffffffffffffffff fffffffffffffffffff fffffffffffffffffff ffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffffffffffffffffffffffff
                  ffffffffffffffffffffff fffffffffffffffffff fffffffffffffffffff fffffffffffffffffff.</strong>
              </div>
            </div>
          </div>
        </div> -->












      </div>
    </div>








  </div>
  <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../javascript/linkNavBar.js"></script>
  <script src="../javascript/filtri.js"></script>
</body>

</html>
