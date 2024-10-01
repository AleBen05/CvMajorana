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
            //mysqli_close($conn);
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
        <span class="font-weight-bold d-none d-sm-inline" id="5@Solution" style="font-weight: bold;" style="cursor: pointer;">5@ Solutions</span>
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
      <form class="col custom-col needs-validation" novalidate action="./php/salvaModulo.php" method="POST">
        <div class="py-3"></div>

        <div class="row">
          <h5>Dati di accesso</h5>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Email scolastica</label>
              <input type="email" class="form-control" id="emailScolastica" name="emailScolastica" placeholder="name@majorana.org" value="<?php echo $email; ?>" required readonly>

            </div>
          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Email di contatto</label>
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
              <input type="text" class="form-control" id="nome" name="nome" placeholder="Nome" required>
            </div>

          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Cognome</label>
              <input type="text" class="form-control" id="cognome" name="cognome" placeholder="Cognome" required>
            </div>
          </div>
        </div>




        <div class="row">
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Regione di residenza</label>
              <div>
                <select id="regione" class="form-select" name="regione" required>
                  <option value="Abruzzo">Abruzzo</option>
                  <option value="Basilicata">Basilicata</option>
                  <option value="Calabria">Calabria</option>
                  <option value="Campania">Campania</option>
                  <option value="Emilia Romagna">Emilia Romagna</option>
                  <option value="Friuli Venezia Giulia">Friuli Venezia Giulia</option>
                  <option value="Lazio">Lazio</option>
                  <option value="Liguria">Liguria</option>
                  <option value="Lombardia" selected>Lombardia</option>
                  <option value="Marche">Marche</option>
                  <option value="Molise">Molise</option>
                  <option value="Piemonte">Piemonte</option>
                  <option value="Puglia">Puglia</option>
                  <option value="Sardegna">Sardegna</option>
                  <option value="Sicilia">Sicilia</option>
                  <option value="Toscana">Toscana</option>
                  <option value="Trentino Alto Adige">Trentino Alto Adige</option>
                  <option value="Umbria">Umbria</option>
                  <option value="Valle D'Aosta">Valle D'Aosta</option>
                  <option value="Veneto">Veneto</option>
                </select>
              </div>
            </div>
          </div>
        
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Provincia di residenza</label>
              <div>
                <select id="provincia" class="form-select" name="provincia" required>
                </select>
              </div>
            </div>
          </div>
        </div>
        
        <div class="row">
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Data di nascita</label>
              <input type="date" class="form-control" id="dataNascita" name="dataNascita" required>
            </div>

          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Telefono</label>
              <input type="text" class="form-control" id="telefono" name="telefono" placeholder="+39">
            </div>
          </div>
        </div>

        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Diploma</h5>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Indirizzo</label>
                <div>
                  <select id="indirizzo" class="form-select" name="indirizzo" required onchange="loadCompetenze()">
                  <?php

                    $sql="SELECT nomeIndirizzo FROM indirizzi";    
                    $result = mysqli_query($conn, $sql);
                    while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
                    {
                      echo "<option value=\"{$row['nomeIndirizzo']}\">{$row['nomeIndirizzo']}</option>";
                    }
                  
                  ?>
                  
                    <!-- <option value="Informatica">Informatica</option>
                    <option value="Liceo Scienze Applicate">Liceo Scienze Applicate</option>
                    <option value="Trasporti e Logistica">Trasporti e Logistica</option>
                    <option value="Elettronica Elettrotecnica">Elettronica Elettrotecnica</option>
                    <option value="Economico Turistico">Economico Turistico</option>
                    <option value="Istruzione Professionale">Istruzione Professionale</option> -->

                  </select>
                </div>
            </div>
          </div>
          <div class="col">
            <div class="py-2">
              <div class="row">
                <div class="col-8">
                  <label class="form-label" style="font-weight: bold;">Voto di Maturità</label>
                  <div class="range-wrap">
                    <div class="row">
                      <div class="col-10">
                        <input type="range" class="form-range" name="votoUscita" id="votoUscita" min="60" max="100" step="1" value="60">
                      </div>
                      <div class="col-2">
                        <div class="range-value" id="rangeV">60</div>
                      </div>
                    </div>

                  </div>
                </div>
                <div class="col-2">
                  <label class="form-label" style="font-weight: bold;">Lode</label>
                        <div class="form-check ">
                          <input class="form-check-input" style="height: 34px; width: 34px;" type="checkbox" value="1" name="lode" id="lode" disabled>
                                        
                        </div>
                </div>
              </div>

              
            </div>

          </div>
        </div>
        
        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Competenze tecniche</h5>
          <div class="col">
            <div class="py-2">
              <div id="competenzeContainer">
                  
              </div>
            </div>

          </div>
        </div>

        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Certificazioni tecniche</h5>
          <div class="col">
            <div class="py-2">
              <div>
                  <?php
                      $sql="SELECT nomeCertificazione FROM certificazioniTecniche";    
                      $result = mysqli_query($conn, $sql);
                      $cont=1;
                      $id=0;
                      if(mysqli_num_rows($result)%2==0)
                        $riga=mysqli_num_rows($result)/2;
                      else
                        $riga=mysqli_num_rows($result)/2+1;

                      
                      while(($row=mysqli_fetch_array($result, MYSQLI_ASSOC)) && ($cont<=$riga))
                      {
                          echo "<div class=\"form-check\">";
                          echo "<input class=\"form-check-input\" type=\"checkbox\" value=\"{$row['nomeCertificazione']}\" id=\"certificazione$id\" name=\"certificazione[]\">";
                          echo "<label class=\"form-check-label\" for=\"certificazione$id\">{$row['nomeCertificazione']}</label>";
                          echo "</div>";
                          $cont++;
                          $id++;
                      }
                      
                  ?>
              </div>
            </div>

          </div>
          <div class="col">
            <div class="py-2">
              <?php
                mysqli_data_seek($result, $riga);
                while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
                {
                    echo "<div class=\"form-check\">";
                    echo "<input class=\"form-check-input\" type=\"checkbox\" value=\"{$row['nomeCertificazione']}\" id=\"certificazione$id\" name=\"certificazione[]\">";
                    echo "<label class=\"form-check-label\" for=\"certificazione$id\">{$row['nomeCertificazione']}</label>";
                    echo "</div>";
                    $id++;
                }
              ?>
            </div>
          </div>
        </div>



        <hr width="100%" size="7" color="#228B22">
        <div class="row">
          <h5>Competenze linguistiche</h5>
          <div class="competenzeLinguisticheContainer">
            <div class="row competenzaLinguistica">
              <div class="row">
                <div class="col">
                  <div class="py-2">
                    <label class="form-label" style="font-weight: bold;">Lingua</label required>
                    <div>
                      <select class="form-select lingua" name="lingua[]">

                        <!-- Opzioni verranno caricate dinamicamente tramite PHP -->
                        <?php
                          $sql = "SELECT nomeLingua FROM lingue";    
                          $result = mysqli_query($conn, $sql);
                          while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                            echo "<option value=\"{$row['nomeLingua']}\">{$row['nomeLingua']}</option>";
                          }
                        ?>

                      </select>
                    </div>
                  </div>
                </div>
                <div class="col">
                  <div class="py-2">
                    <label class="form-label" style="font-weight: bold;">Livello</label>
                    <div>
                      <select class="form-select livello" name="livello[]" required>
                        <option value="Principiante">Principiante</option>
                        <option value="Intermedio">Intermedio</option>
                        <option value="Avanzato">Avanzato</option>
                        <option value="MadreLingua" selected>Madre Lingua</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col">
                  <div class="py-2">
                    <label class="form-label" style="font-weight: bold;">Certificazioni</label>
                    <div id="myForm">
                      <select class="form-select certificazioniLingua" name="certificazioniLingua[]" onchange="checkOther(this)" required>
                        
                      </select>
                    </div>
                  </div>
                </div>
                <div class="col">
                  <div class="py-2">
                    <label class="form-label altreCertificazioniLabel" style="font-weight: bold; display: none;">Altre certificazioni</label>
                    <input type="text" class="form-control altreCertificazioni" name="altraCertificazioneLingua[]" style="display: none;">
                  </div>
                </div>
              </div>
              <div class="text-end">
                <button class="btn btn-danger mt-2 removeCompetenzaBtn" type="button" style="display:none;">-</button>
              </div>
            </div>
          </div>
          <div class="text-end">
            <button class="btn btn-success mt-2 addCompetenzaBtn" type="button">+</button>
          </div>
        </div>








        
        <hr width="100%" size="7" color="#228B22">
        <div class="row">
          <h5>Esperienze lavorative</h5>
          <div id="esperienzaLavorativaContainer">
            <div class="row esperienzaLavorativa">
              <div class="col">
                <div class="py-2">
                  <label class="form-label" style="font-weight: bold;">Azienda</label>
                  <input type="text" class="form-control azienda" name="azienda[]" placeholder="Azienda" required>
                </div>
              </div>
              <div class="col">
                <div class="py-2">
                  <label class="form-label" style="font-weight: bold;">Data di inizio</label>
                  <input type="date" class="form-control dataInizio" name="dataInizio[]" required>
                </div>
              </div>
              <div class="col">
                <div class="py-2">
                  <label class="form-label" style="font-weight: bold;">Data di fine</label>
                  <input type="date" class="form-control dataFine" name="dataFine[]" required>
                </div>
              </div>
              <div class="col">
                <div class="py-2">
                  <label class="form-label" style="font-weight: bold;">PCTO</label>
                  <div class="form-check">
                    <input class="form-check-input pcto" style="height: 34px; width: 34px;" type="checkbox" value="1" name="pcto[]" checked>
                  </div>
                </div>
              </div>
              <div class="text-end">
                <button class="btn btn-danger mt-2 removeExperienceBtn" type="button" style="display: none;">-</button>
              </div>
            </div>
          </div>
          <div class="text-end">
            <button class="btn btn-success mt-2 addExperienceBtn" type="button">+</button>
          </div>
        </div>

        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Percorso di studi universitario</h5>
          <div id="percorsoStudiContainer">
            <div class="percorsoStudi">
              <div class="row">
                <div class="col">
                  <div class="py-2">
                    <label class="form-label" style="font-weight: bold;">Università</label>
                    <div>
                      <select class="form-select universita" name="universita[]" required>
                        <option value="Nessuna" selected>Nessuna</option>
                        <?php
                          $sql="SELECT nomeUniversita FROM universita";    
                          $result = mysqli_query($conn, $sql);
                          while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
                          {
                            echo "<option value=\"{$row['nomeUniversita']}\">{$row['nomeUniversita']}</option>";
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="col">
                  <div class="py-2">
                    <label class="form-label" style="font-weight: bold;">Facoltà</label>
                    <div>
                      <input type="text" class="form-control facoltaUniversita" name="facoltaUniversita[]" placeholder="Facoltà" required>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col">
                  <div class="py-2">
                    <label class="form-label" style="font-weight: bold;">Status</label>
                    <div>
                      <select class="form-select statusUniversita" name="statusUniversita[]" required>
                        <option value="Laurea Triennale">Laurea Triennale</option>
                        <option value="Laurea Magistrale">Laurea Magistrale</option>
                        <option value="Laurea in corso" selected>Laurea in corso</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="col">
                  <div class="py-2"></div>
                </div>
              </div>
              <div class="text-end">
                <button class="btn btn-danger mt-2 removePercorsoBtn" type="button" style="display:none;">-</button>
              </div>
            </div>
          </div>
          <div class="text-end">
            <button class="btn btn-success mt-2 addPercorsoBtn" type="button">+</button>
          </div>
        </div>


        <div class="py-3"></div>
        <div class="text-end">
          <input class="btn btn-danger mt-2" type="submit" id="annulla" value="Annulla"></input>
          <input class="btn btn-success mt-2" type="submit" id="registrati" value="Salva"></input>
        </div>
        <div class="py-3"></div>

      </div>
      
      <div class="col custom-side"></div>
    </div>

  </div>
  <script src="./bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="./javascript/linkNavBar.js"></script>
  <script src="./javascript/module.js"></script>
  <script src="./javascript/formsValidation.js"></script>
</body>

</html>