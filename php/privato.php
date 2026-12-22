<?php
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

  $sql = "SELECT * FROM studenti WHERE email='{$_SESSION["user"]}'";
  $result = mysqli_query($conn, $sql);

  if ($result && mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);
      // Recupera i dati dal risultato della query
      $email = $row['email'];
      $emailPersonale = $row['emailPersonale'];
      $nome = $row['nome'];
      $cognome = $row['cognome'];
      $regione = $row['regione'];
      $provincia = $row['provincia'];
      $dataNascita = $row['dataNascita'];
      $telefono = $row['telefono'];
      $indirizzo = $row['indirizzoScolastico'];
      $votoUscita = $row['votoMaturita'];
      $lode = $row['lode'];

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
      min-width: 365;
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
            <li><a class="dropdown-item" href="./cambiaPassword.php">Cambia password</a></li>
            <li><a class="dropdown-item" href="./logout.php">Logout</a></li>
          </ul>
        </div>
        <!-- <a class="btn btn-primary" href="./logout.php">Logout</a> -->
        <a class="btn btn-primary" href="../index.html">Home</a>
      </div>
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
      <form class="col custom-col needs-validation" novalidate action="../php/modificaModulo.php" method="POST">
        <div class="py-3"></div>

        <div class="row">
          <h5>Dati di accesso</h5>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Email scolastica</label>
              <input type="email" class="form-control" id="emailScolastica" name="emailScolastica" placeholder="name@majorana.org" value="<?php echo $email; ?>" required readonly>
              <div class="invalid-feedback" id="emailScolasticaFeedback">L'email personale deve essere diversa da quella scolastica</div>
            </div>
          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Email di contatto</label>
              <input type="email" class="form-control" id="emailPersonale" name="emailPersonale" placeholder="name@example.com" value="<?php echo $emailPersonale; ?>" required>
              <div class="invalid-feedback" id="emailPersonaleFeedback">L'email personale deve essere diversa da quella scolastica</div>
            </div>
          </div>
        </div>

        <hr width="100%" size="7" color="#228B22">



        <div class="row">
          <h5>Dati anagrafici</h5>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Nome</label>
              <input type="text" class="form-control" id="nome" name="nome" placeholder="Nome" value="<?php echo $nome; ?>" required>
            </div>

          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Cognome</label>
              <input type="text" class="form-control" id="cognome" name="cognome" placeholder="Cognome" value="<?php echo $cognome; ?>" required>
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
              <input type="date" class="form-control" id="dataNascita" name="dataNascita" value="<?php echo $dataNascita; ?>" required>
              <div class="invalid-feedback" id="dataNascitaFeedback">Inserire la data di nascita corretta</div>
            </div>

          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Telefono</label>
              <input type="text" class="form-control" id="telefono" name="telefono" placeholder="+39" value="<?php echo $telefono; ?>">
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
                  <label class="form-label" style="font-weight: bold;">Voto del Diploma</label>
                  <div class="range-wrap">
                    <div class="row">
                      <div class="col-10">
                        <input type="range" class="form-range" name="votoUscita" id="votoUscita" min="60" max="100" step="1" value="<?php echo $votoUscita; ?>">
                      </div>
                      <div class="col-2">
                        <div class="range-value" id="rangeV"><?php echo $votoUscita; ?></div>
                      </div>
                    </div>

                  </div>
                </div>
                <div class="col-2">
                  <label class="form-label" style="font-weight: bold;">Lode</label>
                        <div class="form-check ">
                          <input class="form-check-input" style="height: 34px; width: 34px;" type="checkbox" value="1" name="lode" id="lode" <?php if($votoUscita<100) echo "disabled"; else if($lode==1) echo "checked"?>>
                                        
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
                      $sqlp = "SELECT nomeCertificazione FROM ha WHERE email = '$email'";
                      $resultp = mysqli_query($conn, $sqlp);
                      $certificazioniUtente = [];
                      while ($rowp = mysqli_fetch_array($resultp, MYSQLI_ASSOC)) {
                          $certificazioniUtente[] = $rowp['nomeCertificazione'];
                      }
                      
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
                          echo "<input class=\"form-check-input\" type=\"checkbox\" value=\"{$row['nomeCertificazione']}\" id=\"certificazione$id\" name=\"certificazione[]\""; if(in_array($row['nomeCertificazione'], $certificazioniUtente)) echo " checked"; echo ">";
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
                while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
                {
                    echo "<div class=\"form-check\">";
                    echo "<input class=\"form-check-input\" type=\"checkbox\" value=\"{$row['nomeCertificazione']}\" id=\"certificazione$id\" name=\"certificazione[]\""; if(in_array($row['nomeCertificazione'], $certificazioniUtente)) echo "checked"; echo ">";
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
          <?php
            $sql = "SELECT * FROM parla WHERE email = '$email'";
                
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0)
              while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
              {
                echo "
                  <div class=\"row competenzaLinguistica\">
                    <div class=\"row\">
                      <div class=\"col\">
                        <div class=\"py-2\">
                          <label class=\"form-label\" style=\"font-weight: bold;\">Lingua</label required>
                          <div>
                            <select class=\"form-select lingua\" name=\"lingua[]\">";
                              
                                $sqll = "SELECT nomeLingua FROM lingue";    
                                $resultl = mysqli_query($conn, $sqll);
                                while ($rowl = mysqli_fetch_array($resultl, MYSQLI_ASSOC)) {
                                  echo "<option value=\"{$rowl['nomeLingua']}\" "; if($row['nomeLingua']==$rowl['nomeLingua']) echo "selected"; echo ">{$rowl['nomeLingua']}</option>";
                                }
                              
                echo "
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class=\"col\">
                        <div class=\"py-2\">
                          <label class=\"form-label\" style=\"font-weight: bold;\">Livello</label>
                          <div>
                            <select class=\"form-select livello\" name=\"livello[]\" required>
                              <option value=\"Principiante\" "; if($row['livello']=="Principiante") echo "selected"; echo ">Principiante</option>
                              <option value=\"Intermedio\" "; if($row['livello']=="Intermedio") echo "selected"; echo ">Intermedio</option>
                              <option value=\"Avanzato\" "; if($row['livello']=="Avanzato") echo "selected"; echo ">Avanzato</option>
                              <option value=\"Madrelingua\" "; if($row['livello']=="Madrelingua") echo "selected"; echo ">Madrelingua</option>
                            </select>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class=\"row\">
                      <div class=\"col\">
                        <div class=\"py-2\">
                          <label class=\"form-label\" style=\"font-weight: bold;\">Certificazioni</label>
                          <div id=\"myForm\">
                            <select class=\"form-select certificazioniLingua\" name=\"certificazioniLingua[]\" onchange=\"checkOther(this)\" required>";
                              echo "<option value=\"{$row['certificazioni']}\" selected>{$row['certificazioni']}</option>";
                              /*$sqll = "SELECT nomeCertificazione FROM certificazioniLingua WHERE nomeLingua='{$row['nomeLingua']}'";   
                              $resultl = mysqli_query($conn, $sqll);
                              while ($rowl = mysqli_fetch_array($resultl, MYSQLI_ASSOC)) {
                                echo "<option value=\"{$rowl['nomeCertificazione']}\" "; if($row['certificazioni']==$rowl['nomeCertificazione']) echo "selected"; echo ">{$rowl['nomeCertificazione']}</option>";
                              }*/

                echo "
                              
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class=\"col\">
                        <div class=\"py-2\">
                          <label class=\"form-label altreCertificazioniLabel\" style=\"font-weight: bold; display: none;\">Altre certificazioni</label>
                          <input type=\"text\" class=\"form-control altreCertificazioni\" name=\"altraCertificazioneLingua[]\" value=\"{$row['certificazioni']}\" style=\"display: none;\">
                        </div>
                      </div>
                    </div>
                    <div class=\"text-end\">
                      <button class=\"btn btn-danger mt-2 removeCompetenzaBtn\" type=\"button\" style=\"display:none;\">-</button>
                    </div>
                  </div>
                ";
              }
          ?>


          </div>
          <div class="text-end">
            <button class="btn btn-success mt-2 addCompetenzaBtn" type="button">+</button>
          </div>
        </div>








        
        <hr width="100%" size="7" color="#228B22">
        <div class="row">
          <h5>Esperienze lavorative</h5>
          <div id="esperienzaLavorativaContainer">
            
            <!-- <div class="row esperienzaLavorativa">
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
            </div> -->


            <?php
              $sql = "SELECT * FROM esperienzeLavorative WHERE email = '$email'";
                  
              $result = mysqli_query($conn, $sql);

              while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
              {
                echo "<div class=\"row esperienzaLavorativa\">
                        <div class=\"col\">
                          <div class=\"py-2\">
                            <label class=\"form-label\" style=\"font-weight: bold;\">Azienda</label>
                            <input type=\"text\" class=\"form-control azienda\" name=\"azienda[]\" placeholder=\"Azienda\" required
                              value=\"{$row['nomeAzienda']}\">
                          </div>
                        </div>

                        <div class=\"col\">
                          <div class=\"py-2\">
                            <label class=\"form-label\" style=\"font-weight: bold;\">Data di inizio</label>
                            <input type=\"date\" class=\"form-control dataInizio\" name=\"dataInizio[]\" required
                              value=\"{$row['dataInizio']}\">
                              <div class=\"invalid-feedback\" id=\"dataFeedback[]\">Error</div>
                          </div>
                        </div>

                        <div class=\"col\">
                          <div class=\"py-2\">
                            <label class=\"form-label\" style=\"font-weight: bold;\">Data di fine</label>
                            <input type=\"date\" class=\"form-control dataFine\" name=\"dataFine[]\" required
                              value=\"{$row['dataFine']}\">
                          </div>
                        </div>
                        
                        <div class=\"col\">
                          <div class=\"py-2\">
                            <label class=\"form-label\" style=\"font-weight: bold;\">PCTO</label>
                            <div class=\"form-check\">
                              <input class=\"form-check-input pcto\" style=\"height: 34px; width: 34px;\" type=\"checkbox\" value=\"1\"
                                name=\"pcto[]\" " ; if($row['pcto']==1) echo "checked"; echo ">
                            </div>
                          </div>
                        </div>
                        <div class=\"text-end\">
                          <button class=\"btn btn-danger mt-2 removeExperienceBtn\" type=\"button\" style=\"display: block;\">-</button>
                        </div>
                      </div>
                ";
                
              }
            ?>
          </div>
          <div class="text-end">
            <button class="btn btn-success mt-2 addExperienceBtn" type="button">+</button>
          </div>
        </div>

        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Percorso di studi universitario</h5>
          <div id="percorsoStudiContainer">

          <?php
            $sql = "SELECT * FROM frequenta WHERE email = '$email'";
                
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0)
              while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
              {
                echo "<div class=\"percorsoStudi\">
                        <div class=\"row\">
                          <div class=\"col\">
                            <div class=\"py-2\">
                              <label class=\"form-label\" style=\"font-weight: bold;\">Università</label>
                              <select class=\"form-select universita\" name=\"universita[]\" required>
                                <option value=\"Nessuna\">Nessuna</option>";
                    
                                $sqll="SELECT nomeUniversita FROM universita";    
                                $resultl = mysqli_query($conn, $sqll);
                                while($rowl=mysqli_fetch_array($resultl, MYSQLI_ASSOC))
                                {
                                  echo "<option value=\"{$rowl['nomeUniversita']}\" "; if($row['nomeUniversita']==$rowl['nomeUniversita']) echo "selected"; echo ">{$rowl['nomeUniversita']}</option>";
                                }
                                echo "
                              </select>
                            </div>
                          </div>
                          <div class=\"col\">
                            <div class=\"py-2\">
                              <label class=\"form-label\" style=\"font-weight: bold;\">Facoltà</label>
                              <input type=\"text\" class=\"form-control facoltaUniversita\" name=\"facoltaUniversita[]\" placeholder=\"Facoltà\" required
                                value=\"{$row['facoltaUniversita']}\">
                            </div>
                          </div>
                        </div>
                
                        <div class=\"row\">
                          <div class=\"col\">
                            <div class=\"py-2\">
                              <label class=\"form-label\" style=\"font-weight: bold;\">Status</label>
                              <select class=\"form-select statusUniversita\" name=\"statusUniversita[]\" required>
                                <option value=\"Laurea Triennale\" "; if($row['statusUniversita']=="Laurea Triennale") echo "selected"; echo ">Laurea Triennale</option>
                                <option value=\"Laurea Magistrale\" "; if($row['statusUniversita']=="Laurea Magistrale") echo "selected"; echo ">Laurea Magistrale</option>
                                <option value=\"Laurea in corso\" "; if($row['statusUniversita']=="Laurea in corso") echo "selected"; echo ">Laurea in corso</option>
                              </select>
                            </div>
                          </div>
                          <div class=\"col\">
                            <div class=\"py-2\"></div>
                          </div>
                        </div>
                        <div class=\"text-end\">
                          <button class=\"btn btn-danger mt-2 removePercorsoBtn\" type=\"button\" style=\"display:none;\">-</button>
                        </div>
                    </div>
                ";
                
              }
            else
            { echo "
                <div class=\"percorsoStudi\">
                  <div class=\"row\">
                    <div class=\"col\">
                      <div class=\"py-2\">
                        <label class=\"form-label\" style=\"font-weight: bold;\">Università</label>
                        <div>
                          <select class=\"form-select universita\" name=\"universita[]\" required>
                          <option value=\"Nessuna\" selected>Nessuna</option>";
                            
                              $sql="SELECT nomeUniversita FROM universita";    
                              $result = mysqli_query($conn, $sql);
                              while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
                              {
                                echo "<option value=\"{$row['nomeUniversita']}\">{$row['nomeUniversita']}</option>";
                              }
                            echo "
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class=\"col\">
                      <div class=\"py-2\">
                        <label class=\"form-label\" style=\"font-weight: bold;\">Facoltà</label>
                        <div>
                          <input type=\"text\" class=\"form-control facoltaUniversita\" name=\"facoltaUniversita[]\" placeholder=\"Facoltà\" required>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class=\"row\">
                    <div class=\"col\">
                      <div class=\"py-2\">
                        <label class=\"form-label\" style=\"font-weight: bold;\">Status</label>
                        <div>
                          <select class=\"form-select statusUniversita\" name=\"statusUniversita[]\" required>
                            <option value=\"Laurea Triennale\">Laurea Triennale</option>
                            <option value=\"Laurea Magistrale\">Laurea Magistrale</option>
                            <option value=\"Laurea in corso\" selected>Laurea in corso</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class=\"col\">
                      <div class=\"py-2\"></div>
                    </div>
                  </div>
                  <div class=\"text-end\">
                    <button class=\"btn btn-danger mt-2 removePercorsoBtn\" type=\"button\" style=\"display:none;\">-</button>
                  </div>
                </div>
              ";
            }
          ?>
          </div>
          <div class="text-end">
            <button class="btn btn-success mt-2 addPercorsoBtn" type="button">+</button>
          </div>
        </div>


        <div class="py-3"></div>
        <div class="text-end">
          <input class="btn btn-danger mt-2" type="button" onclick="window.location.href = window.location.href;" id="annulla" value="Annulla"></input>
          <input class="btn btn-success mt-2" type="submit" id="registrati" value="Salva"></input>
        </div>
        <div class="py-3"></div>

      </div>
      
      <div class="col custom-side"></div>
    </div>

  </div>
  <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../javascript/linkNavBar.js"></script>
  <script src="../javascript/precomp.js"></script>
  <script src="../javascript/modificaFormsValidation.js"></script>
  <script>
    const indirizzoSelect = document.getElementById('indirizzo');
    document.addEventListener('DOMContentLoaded', function() {
      const changeEvent = new Event('change');
      regioneSelect.querySelector('option[value="<?php echo $regione; ?>"]').selected = true;
      regioneSelect.dispatchEvent(changeEvent);
      provinciaSelect.querySelector('option[value="<?php echo $provincia; ?>"]').selected = true;
      indirizzoSelect.querySelector('option[value="<?php echo $indirizzo; ?>"]').selected = true;
      indirizzoSelect.dispatchEvent(changeEvent);
      //certificazioniLinguisticheSelect.querySelector('option[value="<?php echo $indirizzo; ?>"]').selected = true;
      //certificazioniLinguisticheSelect.dispatchEvent(changeEvent);
      loadCompetenze();
      
    });

    // Event listener per il cambio dell'indirizzo
    indirizzoSelect.addEventListener('change', function() {
        // Carica le competenze correlate all'indirizzo selezionato
        loadCompetenze();
    });

  </script>

</body>

</html>