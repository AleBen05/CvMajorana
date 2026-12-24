<?php
  require_once __DIR__ . '/config.php';
  require_once __DIR__ . '/security.php';

  startSecureSession();
  if (!isset($_SESSION['user'])) {
      header('Location: ../login.php');
      exit;
  }
  if ($_SESSION['user'] === 'admin') {
      header('Location: ./admin.php');
      exit;
  }

  $conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
  if (!$conn) {
      renderErrorPage(500, 'Errore di connessione', 'Connessione al database fallita. Riprova più tardi.', '../index.html', 'Torna alla home');
  }

  $stmt = $conn->prepare('SELECT email, emailPersonale, emailToken, nome, cognome, regione, provincia, dataNascita, telefono, indirizzoScolastico, votoMaturita, lode, mostraEmail, mostraTelefono FROM studenti WHERE email = ? LIMIT 1');
  if (!$stmt) {
      mysqli_close($conn);
      renderErrorPage(500, 'Errore interno', 'Si è verificato un errore interno del server. Riprova più tardi.', '../index.html', 'Torna alla home');
  }
  $stmt->bind_param('s', $_SESSION['user']);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result && $result->num_rows > 0) {
      $row = $result->fetch_assoc();
      $stmt->close();
      $email = $row['email'];
      $emailPersonale = $row['emailPersonale'];
      $emailToken = trim((string)($row['emailToken'] ?? ''));
      $nome = $row['nome'];
      $cognome = $row['cognome'];
      $regione = $row['regione'];
      $provincia = $row['provincia'];
      $dataNascita = $row['dataNascita'];
      $telefono = $row['telefono'];
      $indirizzo = $row['indirizzoScolastico'];
      $votoUscita = ($row['votoMaturita'] !== null && $row['votoMaturita'] !== '') ? (int)$row['votoMaturita'] : 60;
      $lode = (int)($row['lode'] ?? 0);
      $mostraEmail = isset($row['mostraEmail']) ? (int)$row['mostraEmail'] : 1;
      $mostraTelefono = isset($row['mostraTelefono']) ? (int)$row['mostraTelefono'] : 1;
  } else {
      $stmt->close();
      mysqli_close($conn);
      clearUserSession();
      header('Location: ../login.php');
      exit;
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
        <img src="../images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30"
          class="d-inline-block align-text-top" style="cursor: pointer;">
        <span class="fw-bold d-none d-sm-inline">5@ Solutions</span>
        <span class="d-none d-sm-inline"> - </span>
        <span id="home" style="cursor: pointer;">CVMajorana</span>
      </div>
      <div>
        <div class="btn-group" role="group">
          <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
              <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"></path>
              <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"></path>
            </svg>
              <?php echo e($nome); ?>
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="./cambiaPassword.php">Cambia password</a></li>
            <li><a class="dropdown-item" href="./logout.php">Logout</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><button type="button" class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#eliminaAccountModal">Elimina account</button></li>
          </ul>
        </div>
        <!-- <a class="btn btn-primary" href="./logout.php">Logout</a> -->
        <a class="btn btn-primary" href="../index.html">Home</a>
      </div>
    </div>
  </nav>
  <div class="container">


    <div class="row">
      <div class="col custom-side"></div>
      <form class="col custom-col needs-validation" novalidate action="../php/modificaModulo.php" method="POST">
        <?php echo csrfField(); ?>
        <div class="py-3"></div>
        <?php if ($emailToken !== ''): ?>
          <div class="alert alert-warning" role="alert">
            <strong>Email di contatto in attesa di verifica:</strong> controlla la casella <code><?php echo e($emailPersonale); ?></code> (anche spam) e clicca il link di conferma per abilitare l'accesso e il recupero password tramite email personale.
          </div>
        <?php endif; ?>

        <div class="row">
          <h5>Dati di accesso</h5>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Email scolastica</label>
              <input type="email" class="form-control" id="emailScolastica" name="emailScolastica" placeholder="name@majorana.org" value="<?php echo e($email); ?>" required readonly>
              <div class="invalid-feedback" id="emailScolasticaFeedback">L'email personale deve essere diversa da quella scolastica</div>
            </div>
          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Email di contatto</label>
              <input type="email" class="form-control" id="emailPersonale" name="emailPersonale" placeholder="name@example.com" value="<?php echo e($emailPersonale); ?>" required>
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
              <input type="text" class="form-control" id="nome" name="nome" placeholder="Nome" value="<?php echo e($nome); ?>" required>
            </div>

          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Cognome</label>
              <input type="text" class="form-control" id="cognome" name="cognome" placeholder="Cognome" value="<?php echo e($cognome); ?>" required>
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
              <input type="date" class="form-control" id="dataNascita" name="dataNascita" value="<?php echo e($dataNascita); ?>" required>
              <div class="invalid-feedback" id="dataNascitaFeedback">Inserire la data di nascita corretta</div>
            </div>

          </div>
          <div class="col">
            <div class="py-2">
              <label class="form-label" style="font-weight: bold;">Telefono</label>
              <input type="text" class="form-control" id="telefono" name="telefono" placeholder="+39" value="<?php echo e($telefono); ?>">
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
                  <select id="indirizzo" class="form-select" name="indirizzo" required>
                  <?php

                    $sql="SELECT nomeIndirizzo FROM indirizzi ORDER BY nomeIndirizzo ASC";    
                    $result = mysqli_query($conn, $sql);
                    while ($result && ($row = mysqli_fetch_array($result, MYSQLI_ASSOC))) {
                      $indVal = e($row['nomeIndirizzo']);
                      echo "<option value=\"{$indVal}\">{$indVal}</option>";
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
                        <input type="range" class="form-range" name="votoUscita" id="votoUscita" min="60" max="100" step="1" value="<?php echo e($votoUscita); ?>">
                      </div>
                      <div class="col-2">
                        <div class="range-value" id="rangeV"><?php echo e($votoUscita); ?></div>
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
                      $stmtp = $conn->prepare('SELECT nomeCertificazione FROM ha WHERE email = ?');
                      $stmtp->bind_param('s', $email);
                      $stmtp->execute();
                      $resultp = $stmtp->get_result();
                      $certificazioniUtente = [];
                      while ($rowp = $resultp->fetch_assoc()) {
                          $certificazioniUtente[] = $rowp['nomeCertificazione'];
                      }
                      $stmtp->close();
                      
                      $sql = "SELECT nomeCertificazione FROM certificazioniTecniche ORDER BY nomeCertificazione ASC";    
                      $result = mysqli_query($conn, $sql);
                      $tutteCertificazioni = [];
                      if ($result) {
                          while ($row = mysqli_fetch_assoc($result)) {
                              $tutteCertificazioni[] = (string)$row['nomeCertificazione'];
                          }
                          mysqli_free_result($result);
                      }
                      $totalCert = count($tutteCertificazioni);
                      $riga = (int)ceil($totalCert / 2);

                      for ($id = 0; $id < $riga; $id++) {
                          $certRaw = $tutteCertificazioni[$id];
                          $cert = e($certRaw);
                          $checked = in_array($certRaw, $certificazioniUtente, true) ? ' checked' : '';
                          echo "<div class=\"form-check\">";
                          echo "<input class=\"form-check-input\" type=\"checkbox\" value=\"{$cert}\" id=\"certificazione$id\" name=\"certificazione[]\"{$checked}>";
                          echo "<label class=\"form-check-label\" for=\"certificazione$id\">{$cert}</label>";
                          echo "</div>";
                      }
                      
                  ?>
              </div>
            </div>

          </div>
          <div class="col">
            <div class="py-2">
              <?php
                for ($id = $riga; $id < $totalCert; $id++) {
                    $certRaw = $tutteCertificazioni[$id];
                    $cert = e($certRaw);
                    $checked = in_array($certRaw, $certificazioniUtente, true) ? ' checked' : '';
                    echo "<div class=\"form-check\">";
                    echo "<input class=\"form-check-input\" type=\"checkbox\" value=\"{$cert}\" id=\"certificazione$id\" name=\"certificazione[]\"{$checked}>";
                    echo "<label class=\"form-check-label\" for=\"certificazione$id\">{$cert}</label>";
                    echo "</div>";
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
            $lingueDisponibili = [];
            $resLingue = mysqli_query($conn, 'SELECT nomeLingua FROM lingue ORDER BY nomeLingua ASC');
            if ($resLingue) {
              while ($rowl = mysqli_fetch_assoc($resLingue)) {
                $lingueDisponibili[] = $rowl['nomeLingua'];
              }
              mysqli_free_result($resLingue);
            }

            // Carica le certificazioni ufficiali per lingua così da precompilare "Altre certificazioni" solo se personalizzata
            $certLinguaNote = [];
            $resCertLingua = mysqli_query($conn, 'SELECT nomeLingua, nomeCertificazione FROM certificazioniLingua');
            if ($resCertLingua) {
              while ($rowCl = mysqli_fetch_assoc($resCertLingua)) {
                $certLinguaNote[$rowCl['nomeLingua']][] = $rowCl['nomeCertificazione'];
              }
              mysqli_free_result($resCertLingua);
            }

            $stmt = $conn->prepare('SELECT * FROM parla WHERE email = ?');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc())
              {
                $certLinguaRaw = (string)$row['certificazioni'];
                $certLinguaEsc = e($certLinguaRaw);
                $certsForLang = $certLinguaNote[$row['nomeLingua']] ?? ['Nessuna', 'Altro'];
                $isCustomCert = ($certLinguaRaw !== '' && !in_array($certLinguaRaw, $certsForLang, true));
                $altreCertValEsc = $isCustomCert ? $certLinguaEsc : '';
                echo "
                  <div class=\"row competenzaLinguistica\">
                    <div class=\"row\">
                      <div class=\"col\">
                        <div class=\"py-2\">
                          <label class=\"form-label\" style=\"font-weight: bold;\">Lingua</label>
                          <div>
                            <select class=\"form-select lingua\" name=\"lingua[]\">";
                              foreach ($lingueDisponibili as $linguaRaw) {
                                $linguaEsc = e($linguaRaw);
                                $selected = ($row['nomeLingua'] === $linguaRaw) ? 'selected' : '';
                                echo "<option value=\"{$linguaEsc}\" {$selected}>{$linguaEsc}</option>";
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
                              <option value=\"Principiante\" " . ($row['livello'] === 'Principiante' ? 'selected' : '') . ">Principiante</option>
                              <option value=\"Intermedio\" " . ($row['livello'] === 'Intermedio' ? 'selected' : '') . ">Intermedio</option>
                              <option value=\"Avanzato\" " . ($row['livello'] === 'Avanzato' ? 'selected' : '') . ">Avanzato</option>
                              <option value=\"Madrelingua\" " . ($row['livello'] === 'Madrelingua' ? 'selected' : '') . ">Madrelingua</option>
                            </select>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class=\"row\">
                      <div class=\"col\">
                        <div class=\"py-2\">
                          <label class=\"form-label\" style=\"font-weight: bold;\">Certificazioni</label>
                          <div>
                            <select class=\"form-select certificazioniLingua\" name=\"certificazioniLingua[]\" onchange=\"checkOther(this)\" required>";
                              echo "<option value=\"{$certLinguaEsc}\" selected>{$certLinguaEsc}</option>";
                echo "
                              
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class=\"col\">
                        <div class=\"py-2\">
                          <label class=\"form-label altreCertificazioniLabel\" style=\"font-weight: bold; display: none;\">Altre certificazioni</label>
                          <input type=\"text\" class=\"form-control altreCertificazioni\" name=\"altraCertificazioneLingua[]\" value=\"{$altreCertValEsc}\" style=\"display: none;\">
                        </div>
                      </div>
                    </div>
                    <div class=\"text-end\">
                      <button class=\"btn btn-danger mt-2 removeCompetenzaBtn\" type=\"button\" style=\"display:none;\">-</button>
                    </div>
                  </div>
                ";
              }
            } else {
              echo "
                <div class=\"row competenzaLinguistica\">
                  <div class=\"row\">
                    <div class=\"col\">
                      <div class=\"py-2\">
                        <label class=\"form-label\" style=\"font-weight: bold;\">Lingua</label>
                        <div>
                          <select class=\"form-select lingua\" name=\"lingua[]\">";
                            foreach ($lingueDisponibili as $linguaRaw) {
                              $linguaEsc = e($linguaRaw);
                              $selected = ($linguaRaw === 'Inglese') ? 'selected' : '';
                              echo "<option value=\"{$linguaEsc}\" {$selected}>{$linguaEsc}</option>";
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
                            <option value=\"Principiante\">Principiante</option>
                            <option value=\"Intermedio\">Intermedio</option>
                            <option value=\"Avanzato\">Avanzato</option>
                            <option value=\"Madrelingua\" selected>Madrelingua</option>
                          </select>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class=\"row\">
                    <div class=\"col\">
                      <div class=\"py-2\">
                        <label class=\"form-label\" style=\"font-weight: bold;\">Certificazioni</label>
                        <div>
                          <select class=\"form-select certificazioniLingua\" name=\"certificazioniLingua[]\" onchange=\"checkOther(this)\" required>
                            <option value=\"Nessuna\" selected>Nessuna</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class=\"col\">
                      <div class=\"py-2\">
                        <label class=\"form-label altreCertificazioniLabel\" style=\"font-weight: bold; display: none;\">Altre certificazioni</label>
                        <input type=\"text\" class=\"form-control altreCertificazioni\" name=\"altraCertificazioneLingua[]\" style=\"display: none;\">
                      </div>
                    </div>
                  </div>
                  <div class=\"text-end\">
                    <button class=\"btn btn-danger mt-2 removeCompetenzaBtn\" type=\"button\" style=\"display:none;\">-</button>
                  </div>
                </div>
              ";
            }
            $stmt->close();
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
              $stmt = $conn->prepare('SELECT * FROM esperienzeLavorative WHERE email = ?');
              $stmt->bind_param('s', $email);
              $stmt->execute();
              $result = $stmt->get_result();

              if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc())
                {
                  $azEsc = e($row['nomeAzienda']);
                  $diEsc = e($row['dataInizio']);
                  $dfEsc = e($row['dataFine']);
                  $isPcto = ((int)$row['pcto'] === 1);
                  $pctoChecked = $isPcto ? 'checked' : '';
                  $pctoVal = $isPcto ? '1' : '0';
                  echo "<div class=\"row esperienzaLavorativa\">
                          <div class=\"col\">
                            <div class=\"py-2\">
                              <label class=\"form-label\" style=\"font-weight: bold;\">Azienda</label>
                              <input type=\"text\" class=\"form-control azienda\" name=\"azienda[]\" placeholder=\"Azienda\" required
                                value=\"{$azEsc}\">
                            </div>
                          </div>

                          <div class=\"col\">
                            <div class=\"py-2\">
                              <label class=\"form-label\" style=\"font-weight: bold;\">Data di inizio</label>
                              <input type=\"date\" class=\"form-control dataInizio\" name=\"dataInizio[]\" required
                                value=\"{$diEsc}\">
                                <div class=\"invalid-feedback dataFeedback\">La data di inizio non può essere successiva alla data di fine.</div>
                            </div>
                          </div>

                          <div class=\"col\">
                            <div class=\"py-2\">
                              <label class=\"form-label\" style=\"font-weight: bold;\">Data di fine</label>
                              <input type=\"date\" class=\"form-control dataFine\" name=\"dataFine[]\" required
                                value=\"{$dfEsc}\">
                            </div>
                          </div>
                          
                          <div class=\"col\">
                            <div class=\"py-2\">
                              <label class=\"form-label\" style=\"font-weight: bold;\">PCTO</label>
                              <div class=\"form-check\">
                                <input type=\"hidden\" class=\"pctoHidden\" name=\"pcto[]\" value=\"{$pctoVal}\">
                                <input class=\"form-check-input pcto\" style=\"height: 34px; width: 34px;\" type=\"checkbox\" value=\"1\" {$pctoChecked}>
                              </div>
                            </div>
                          </div>
                          <div class=\"text-end\">
                            <button class=\"btn btn-danger mt-2 removeExperienceBtn\" type=\"button\" style=\"display: none;\">-</button>
                          </div>
                        </div>
                  ";
                  
                }
              } else {
                echo "<div class=\"row esperienzaLavorativa\">
                        <div class=\"col\">
                          <div class=\"py-2\">
                            <label class=\"form-label\" style=\"font-weight: bold;\">Azienda</label>
                            <input type=\"text\" class=\"form-control azienda\" name=\"azienda[]\" placeholder=\"Azienda\" required>
                          </div>
                        </div>
                        <div class=\"col\">
                          <div class=\"py-2\">
                            <label class=\"form-label\" style=\"font-weight: bold;\">Data di inizio</label>
                            <input type=\"date\" class=\"form-control dataInizio\" name=\"dataInizio[]\" required>
                            <div class=\"invalid-feedback dataFeedback\">La data di inizio non può essere successiva alla data di fine.</div>
                          </div>
                        </div>
                        <div class=\"col\">
                          <div class=\"py-2\">
                            <label class=\"form-label\" style=\"font-weight: bold;\">Data di fine</label>
                            <input type=\"date\" class=\"form-control dataFine\" name=\"dataFine[]\" required>
                          </div>
                        </div>
                        <div class=\"col\">
                          <div class=\"py-2\">
                            <label class=\"form-label\" style=\"font-weight: bold;\">PCTO</label>
                            <div class=\"form-check\">
                              <input type=\"hidden\" class=\"pctoHidden\" name=\"pcto[]\" value=\"1\">
                              <input class=\"form-check-input pcto\" style=\"height: 34px; width: 34px;\" type=\"checkbox\" value=\"1\" checked>
                            </div>
                          </div>
                        </div>
                        <div class=\"text-end\">
                          <button class=\"btn btn-danger mt-2 removeExperienceBtn\" type=\"button\" style=\"display: none;\">-</button>
                        </div>
                      </div>";
              }
              $stmt->close();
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
            $universitaDisponibili = [];
            $resUniAll = mysqli_query($conn, 'SELECT nomeUniversita FROM universita ORDER BY nomeUniversita ASC');
            if ($resUniAll) {
              while ($rowUniAll = mysqli_fetch_assoc($resUniAll)) {
                $universitaDisponibili[] = $rowUniAll['nomeUniversita'];
              }
              mysqli_free_result($resUniAll);
            }

            $stmt = $conn->prepare('SELECT * FROM frequenta WHERE email = ?');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0)
              while ($row = $result->fetch_assoc())
              {
                $facEsc = e($row['facoltaUniversita']);
                echo "<div class=\"percorsoStudi\">
                        <div class=\"row\">
                          <div class=\"col\">
                            <div class=\"py-2\">
                              <label class=\"form-label\" style=\"font-weight: bold;\">Università</label>
                              <select class=\"form-select universita\" name=\"universita[]\" required>
                                <option value=\"Nessuna\">Nessuna</option>";
                                foreach ($universitaDisponibili as $uniRaw) {
                                  $uniEsc = e($uniRaw);
                                  $selected = ($row['nomeUniversita'] === $uniRaw) ? 'selected' : '';
                                  echo "<option value=\"{$uniEsc}\" {$selected}>{$uniEsc}</option>";
                                }
                                echo "
                              </select>
                            </div>
                          </div>
                          <div class=\"col\">
                            <div class=\"py-2\">
                              <label class=\"form-label\" style=\"font-weight: bold;\">Facoltà</label>
                              <input type=\"text\" class=\"form-control facoltaUniversita\" name=\"facoltaUniversita[]\" placeholder=\"Facoltà\" required
                                value=\"{$facEsc}\">
                            </div>
                          </div>
                        </div>
                
                        <div class=\"row\">
                          <div class=\"col\">
                            <div class=\"py-2\">
                              <label class=\"form-label\" style=\"font-weight: bold;\">Status</label>
                              <select class=\"form-select statusUniversita\" name=\"statusUniversita[]\" required>
                                <option value=\"Laurea Triennale\" " . ($row['statusUniversita'] === 'Laurea Triennale' ? 'selected' : '') . ">Laurea Triennale</option>
                                <option value=\"Laurea Magistrale\" " . ($row['statusUniversita'] === 'Laurea Magistrale' ? 'selected' : '') . ">Laurea Magistrale</option>
                                <option value=\"Laurea in corso\" " . ($row['statusUniversita'] === 'Laurea in corso' ? 'selected' : '') . ">Laurea in corso</option>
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
                              foreach ($universitaDisponibili as $uniRaw) {
                                $uniEsc = e($uniRaw);
                                echo "<option value=\"{$uniEsc}\">{$uniEsc}</option>";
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
            $stmt->close();
          ?>
          </div>
          <div class="text-end">
            <button class="btn btn-success mt-2 addPercorsoBtn" type="button">+</button>
          </div>
        </div>


        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Visibilità contatti per le aziende</h5>
          <div class="col">
            <div class="border rounded p-3 bg-light">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="1" id="mostraEmail" name="mostraEmail" <?php echo ($mostraEmail === 1) ? 'checked' : ''; ?>>
                <label class="form-check-label" for="mostraEmail">
                  Mostra la mia email di contatto alle aziende
                </label>
              </div>
              <div class="form-check mt-1">
                <input class="form-check-input" type="checkbox" value="1" id="mostraTelefono" name="mostraTelefono" <?php echo ($mostraTelefono === 1) ? 'checked' : ''; ?>>
                <label class="form-check-label" for="mostraTelefono">
                  Mostra il mio numero di telefono alle aziende
                </label>
              </div>
            </div>
          </div>
        </div>

        <div class="py-3"></div>
        <div id="salvaFeedback" class="alert alert-danger d-none" role="alert"></div>
        <div class="text-end">
          <input class="btn btn-danger mt-2" type="button" onclick="window.location.href = window.location.href;" id="annulla" value="Annulla">
          <input class="btn btn-success mt-2" type="submit" id="registrati" value="Salva">
        </div>
        <div class="py-3"></div>

      </form>
      
      <div class="col custom-side"></div>
    </div>

  </div>

  <!-- Modale di conferma eliminazione account -->
  <div class="modal fade" id="eliminaAccountModal" tabindex="-1" aria-labelledby="eliminaAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" id="eliminaAccountForm">
        <?php echo csrfField(); ?>
        <div class="modal-header">
          <h5 class="modal-title text-danger" id="eliminaAccountModalLabel">Elimina account e CV</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
        </div>
        <div class="modal-body">
          <p class="mb-3">
            Questa operazione è <strong>irreversibile</strong>: il tuo account, il tuo CV e tutti i dati collegati verranno eliminati definitivamente.
          </p>
          <div id="eliminaAccountFeedback" class="alert alert-danger d-none" role="alert"></div>
          <div>
            <label for="confermaPasswordElimina" class="form-label fw-bold">Inserisci la tua password per confermare</label>
            <input type="password" class="form-control" id="confermaPasswordElimina" name="password" required autocomplete="current-password">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
          <button type="submit" class="btn btn-danger" id="confermaEliminaAccountBtn">Elimina definitivamente</button>
        </div>
      </form>
    </div>
  </div>
  <script src="../bootstrap/js/bootstrap.bundle.min.js?v=5.3.9"></script>
  <script src="../javascript/linkNavBar.js?v=<?php echo assetVersion('javascript/linkNavBar.js'); ?>"></script>
  <script src="../javascript/cvFormCommon.js?v=<?php echo assetVersion('javascript/cvFormCommon.js'); ?>"></script>
  <script src="../javascript/precomp.js?v=<?php echo assetVersion('javascript/precomp.js'); ?>"></script>
  <script src="../javascript/modificaFormsValidation.js?v=<?php echo assetVersion('javascript/modificaFormsValidation.js'); ?>"></script>
  <script>
    const indirizzoSelect = document.getElementById('indirizzo');
    const savedRegione = <?php echo json_encode((string)$regione, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    const savedProvincia = <?php echo json_encode((string)$provincia, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    const savedIndirizzo = <?php echo json_encode((string)$indirizzo, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

    function selectOptionByValue(selectEl, value) {
      if (!selectEl) return;
      for (let i = 0; i < selectEl.options.length; i++) {
        if (selectEl.options[i].value === value) {
          selectEl.selectedIndex = i;
          return;
        }
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      const changeEvent = new Event('change');
      selectOptionByValue(regioneSelect, savedRegione);
      regioneSelect.dispatchEvent(changeEvent);
      selectOptionByValue(provinciaSelect, savedProvincia);
      selectOptionByValue(indirizzoSelect, savedIndirizzo);
      loadCompetenze();
    });

    // Event listener per il cambio dell'indirizzo
    indirizzoSelect.addEventListener('change', function() {
        // Carica le competenze correlate all'indirizzo selezionato
        loadCompetenze();
    });

    // Gestione eliminazione account dalla modale di conferma
    const eliminaAccountForm = document.getElementById('eliminaAccountForm');
    const eliminaAccountFeedback = document.getElementById('eliminaAccountFeedback');
    const confermaEliminaAccountBtn = document.getElementById('confermaEliminaAccountBtn');
    const confermaPasswordElimina = document.getElementById('confermaPasswordElimina');

    document.getElementById('eliminaAccountModal').addEventListener('shown.bs.modal', function() {
      eliminaAccountFeedback.classList.add('d-none');
      confermaPasswordElimina.value = '';
      confermaPasswordElimina.focus();
    });

    eliminaAccountForm.addEventListener('submit', function(event) {
      event.preventDefault();
      eliminaAccountFeedback.classList.add('d-none');
      confermaEliminaAccountBtn.disabled = true;

      const formData = new URLSearchParams(new FormData(eliminaAccountForm));
      fetch('./eliminaAccount.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
        body: formData.toString()
      })
        .then(function(res) { return res.json(); })
        .then(function(data) {
          if (data.success) {
            window.location.href = data.redirectUrl || '../index.html';
          } else {
            eliminaAccountFeedback.textContent = data.message || "Impossibile eliminare l'account.";
            eliminaAccountFeedback.classList.remove('d-none');
            confermaEliminaAccountBtn.disabled = false;
          }
        })
        .catch(function() {
          eliminaAccountFeedback.textContent = "Errore durante l'invio della richiesta. Riprova più tardi.";
          eliminaAccountFeedback.classList.remove('d-none');
          confermaEliminaAccountBtn.disabled = false;
        });
    });

  </script>

</body>

</html>
<?php mysqli_close($conn); ?>