<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

startSecureSession();
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    renderErrorPage(500, 'Errore di connessione', 'Connessione al database fallita.', './adminStudenti.php', 'Torna alla lista studenti');
}

$isAdd = (($_GET['mode'] ?? '') === 'add') || !isset($_GET['email']);
$editEmail = trim((string)($_GET['email'] ?? ''));

// Valori iniziali (vuoti in creazione)
$email = '';
$emailPersonale = '';
$emailToken = '';
$hasPassword = false;
$nome = '';
$cognome = '';
$regione = 'Lombardia';
$provincia = 'Bergamo';
$dataNascita = '';
$telefono = '';
$indirizzo = '';
$votoUscita = 60;
$lode = 0;
$annoUscita = (string)date('Y');
$mostraEmail = 1;
$mostraTelefono = 1;

$userCerts = [];
$userLangs = [];
$userExps = [];
$userUnis = [];

if (!$isAdd) {
    if ($editEmail === '' || strtolower($editEmail) === 'admin') {
        mysqli_close($conn);
        renderErrorPage(400, 'Account non valido', 'Account studente non valido.', './adminStudenti.php', 'Torna alla lista studenti');
    }

    $stmt = $conn->prepare(
        "SELECT email, emailPersonale, emailToken, password, nome, cognome, regione, provincia,
                dataNascita, telefono, indirizzoScolastico, votoMaturita, lode, annoUscita,
                mostraEmail, mostraTelefono
         FROM studenti
         WHERE email = ? AND email <> 'admin'
         LIMIT 1"
    );
    if (!$stmt) {
        mysqli_close($conn);
        renderErrorPage(500, 'Errore interno', 'Impossibile caricare i dati dello studente.', './adminStudenti.php', 'Torna alla lista studenti');
    }
    $stmt->bind_param('s', $editEmail);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row) {
        mysqli_close($conn);
        renderErrorPage(404, 'Studente non trovato', 'Lo studente richiesto non è presente nel database.', './adminStudenti.php', 'Torna alla lista studenti');
    }

    $email = (string)$row['email'];
    $emailPersonale = (string)($row['emailPersonale'] ?? '');
    $emailToken = (string)($row['emailToken'] ?? '');
    $hasPassword = !empty($row['password']);
    $nome = (string)($row['nome'] ?? '');
    $cognome = (string)($row['cognome'] ?? '');
    $regione = (string)($row['regione'] ?: 'Lombardia');
    $provincia = (string)($row['provincia'] ?: 'Bergamo');
    $dataNascita = (string)($row['dataNascita'] ?? '');
    $telefono = (string)($row['telefono'] ?? '');
    $indirizzo = (string)($row['indirizzoScolastico'] ?? '');
    $votoUscita = (int)($row['votoMaturita'] ?? 60);
    $lode = (int)($row['lode'] ?? 0);
    $annoUscita = (string)($row['annoUscita'] ?? '');
    $mostraEmail = isset($row['mostraEmail']) ? (int)$row['mostraEmail'] : 1;
    $mostraTelefono = isset($row['mostraTelefono']) ? (int)$row['mostraTelefono'] : 1;

    // Certificazioni tecniche possedute
    $certS = $conn->prepare('SELECT nomeCertificazione FROM ha WHERE email = ?');
    $certS->bind_param('s', $email);
    $certS->execute();
    $certR = $certS->get_result();
    while ($certR && ($r = $certR->fetch_assoc())) {
        $userCerts[] = (string)$r['nomeCertificazione'];
    }
    $certS->close();

    // Lingue
    $langS = $conn->prepare('SELECT nomeLingua, livello, certificazioni FROM parla WHERE email = ?');
    $langS->bind_param('s', $email);
    $langS->execute();
    $langR = $langS->get_result();
    while ($langR && ($r = $langR->fetch_assoc())) {
        $userLangs[] = $r;
    }
    $langS->close();

    // Esperienze lavorative
    $expS = $conn->prepare('SELECT nomeAzienda, dataInizio, dataFine, pcto FROM esperienzeLavorative WHERE email = ?');
    $expS->bind_param('s', $email);
    $expS->execute();
    $expR = $expS->get_result();
    while ($expR && ($r = $expR->fetch_assoc())) {
        $userExps[] = $r;
    }
    $expS->close();

    // Percorsi universitari
    $uniS = $conn->prepare('SELECT nomeUniversita, facoltaUniversita, statusUniversita FROM frequenta WHERE email = ?');
    $uniS->bind_param('s', $email);
    $uniS->execute();
    $uniR = $uniS->get_result();
    while ($uniR && ($r = $uniR->fetch_assoc())) {
        $userUnis[] = $r;
    }
    $uniS->close();
}

// Tabelle di lookup caricate una sola volta
$indirizziList = [];
$rInd = mysqli_query($conn, 'SELECT nomeIndirizzo FROM indirizzi ORDER BY nomeIndirizzo ASC');
while ($rInd && ($r = mysqli_fetch_assoc($rInd))) {
    $indirizziList[] = (string)$r['nomeIndirizzo'];
}

$certTecnicheList = [];
$rCt = mysqli_query($conn, 'SELECT nomeCertificazione FROM certificazioniTecniche ORDER BY nomeCertificazione ASC');
while ($rCt && ($r = mysqli_fetch_assoc($rCt))) {
    $certTecnicheList[] = (string)$r['nomeCertificazione'];
}

$lingueList = [];
$rL = mysqli_query($conn, 'SELECT nomeLingua FROM lingue ORDER BY nomeLingua ASC');
while ($rL && ($r = mysqli_fetch_assoc($rL))) {
    $lingueList[] = (string)$r['nomeLingua'];
}

$certLinguaByLang = [];
$rCl = mysqli_query($conn, 'SELECT nomeLingua, nomeCertificazione FROM certificazioniLingua ORDER BY nomeLingua ASC, nomeCertificazione ASC');
while ($rCl && ($r = mysqli_fetch_assoc($rCl))) {
    $certLinguaByLang[$r['nomeLingua']][] = (string)$r['nomeCertificazione'];
}

$universitaList = [];
$rU = mysqli_query($conn, 'SELECT nomeUniversita FROM universita ORDER BY nomeUniversita ASC');
while ($rU && ($r = mysqli_fetch_assoc($rU))) {
    $universitaList[] = (string)$r['nomeUniversita'];
}

mysqli_close($conn);

if ($indirizzo === '' && count($indirizziList) > 0) {
    $indirizzo = $indirizziList[0];
}
if (count($userLangs) === 0) {
    // Nessuna lingua preselezionata di default per evitare di salvare lingue non richieste
    $userLangs[] = ['nomeLingua' => '', 'livello' => 'Intermedio', 'certificazioni' => 'Nessuna'];
}
if (count($userExps) === 0) {
    $userExps[] = ['nomeAzienda' => '', 'dataInizio' => '', 'dataFine' => '', 'pcto' => 1];
}
if (count($userUnis) === 0) {
    $userUnis[] = ['nomeUniversita' => 'Nessuna', 'facoltaUniversita' => '', 'statusUniversita' => 'Laurea in corso'];
}

$regioni = [
    'Abruzzo', 'Basilicata', 'Calabria', 'Campania', 'Emilia Romagna',
    'Friuli Venezia Giulia', 'Lazio', 'Liguria', 'Lombardia', 'Marche',
    'Molise', 'Piemonte', 'Puglia', 'Sardegna', 'Sicilia',
    'Toscana', 'Trentino Alto Adige', 'Umbria', "Valle D'Aosta", 'Veneto',
];
?>

<!doctype html>
<html lang="it">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="../images/logoMajorana.webp" type="image/webp">
  <title>CVMajorana - <?php echo $isAdd ? 'Aggiungi studente' : 'Modifica studente'; ?></title>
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
        <img src="../images/logoMajorana.webp" alt="Logo" id="logoNavBar" width="30" height="30" class="d-inline-block align-text-top" style="cursor: pointer;">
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
            Admin
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="./admin.php">Tabelle admin</a></li>
            <li><a class="dropdown-item" href="./adminStudenti.php">Gestione studenti</a></li>
            <li><a class="dropdown-item" href="./cambiaPassword.php">Cambia password</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="./logout.php">Logout</a></li>
          </ul>
        </div>
        <a class="btn btn-primary" href="../index.html">Home</a>
      </div>
    </div>
  </nav>

  <div class="container">
    <div class="row">
      <div class="col custom-side"></div>
      <form class="col custom-col py-4" id="adminStudenteForm" action="./aggiorna/salvaStudenteAdmin.php" method="POST">
        <?php echo csrfField(); ?>
        <input type="hidden" name="mode" value="<?php echo $isAdd ? 'add' : 'edit'; ?>">
        <input type="hidden" id="originalEmail" name="originalEmail" value="<?php echo e($email); ?>">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
          <h1 class="h3 mb-0"><?php echo $isAdd ? 'Aggiungi studente manualmente' : 'Modifica studente'; ?></h1>
          <div class="d-flex gap-2">
            <?php if (!$isAdd && !$hasPassword): ?>
              <span class="badge text-bg-warning">Password non ancora impostata</span>
            <?php endif; ?>
            <?php if (!$isAdd && $emailToken !== ''): ?>
              <span class="badge text-bg-info">Token email pendente</span>
            <?php endif; ?>
          </div>
        </div>

        <div id="adminFormFeedback" class="alert alert-danger d-none" role="alert"></div>

        <div class="row">
          <h5>Dati di accesso</h5>
          <div class="col-12 col-md-6">
            <div class="py-2">
              <label class="form-label fw-bold" for="emailScolastica">Email scolastica (chiave account) *</label>
              <input type="email" class="form-control" id="emailScolastica" name="emailScolastica" placeholder="nome@majorana.org" value="<?php echo e($email); ?>" required>
              <div class="form-text">Consigliato dominio <code>@majorana.org</code>. <?php echo $isAdd ? 'Account subito attivo senza email di verifica.' : 'Cambiandola si aggiornano automaticamente tutti i dati collegati.'; ?></div>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="py-2">
              <label class="form-label fw-bold" for="emailPersonale">Email di contatto (opzionale)</label>
              <input type="email" class="form-control" id="emailPersonale" name="emailPersonale" placeholder="nome@esempio.com" value="<?php echo e($emailPersonale); ?>">
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-12 col-md-6">
            <div class="py-2">
              <label class="form-label fw-bold" for="password"><?php echo $isAdd ? 'Password iniziale *' : 'Nuova password (lascia vuoto per non cambiare)'; ?></label>
              <div class="input-group">
                <input type="password" class="form-control" id="password" name="password" minlength="8" autocomplete="new-password" <?php echo $isAdd ? 'required' : ''; ?>>
                <button type="button" class="input-group-text" id="togglePasswordBtn" aria-label="Mostra o nascondi password">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash" viewBox="0 0 16 16"><path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/><path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/><path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/></svg>
                </button>
              </div>
              <div class="form-text">Minimo 8 caratteri, senza spazi.</div>
            </div>
          </div>
          <?php if (!$isAdd): ?>
          <div class="col-12 col-md-6 d-flex align-items-center">
            <div class="mt-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="1" id="segnaVerificato" name="segnaVerificato">
                <label class="form-check-label" for="segnaVerificato">
                  Segna email come verificata (azzera eventuale token pendente)
                </label>
              </div>
              <?php if ($emailToken !== '' && ($nome === '' || !$hasPassword)): ?>
                <div class="form-text text-warning-emphasis">Attenzione: questo account ha una registrazione pendente; spuntando questa casella invaliderai il link inviato via email allo studente.</div>
              <?php endif; ?>
            </div>
          </div>
          <?php endif; ?>
        </div>

        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Dati anagrafici</h5>
          <div class="col-12 col-md-6">
            <div class="py-2">
              <label class="form-label fw-bold" for="nome">Nome</label>
              <input type="text" class="form-control" id="nome" name="nome" placeholder="Nome" value="<?php echo e($nome); ?>">
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="py-2">
              <label class="form-label fw-bold" for="cognome">Cognome</label>
              <input type="text" class="form-control" id="cognome" name="cognome" placeholder="Cognome" value="<?php echo e($cognome); ?>">
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="py-2">
              <label class="form-label fw-bold" for="regione">Regione di residenza</label>
              <select id="regione" class="form-select" name="regione">
                <?php foreach ($regioni as $reg): ?>
                  <option value="<?php echo e($reg); ?>" <?php echo $reg === $regione ? 'selected' : ''; ?>><?php echo e($reg); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="py-2">
              <label class="form-label fw-bold" for="provincia">Provincia di residenza</label>
              <select id="provincia" class="form-select" name="provincia"></select>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="py-2">
              <label class="form-label fw-bold" for="dataNascita">Data di nascita</label>
              <input type="date" class="form-control" id="dataNascita" name="dataNascita" value="<?php echo e($dataNascita); ?>">
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="py-2">
              <label class="form-label fw-bold" for="telefono">Telefono</label>
              <input type="text" class="form-control" id="telefono" name="telefono" placeholder="+39" value="<?php echo e($telefono); ?>">
            </div>
          </div>
        </div>

        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Diploma</h5>
          <div class="col-12 col-md-5">
            <div class="py-2">
              <label class="form-label fw-bold" for="indirizzo">Indirizzo</label>
              <select id="indirizzo" class="form-select" name="indirizzo">
                <?php foreach ($indirizziList as $ind): ?>
                  <option value="<?php echo e($ind); ?>" <?php echo $ind === $indirizzo ? 'selected' : ''; ?>><?php echo e($ind); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="col-6 col-md-2">
            <div class="py-2">
              <label class="form-label fw-bold" for="annoUscita">Anno diploma</label>
              <input type="number" class="form-control" id="annoUscita" name="annoUscita" min="1950" max="2100" value="<?php echo e($annoUscita); ?>">
            </div>
          </div>
          <div class="col-6 col-md-5">
            <div class="py-2">
              <div class="row">
                <div class="col-8">
                  <label class="form-label fw-bold" for="votoUscita">Voto del Diploma</label>
                  <div class="row align-items-center">
                    <div class="col-9">
                      <input type="range" class="form-range" name="votoUscita" id="votoUscita" min="60" max="100" step="1" value="<?php echo (int)$votoUscita; ?>">
                    </div>
                    <div class="col-3">
                      <div class="range-value" id="rangeV"><?php echo (int)$votoUscita; ?></div>
                    </div>
                  </div>
                </div>
                <div class="col-4">
                  <label class="form-label fw-bold" for="lode">Lode</label>
                  <div class="form-check">
                    <input class="form-check-input" style="height: 34px; width: 34px;" type="checkbox" value="1" name="lode" id="lode" <?php echo ($lode === 1 && $votoUscita === 100) ? 'checked' : ''; ?> <?php echo $votoUscita < 100 ? 'disabled' : ''; ?>>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Competenze tecniche</h5>
          <div class="col py-2">
            <div id="competenzeContainer"></div>
          </div>
        </div>

        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Certificazioni tecniche</h5>
          <?php
            $half = (int)ceil(count($certTecnicheList) / 2);
            for ($colIdx = 0; $colIdx < 2; $colIdx++):
              $start = $colIdx * $half;
              $slice = array_slice($certTecnicheList, $start, $half);
          ?>
            <div class="col-12 col-md-6 py-2">
              <?php foreach ($slice as $i => $cert): $cid = 'certificazione_' . ($start + $i); ?>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="<?php echo e($cert); ?>" id="<?php echo $cid; ?>" name="certificazione[]" <?php echo in_array($cert, $userCerts, true) ? 'checked' : ''; ?>>
                  <label class="form-check-label" for="<?php echo $cid; ?>"><?php echo e($cert); ?></label>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endfor; ?>
        </div>

        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Competenze linguistiche <span class="text-muted fw-normal small">(opzionali)</span></h5>
          <div class="competenzeLinguisticheContainer">
            <?php foreach ($userLangs as $ul):
              $lName = (string)$ul['nomeLingua'];
              $lLiv = (string)$ul['livello'];
              $lCert = (string)$ul['certificazioni'];
              $opts = $certLinguaByLang[$lName] ?? ['Nessuna', 'Altro'];
              $isAltro = !in_array($lCert, $opts, true);
              $selectedCert = $isAltro ? 'Altro' : $lCert;
            ?>
              <div class="row competenzaLinguistica">
                <div class="row">
                  <div class="col-12 col-md-6 py-2">
                    <label class="form-label fw-bold">Lingua</label>
                    <select class="form-select lingua" name="lingua[]">
                      <option value="" <?php echo $lName === '' ? 'selected' : ''; ?>>-- Nessuna lingua --</option>
                      <?php foreach ($lingueList as $lv): ?>
                        <option value="<?php echo e($lv); ?>" <?php echo $lv === $lName ? 'selected' : ''; ?>><?php echo e($lv); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-12 col-md-6 py-2">
                    <label class="form-label fw-bold">Livello</label>
                    <select class="form-select livello" name="livello[]">
                      <?php foreach (['Principiante', 'Intermedio', 'Avanzato', 'Madrelingua'] as $livOpt): ?>
                        <option value="<?php echo $livOpt; ?>" <?php echo $livOpt === $lLiv ? 'selected' : ''; ?>><?php echo $livOpt; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
                <div class="row">
                  <div class="col-12 col-md-6 py-2">
                    <label class="form-label fw-bold">Certificazioni</label>
                    <select class="form-select certificazioniLingua" name="certificazioniLingua[]" onchange="checkOther(this)">
                      <?php foreach ($opts as $optVal): ?>
                        <option value="<?php echo e($optVal); ?>" <?php echo $optVal === $selectedCert ? 'selected' : ''; ?>><?php echo e($optVal); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-12 col-md-6 py-2">
                    <label class="form-label fw-bold altreCertificazioniLabel" style="display: <?php echo $isAltro ? 'block' : 'none'; ?>;">Altre certificazioni</label>
                    <input type="text" class="form-control altreCertificazioni" name="altraCertificazioneLingua[]" value="<?php echo $isAltro ? e($lCert) : ''; ?>" style="display: <?php echo $isAltro ? 'block' : 'none'; ?>;">
                  </div>
                </div>
                <div class="text-end">
                  <button class="btn btn-danger mt-2 removeCompetenzaBtn" type="button" style="display:none;">-</button>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="text-end">
            <button class="btn btn-success mt-2 addCompetenzaBtn" type="button">+</button>
          </div>
        </div>

        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Esperienze lavorative <span class="text-muted fw-normal small">(opzionali)</span></h5>
          <div id="esperienzaLavorativaContainer">
            <?php foreach ($userExps as $ue): $isPcto = ((int)($ue['pcto'] ?? 0) === 1); ?>
              <div class="row esperienzaLavorativa">
                <div class="col-12 col-md-5 py-2">
                  <label class="form-label fw-bold">Azienda</label>
                  <input type="text" class="form-control azienda" name="azienda[]" placeholder="Azienda (lascia vuoto per ignorare)" value="<?php echo e((string)($ue['nomeAzienda'] ?? '')); ?>">
                </div>
                <div class="col-6 col-md-3 py-2">
                  <label class="form-label fw-bold">Data di inizio</label>
                  <input type="date" class="form-control dataInizio" name="dataInizio[]" value="<?php echo e((string)($ue['dataInizio'] ?? '')); ?>">
                </div>
                <div class="col-6 col-md-3 py-2">
                  <label class="form-label fw-bold">Data di fine</label>
                  <input type="date" class="form-control dataFine" name="dataFine[]" value="<?php echo e((string)($ue['dataFine'] ?? '')); ?>">
                </div>
                <div class="col-12 col-md-1 py-2">
                  <label class="form-label fw-bold">PCTO</label>
                  <div class="form-check">
                    <input type="hidden" class="pctoHidden" name="pcto[]" value="<?php echo $isPcto ? '1' : '0'; ?>">
                    <input class="form-check-input pcto" style="height: 34px; width: 34px;" type="checkbox" value="1" <?php echo $isPcto ? 'checked' : ''; ?>>
                  </div>
                </div>
                <div class="text-end">
                  <button class="btn btn-danger mt-2 removeExperienceBtn" type="button" style="display:none;">-</button>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="text-end">
            <button class="btn btn-success mt-2 addExperienceBtn" type="button">+</button>
          </div>
        </div>

        <hr width="100%" size="7" color="#228B22">

        <div class="row">
          <h5>Percorso di studi universitario</h5>
          <div id="percorsoStudiContainer">
            <?php foreach ($userUnis as $uu):
              $uName = (string)($uu['nomeUniversita'] ?? 'Nessuna');
              $uFac = (string)($uu['facoltaUniversita'] ?? '');
              $uStat = (string)($uu['statusUniversita'] ?? 'Laurea in corso');
            ?>
              <div class="percorsoStudi">
                <div class="row">
                  <div class="col-12 col-md-6 py-2">
                    <label class="form-label fw-bold">Università</label>
                    <select class="form-select universita" name="universita[]">
                      <option value="Nessuna" <?php echo $uName === 'Nessuna' ? 'selected' : ''; ?>>Nessuna</option>
                      <?php foreach ($universitaList as $uv): ?>
                        <option value="<?php echo e($uv); ?>" <?php echo $uv === $uName ? 'selected' : ''; ?>><?php echo e($uv); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-12 col-md-6 py-2">
                    <label class="form-label fw-bold">Facoltà</label>
                    <input type="text" class="form-control facoltaUniversita" name="facoltaUniversita[]" placeholder="Facoltà" value="<?php echo e($uFac); ?>">
                  </div>
                </div>
                <div class="row">
                  <div class="col-12 col-md-6 py-2">
                    <label class="form-label fw-bold">Status</label>
                    <select class="form-select statusUniversita" name="statusUniversita[]">
                      <?php foreach (['Laurea Triennale', 'Laurea Magistrale', 'Laurea in corso'] as $stOpt): ?>
                        <option value="<?php echo $stOpt; ?>" <?php echo $stOpt === $uStat ? 'selected' : ''; ?>><?php echo $stOpt; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
                <div class="text-end">
                  <button class="btn btn-danger mt-2 removePercorsoBtn" type="button" style="display:none;">-</button>
                </div>
              </div>
            <?php endforeach; ?>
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
                <input class="form-check-input" type="checkbox" value="1" id="mostraEmail" name="mostraEmail" <?php echo $mostraEmail === 1 ? 'checked' : ''; ?>>
                <label class="form-check-label" for="mostraEmail">Mostra email di contatto alle aziende</label>
              </div>
              <div class="form-check mt-1">
                <input class="form-check-input" type="checkbox" value="1" id="mostraTelefono" name="mostraTelefono" <?php echo $mostraTelefono === 1 ? 'checked' : ''; ?>>
                <label class="form-check-label" for="mostraTelefono">Mostra numero di telefono alle aziende</label>
              </div>
            </div>
          </div>
        </div>

        <div class="py-3"></div>
        <div class="text-end">
          <a class="btn btn-secondary mt-2" href="./adminStudenti.php">Annulla</a>
          <button class="btn btn-success mt-2" type="submit"><?php echo $isAdd ? 'Crea studente' : 'Salva modifiche'; ?></button>
        </div>
      </form>
      <div class="col custom-side"></div>
    </div>
  </div>

  <script src="../bootstrap/js/bootstrap.bundle.min.js?v=5.3.9"></script>
  <script src="../javascript/linkNavBar.js?v=<?php echo assetVersion('javascript/linkNavBar.js'); ?>"></script>
  <script src="../javascript/cvFormCommon.js?v=<?php echo assetVersion('javascript/cvFormCommon.js'); ?>"></script>
  <script>
    const indirizzoSelect = document.getElementById('indirizzo');
    const savedRegione = <?php echo json_encode($regione, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    const savedProvincia = <?php echo json_encode($provincia, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    const savedIndirizzo = <?php echo json_encode($indirizzo, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    const originalEmailVal = document.getElementById('originalEmail').value;

    function selectOptionByValue(selectEl, value) {
      if (!selectEl) return;
      for (let i = 0; i < selectEl.options.length; i++) {
        if (selectEl.options[i].value === value) {
          selectEl.selectedIndex = i;
          return;
        }
      }
    }

    function loadCompetenze() {
      const indirizzo = indirizzoSelect.value;
      const body = 'indirizzo=' + encodeURIComponent(indirizzo) + '&email=' + encodeURIComponent(originalEmailVal);
      fetch('./getCompetenzeModifica.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
        body: body
      })
        .then(function(res) { return res.text(); })
        .then(function(html) {
          document.getElementById('competenzeContainer').innerHTML = html;
        })
        .catch(function(err) {
          console.error(err);
        });
    }

    initCvFormCommon({
      certificazioniUrl: './getCertificazioniPerLingua.php',
      preserveSelectedCert: true,
      defaultLingua: null,
      onReady: null
    });

    document.addEventListener('DOMContentLoaded', function() {
      selectOptionByValue(regioneSelect, savedRegione);
      regioneSelect.dispatchEvent(new Event('change'));
      selectOptionByValue(provinciaSelect, savedProvincia);
      selectOptionByValue(indirizzoSelect, savedIndirizzo);
      loadCompetenze();
    });

    indirizzoSelect.addEventListener('change', loadCompetenze);

    const eyeSlashIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash" viewBox="0 0 16 16"><path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/><path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/><path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/></svg>';
    const eyeIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/></svg>';

    document.getElementById('togglePasswordBtn').addEventListener('click', function() {
      const pwd = document.getElementById('password');
      const mostra = pwd.type === 'password';
      pwd.type = mostra ? 'text' : 'password';
      this.innerHTML = mostra ? eyeIcon : eyeSlashIcon;
    });

    // Validazione lato client per evitare perdite di dati su errori di compilazione
    const adminForm = document.getElementById('adminStudenteForm');
    const adminFormFeedback = document.getElementById('adminFormFeedback');
    adminForm.addEventListener('submit', function(event) {
      adminFormFeedback.classList.add('d-none');
      let errMsg = '';
      let focusEl = null;

      const emailScolEl = document.getElementById('emailScolastica');
      const emailPersEl = document.getElementById('emailPersonale');
      const pwdEl = document.getElementById('password');
      const emailScolVal = emailScolEl.value.trim().toLowerCase();
      const emailPersVal = emailPersEl.value.trim().toLowerCase();

      if (emailPersVal !== '' && emailPersVal === emailScolVal) {
        errMsg = "L'email di contatto non può essere uguale all'email scolastica.";
        focusEl = emailPersEl;
      } else if (pwdEl.value !== '' && (pwdEl.value.length < 8 || /\s/.test(pwdEl.value))) {
        errMsg = 'La password deve avere almeno 8 caratteri e nessuno spazio.';
        focusEl = pwdEl;
      }

      if (!errMsg) {
        const expRows = adminForm.querySelectorAll('.esperienzaLavorativa');
        for (let i = 0; i < expRows.length; i++) {
          const az = expRows[i].querySelector('.azienda');
          const di = expRows[i].querySelector('.dataInizio');
          const df = expRows[i].querySelector('.dataFine');
          if (az && az.value.trim() === '' && ((di && di.value) || (df && df.value))) {
            errMsg = "Inserisci il nome dell'azienda per ogni esperienza lavorativa con date compilate.";
            focusEl = az;
            break;
          }
          if (di && df && di.value && df.value && di.value > df.value) {
            errMsg = 'La data di inizio di una esperienza lavorativa non può essere successiva alla data di fine.';
            focusEl = di;
            break;
          }
        }
      }

      if (!errMsg) {
        const uniRows = adminForm.querySelectorAll('.percorsoStudi');
        for (let i = 0; i < uniRows.length; i++) {
          const uSel = uniRows[i].querySelector('.universita');
          const facEl = uniRows[i].querySelector('.facoltaUniversita');
          if (uSel && uSel.value !== 'Nessuna' && facEl && facEl.value.trim() === '') {
            errMsg = 'Inserisci la facoltà per ogni università selezionata.';
            focusEl = facEl;
            break;
          }
        }
      }

      if (errMsg) {
        event.preventDefault();
        adminFormFeedback.textContent = errMsg;
        adminFormFeedback.classList.remove('d-none');
        if (focusEl && typeof focusEl.scrollIntoView === 'function') {
          focusEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
          focusEl.focus({ preventScroll: true });
        } else {
          adminFormFeedback.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
      }
    });
  </script>
</body>

</html>
