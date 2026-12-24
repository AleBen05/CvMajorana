<?php
require_once __DIR__ . '/php/config.php';
require_once __DIR__ . '/php/security.php';

startSecureSession();

$emailToken = trim((string)($_GET['token'] ?? ''));

if ($emailToken === '') {
    header('Location: ./registration.html');
    exit;
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    http_response_code(500);
    exit('Connessione al database fallita.');
}

$stmt = $conn->prepare(
    'SELECT email
     FROM studenti
     WHERE emailToken = ?
       AND nome IS NULL
       AND password IS NULL
       AND emailTokenExpiresAt IS NOT NULL
       AND emailTokenExpiresAt > NOW()
     LIMIT 1'
);
if (!$stmt) {
    mysqli_close($conn);
    http_response_code(500);
    exit('Errore interno del server.');
}
$stmt->bind_param('s', $emailToken);
$stmt->execute();
$result = $stmt->get_result();
$row = $result ? $result->fetch_assoc() : null;
$stmt->close();

if (!$row) {
    mysqli_close($conn);
    header('Location: ./registration.html');
    exit;
}

$email = $row['email'];
?>


<!doctype html>
<html lang="it">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="./images/logoMajorana.webp" type="image/webp">
  <title>CVMajorana</title>
  <link href="./bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      min-width: 365px;
    }

    .custom-col {
      flex: 0 0 auto;
      width: 1400px;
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
        <img src="./images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30"
          class="d-inline-block align-text-top" style="cursor: pointer;">
        <span class="font-weight-bold d-none d-sm-inline" id="5@Solution" style="font-weight: bold; cursor: pointer;">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span class="" id="home" style="cursor: pointer;">CVMajorana</span>
      </div>
      <a class="btn btn-primary" href="./index.html">Home</a>
    </div>
  </nav>
  <div class="container">


    <div class="row">
      <div class="col custom-side"></div>
      <form class="col custom-col needs-validation" novalidate action="./php/salvaModulo.php" method="POST">
        <?php echo csrfField(); ?>
        <input type="hidden" name="token" value="<?php echo e($emailToken); ?>">
        <div class="py-3"></div>

        <div class="row">
          <h5>Dati di accesso</h5>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Email scolastica</label>
              <input type="email" class="form-control" id="emailScolastica" name="emailScolastica" placeholder="name@majorana.org" value="<?php echo e($email); ?>" required readonly>

            </div>
          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Email di contatto</label>
              <input type="email" class="form-control" id="emailPersonale" name="emailPersonale" placeholder="name@example.com" required>
              <div id="emailPersonaleFeedback" class="invalid-feedback">
                Inserisci un'email di contatto valida e diversa da quella scolastica.
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Password</label>
              <input type="password" class="form-control" id="password" name="password" aria-describedby="passwordHelpBlock" required>
              <div id="passwordFeedback" class="invalid-feedback">
                La password deve avere almeno 8 caratteri, una maiuscola, un numero, un carattere speciale e nessuno spazio.
              </div>
              <div id="passwordHelpBlock" class="form-text">
                La password deve essere di almeno 8 caratteri, contenere almeno un numero, una lettera maiuscola e un
                carattere speciale. Non deve contenere spazi o emoji.
              </div>
            </div>
          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Conferma password</label>
              <input type="password" class="form-control" id="confermaPassword" aria-describedby="confermaPasswordHelpBlock" required>
              <div id="confermaPasswordFeedback" class="invalid-feedback">
                I valori dei campi password non corrispondono.
              </div>
              <div id="confermaPasswordHelpBlock" class="form-text">
                Reinserisci la stessa password per conferma.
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
              <div id="dataNascitaFeedback" class="invalid-feedback">
                Lo studente deve avere almeno 16 anni.
              </div>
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
                    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                      $val = e($row['nomeIndirizzo']);
                      echo "<option value=\"{$val}\">{$val}</option>";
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
                      $totalCert = $result ? mysqli_num_rows($result) : 0;
                      $riga = (int)ceil($totalCert / 2);
                      $cont = 1;
                      $id = 0;

                      if ($result && $totalCert > 0) {
                          while (($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) && ($cont <= $riga)) {
                              $cert = e($row['nomeCertificazione']);
                              echo "<div class=\"form-check\">";
                              echo "<input class=\"form-check-input\" type=\"checkbox\" value=\"{$cert}\" id=\"certificazione$id\" name=\"certificazione[]\">";
                              echo "<label class=\"form-check-label\" for=\"certificazione$id\">{$cert}</label>";
                              echo "</div>";
                              $cont++;
                              $id++;
                          }
                      }
                      
                  ?>
              </div>
            </div>

          </div>
          <div class="col">
            <div class="py-2">
              <?php
                if ($result && $totalCert > $riga) {
                    mysqli_data_seek($result, $riga);
                    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                        $cert = e($row['nomeCertificazione']);
                        echo "<div class=\"form-check\">";
                        echo "<input class=\"form-check-input\" type=\"checkbox\" value=\"{$cert}\" id=\"certificazione$id\" name=\"certificazione[]\">";
                        echo "<label class=\"form-check-label\" for=\"certificazione$id\">{$cert}</label>";
                        echo "</div>";
                        $id++;
                    }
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
                    <label class="form-label" style="font-weight: bold;">Lingua</label>
                    <div>
                      <select class="form-select lingua" name="lingua[]">

                        <!-- Opzioni verranno caricate dinamicamente tramite PHP -->
                        <?php
                          $sql = "SELECT nomeLingua FROM lingue";    
                          $result = mysqli_query($conn, $sql);
                          while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                            $linguaVal = e($row['nomeLingua']);
                            echo "<option value=\"{$linguaVal}\">{$linguaVal}</option>";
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
                        <option value="Madrelingua" selected>Madrelingua</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col">
                  <div class="py-2">
                    <label class="form-label" style="font-weight: bold;">Certificazioni</label>
                    <div>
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
                  <div class="invalid-feedback dataFeedback">
                    La data di inizio non può essere successiva alla data di fine.
                  </div>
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
                    <input type="hidden" class="pctoHidden" name="pcto[]" value="1">
                    <input class="form-check-input pcto" style="height: 34px; width: 34px;" type="checkbox" value="1" checked>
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
                          while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                            $uniVal = e($row['nomeUniversita']);
                            echo "<option value=\"{$uniVal}\">{$uniVal}</option>";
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


        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <div class="col">
            <div class="border rounded p-3 bg-light">
              <h6 class="fw-bold mb-2">Informativa e consenso alla pubblicazione del CV</h6>
              <p class="small text-muted mb-2">
                I dati inseriti in questo modulo (dati anagrafici, recapiti, percorso scolastico, competenze,
                certificazioni, lingue, esperienze lavorative/PCTO e percorso universitario) saranno pubblicati
                nell'area di consultazione di CVMajorana, accessibile alle aziende e ai visitatori del sito.
                Potrai modificare i tuoi dati in qualsiasi momento dalla tua area personale.
              </p>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="1" id="consensoPrivacy" name="consensoPrivacy" required>
                <label class="form-check-label" for="consensoPrivacy">
                  Ho letto l'informativa e acconsento alla pubblicazione del mio CV su CVMajorana.
                </label>
                <div class="invalid-feedback">
                  È necessario accettare il consenso per completare la registrazione.
                </div>
              </div>
              <hr class="my-3">
              <div class="small fw-semibold mb-1">Visibilità dei recapiti per le aziende</div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="1" id="mostraEmail" name="mostraEmail" checked>
                <label class="form-check-label" for="mostraEmail">
                  Mostra la mia email di contatto alle aziende
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="1" id="mostraTelefono" name="mostraTelefono" checked>
                <label class="form-check-label" for="mostraTelefono">
                  Mostra il mio numero di telefono alle aziende
                </label>
              </div>
            </div>
          </div>
        </div>

        <div class="py-3"></div>
        <div class="text-end">
          <input class="btn btn-danger mt-2" type="button" onclick="window.location.href='./index.html';" id="annulla" value="Annulla">
          <input class="btn btn-success mt-2" type="submit" id="registrati" value="Salva">
        </div>
        <div class="py-3"></div>

      </form>
      
      <div class="col custom-side"></div>
    </div>

  </div>
  <script src="./bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="./javascript/linkNavBar.js"></script>
  <script src="./javascript/cvFormCommon.js"></script>
  <script src="./javascript/module.js"></script>
  <script src="./javascript/formsValidation.js"></script>
</body>

</html>
<?php mysqli_close($conn); ?>