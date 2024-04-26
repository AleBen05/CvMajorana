<?php
$emailToken = $_GET["token"];

if (/*!empty($emailToken)*/true) {
    include "./php/config.php";

    $conn = mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
    if (!$conn) {
        die("Connessione al database fallita: " . mysqli_connect_error());
    }

    $sql = "SELECT email FROM studenti WHERE emailToken='$emailToken'";
    
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $email = $row['email'];
            mysqli_close($conn);
        } else {
            mysqli_close($conn);
            header("location: ../registration.html");
            exit;
        }
    } else {
        echo "Errore nella query: " . mysqli_error($conn);
    }
} else {
    header("location: ../registration.html");
    exit;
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
      min-width: 365;
    }
  </style>
</head>

<body>
  <nav class="navbar bg-body-tertiary">
    <div class="container">
      <div class="navbar-brand">
        <img src="./images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30"
          class="d-inline-block align-text-top" style="cursor: pointer;">
        <span class="font-weight-bold d-none d-sm-inline" id="5@Solution" style="font-weight: bold;">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span class="" id="home" style="cursor: pointer;">CVMajorana</span>
      </div>
      <a class="btn btn-primary" href="./index.html">Home</a>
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
      <form class="col custom-col" action="./php/salvaModulo.php" method="POST">
        <div class="py-3"></div>

        <div class="row">
          <h5>Dati di accesso</h5>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Email Scolastica</label>
              <input type="email" class="form-control" id="emailScolastica" name="emailScolastica" placeholder="name@majorana.org" required>
            </div>
          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Email di contatto (username)</label>
              <input type="email" class="form-control" id="emailPersonale" name="emailPersonale" placeholder="name@example.com" required>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Password</label>
              <input type="password" class="form-control" id="password" name="password" aria-describedby="passwordHelpBlock" required>
              <div id="passwordHelpBlock" class="form-text">
                La password deve essere di almeno 8 caratteri, contenere almeno un numero, una lettera maiuscola e un
                carattere speciale. Non deve contenere spazi o emoji.
              </div>
            </div>
          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Conferma password</label>
              <input type="password" class="form-control" id="confermaPassword" aria-describedby="passwordHelpBlock" required>
              <div id="passwordHelpBlock" class="form-text">
                La password deve essere di almeno 8 caratteri, contenere almeno un numero, una lettera maiuscola e un
                carattere speciale. Non deve contenere spazi o emoji.
              </div>
            </div>
          </div>
        </div>

        <hr width="100%" size="7" color="#228B22">



        <div class="row">
          <h5>Dati anagrafici</h5>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Nome</label>
              <input type="text" class="form-control" id="nome" name="nome" placeholder="Nome">
            </div>

          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Cognome</label>
              <input type="text" class="form-control" id="cognome" name="cognome" placeholder="Cognome">
            </div>
          </div>
        </div>




        <div class="row">
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Regione</label>
              <div>
                <select id="regione" class="form-select" name="regione">
                  <option value="abruzzo">Abruzzo</option>
                  <option value="basilicata">Basilicata</option>
                  <option value="calabria">Calabria</option>
                  <option value="campania">Campania</option>
                  <option value="emilia romagna">Emilia Romagna</option>
                  <option value="friuli venezia giulia">Friuli Venezia Giulia</option>
                  <option value="lazio">Lazio</option>
                  <option value="liguria">Liguria</option>
                  <option value="lombardia" selected>Lombardia</option>
                  <option value="marche">Marche</option>
                  <option value="molise">Molise</option>
                  <option value="piemonte">Piemonte</option>
                  <option value="puglia">Puglia</option>
                  <option value="sardegna">Sardegna</option>
                  <option value="sicilia">Sicilia</option>
                  <option value="toscana">Toscana</option>
                  <option value="trentino alto adige">Trentino Alto Adige</option>
                  <option value="umbria">Umbria</option>
                  <option value="valleDaosta">Valle d'Aosta</option>
                  <option value="veneto">Veneto</option>
                </select>
              </div>
            </div>
          </div>
        
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Provincia</label>
              <div>
                <select id="provincia" class="form-select" name="provincia">
                </select>
              </div>
            </div>
          </div>
        </div>
        
        <div class="row">
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Data di nascita</label>
              <input type="date" class="form-control" id="dataNascita" name="dataNascita">
            </div>

          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Numero di telefono</label>
              <input type="text" class="form-control" id="telefono" name="telefono" placeholder="+39">
            </div>
          </div>
        </div>

        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Valutazione</h5>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Indirizzo</label>
                <div>
                  <select id="indirizzo" class="form-select" name="indirizzo">
                    <option value="Informatica">Informatica</option>
                    <option value="Liceo Scienze Applicate">Liceo Scienze Applicate</option>
                    <option value="Trasporti e Logistica">Trasporti e Logistica</option>
                    <option value="Elettronica Elettrotecnica">Elettronica Elettrotecnica</option>
                    <option value="Economico Turistico">Economico Turistico</option>
                    <option value="Istruzione Professionale">Istruzione Professionale</option>
                  </select>
                </div>
            </div>
          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Voto di uscita</label>
              <div class="range-wrap">
                <div class="row">
                  <div class="col-10">
                    <input type="range" class="form-range" name="votoUscita" id="votoUscita" min="60" max="100" step="1" value="60">
                  </div>
                  <div class="col-2">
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
        </div>


        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Competenze linguistiche</h5>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Lingua</label>
              <div>
                <select id="lingua" class="form-select" name="lingua">
                  <option value="Seleziona" selected="">Seleziona</option>
                  <option value="Arabo">Arabo</option>
                  <option value="Francese">Francese</option>
                  <option value="Hindi">Hindi</option>
                  <option value="Inglese">Inglese</option>
                  <option value="Italiano">Italiano</option>
                  <option value="Russo">Russo</option>
                  <option value="Spagnolo">Spagnolo</option>
                  <option value="Tedesco">Tedesco</option>
                </select>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Livello</label>
              <div>
                <select id="Livello" class="form-select" name="livello">
                  <option value="Seleziona" selected="">Seleziona</option>
                  <option value="Principiante">Principiante</option>
                  <option value="Intermedio">Intermedio</option>
                  <option value="Avanzato">Avanzato</option>
                  <option value="MadreLingua">Madre Lingua</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Eventuali certificazioni</label>
              <div id="myForm">
                <select id="certificazioniLingua" class="form-select" name="certificazioniLingua" onchange="checkOther(this)">
                  
                </select>
                
              </div>


            </div>
          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" id="altreCertificazioniLabel" style="font-weight: bold; display: none;">Altre certificazioni</label>
              <input type="text" id="altreCertificazioni" name="altraCertificaziobeLingua" class="form-control" style="display: none;">
            </div>
          </div>
          <div class="text-end">
            <button class="btn btn-success mt-2" type="">+</button>
          </div>
        </div>

        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Esperienze lavorative</h5>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Azienda</label>
              <input type="text" class="form-control" id="azienda" name="azienda" placeholder="Azienda">
            </div>

          </div>
          <div class="col">
            <div class="py-2">
              <div class="row">
                <div class="col">
                  <label class="form-label" style="font-weight: bold;">Data di inizio</label>
                  <input type="date" class="form-control" name="dataInizioEsp" id="dataInizioEsp" >
                </div>
                <div class="col">
                  <label class="form-label" style="font-weight: bold;">Data di fine</label>
                  <input type="date" class="form-control" name="dataFineEsp" id="dataFineEsp" >
                </div>
                <div class="col">
                <label class="form-label" style="font-weight: bold;">PCTO</label>
                  <div class="form-check ">
                    <input class="form-check-input" style="height: 34px; width: 34px;" type="checkbox" value="" name="pcto" id="pcto" checked>
                                   
                  </div>
                </div>
              </div>
              
            </div>
          </div>
          <div class="text-end">
            <button class="btn btn-success mt-2" type="">+</button>
          </div>
        </div>

        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Percorso di studi</h5>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Nome università</label>
              <div>
                <select id="universita" class="form-select" name="universita">
                  <option value="inverno">Inverno</option>
                  <option value="estate">Estate</option>
                </select>
              </div>
            </div>

          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Indirizzo</label>
              <div>
                <select id="indirizzoUniversita" class="form-select" name="indirizzoUniversita">
                  <option value="inverno">Inverno</option>
                  <option value="estate">Estate</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Status</label>
              <div>
                <select id="statusUniversita" class="form-select" name="statusUniversita">
                  <option value="Laurea Triennale">Laurea Triennale</option>
                  <option value="Laurea in corso">Laurea Magistrale</option>
                </select>
              </div>
            </div>

          </div>
          <div class="col">
            <div class="py-2">
              
            </div>
          </div>
          <div class="text-end">
            <button class="btn btn-success mt-2" type=" ">+</button>
          </div>
        </div>

        <div class="py-3"></div>
        <div class="text-end">
          <input class="btn btn-danger mt-2" type="submit" id="annulla" value="Annulla"></input>
          <input class="btn btn-success mt-2" type="submit" id="registrati" value="Avanti"></input>
        </div>
        <div class="py-3"></div>

      </div>
      
      <div class="col custom-side"></div>
    </div>

  </div>
  <script src="./bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="./javascript/linkNavBar.js"></script>
  <script src="./javascript/module.js"></script>
</body>

</html>