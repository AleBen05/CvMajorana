<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

$ownConnection = false;
if (!isset($conn, $email) || !($conn instanceof mysqli) || !is_string($email)) {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        http_response_code(405);
        exit('Metodo non consentito.');
    }

    $email = trim((string)($_POST['email'] ?? ''));
    if ($email === '') {
        $json = json_decode(file_get_contents('php://input') ?: '', true);
        if (is_array($json)) {
            $email = trim((string)($json['email'] ?? ''));
        }
    }

    if ($email === '' || strtolower($email) === 'admin') {
        http_response_code(400);
        exit('Richiesta non valida.');
    }

    $conn = openDbConnection($dbhost, $dbuser, $dbpwd, $dbname);
    if (!$conn) {
        http_response_code(500);
        exit('Connessione al database fallita.');
    }
    $ownConnection = true;
}

$studentStmt = $conn->prepare('SELECT emailPersonale, nome, cognome, regione, provincia, dataNascita, telefono, indirizzoScolastico, votoMaturita, lode, annoUscita, mostraEmail, mostraTelefono FROM studenti WHERE email = ? AND nome IS NOT NULL LIMIT 1');
if (!$studentStmt) {
    // Fallback compatibile prima dell'aggiunta delle colonne mostraEmail/mostraTelefono
    $studentStmt = $conn->prepare('SELECT emailPersonale, nome, cognome, regione, provincia, dataNascita, telefono, indirizzoScolastico, votoMaturita, lode, annoUscita FROM studenti WHERE email = ? AND nome IS NOT NULL LIMIT 1');
}
if (!$studentStmt) {
    if ($ownConnection) {
        mysqli_close($conn);
    }
    http_response_code(500);
    exit;
}
$studentStmt->bind_param('s', $email);
$studentStmt->execute();
$studentRes = $studentStmt->get_result();

if ($studentRes && $studentRes->num_rows > 0) {
    $row = $studentRes->fetch_assoc();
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
    $annoUscita = $row['annoUscita'];
    $mostraEmail = isset($row['mostraEmail']) ? (int)$row['mostraEmail'] : 1;
    $mostraTelefono = isset($row['mostraTelefono']) ? (int)$row['mostraTelefono'] : 1;
    $studentStmt->close();
} else {
    $studentStmt->close();
    if ($ownConnection) {
        mysqli_close($conn);
    }
    http_response_code(404);
    exit('Studente non trovato.');
}
?>

<div class="container-fluid">

	<div class="row">
		<h5>Dati anagrafici</h5>
		<div class="col">
			<div class="py-2">
				<label class="form-label" style="font-weight: bold;">Nome</label>
				<input type="text" class="form-control" name="nome" placeholder="Nome" value="<?php echo e($nome); ?>" readonly>
			</div>
		</div>
		<div class="col">
			<div class="py-2">
				<label class="form-label" style="font-weight: bold;">Cognome</label>
				<input type="text" class="form-control" name="cognome" placeholder="Cognome" value="<?php echo e($cognome); ?>" readonly>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col">
			<div class="py-2">
				<label class="form-label" style="font-weight: bold;">Regione di residenza</label>
				<input type="text" class="form-control" name="regione" placeholder="Regione" value="<?php echo e($regione); ?>" readonly>
			</div>
		</div>

		<div class="col">
			<div class="py-2">
				<label class="form-label" style="font-weight: bold;">Provincia di residenza</label>
				<input type="text" class="form-control" name="provincia" placeholder="Provincia" value="<?php echo e($provincia); ?>" readonly>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col">
			<div class="py-2">
				<label class="form-label" style="font-weight: bold;">Data di nascita</label>
				<input type="date" class="form-control" name="dataNascita" value="<?php echo e($dataNascita); ?>" readonly>
			</div>
		</div>
		<?php if ($mostraTelefono === 1): ?>
		<div class="col">
			<div class="py-2">
				<label class="form-label" style="font-weight: bold;">Telefono</label>
				<input type="text" class="form-control" name="telefono" placeholder="Non indicato" value="<?php echo e($telefono); ?>" readonly>
			</div>
		</div>
		<?php else: ?>
		<div class="col"></div>
		<?php endif; ?>
	</div>

	<?php if ($mostraEmail === 1 && !empty($emailPersonale)): ?>
	<div class="row">
		<div class="col">
			<div class="py-2">
				<label class="form-label" style="font-weight: bold;">Email di contatto</label>
				<input type="email" class="form-control" name="emailPersonale" value="<?php echo e($emailPersonale); ?>" readonly>
			</div>
		</div>
		<div class="col"></div>
	</div>
	<?php endif; ?>

	<hr width="100%" size="7" color="#228B22">

	<div class="row">
		<h5>Diploma</h5>
		<div class="col">
			<div class="py-2">
				<label class="form-label" style="font-weight: bold;">Indirizzo</label>
				<input type="text" class="form-control" name="indirizzo" placeholder="Indirizzo" value="<?php echo e($indirizzo); ?>" readonly>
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
									<input type="range" class="form-range" name="votoUscita" min="60" max="100" step="1" value="<?php echo e($votoUscita); ?>" disabled>
								</div>
								<div class="col-2">
									<div class="range-value">
										<?php echo e($votoUscita); ?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-2">
						<label class="form-label" style="font-weight: bold;">Lode</label>
						<div class="form-check">
							<input class="form-check-input" style="height: 34px; width: 34px; opacity: 1;" type="checkbox" value="1" name="lode" <?php if ((int)$lode === 1) echo 'checked '; ?>disabled>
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
			<?php
				$compStmt = $conn->prepare('SELECT descrizioneCompetenza FROM possiede, competenze WHERE possiede.nomeCompetenza = competenze.nomeCompetenza AND email = ?');
				$compStmt->bind_param('s', $email);
				$compStmt->execute();
				$compRes = $compStmt->get_result();
				if (!$compRes || $compRes->num_rows === 0) {
					echo '<div class="row"><div class="col"><input type="text" class="form-control mb-2" placeholder="Nessuna" value="Nessuna" readonly></div><div class="col"></div></div>';
				} else {
					while ($row = $compRes->fetch_assoc()) {
						echo '<textarea class="form-control mb-2" placeholder="Competenza" style="min-height: fit-content;" readonly>' . e($row['descrizioneCompetenza']) . '</textarea>';
					}
				}
				$compStmt->close();
			?>
			</div>
		</div>
	</div>

	<hr width="100%" size="7" color="#228B22">

	<div class="row">
		<h5>Certificazioni tecniche</h5>
		<?php
			$certStmt = $conn->prepare('SELECT nomeCertificazione FROM ha WHERE email = ?');
			$certStmt->bind_param('s', $email);
			$certStmt->execute();
			$certRes = $certStmt->get_result();
			$certs = [];
			if ($certRes) {
				while ($row = $certRes->fetch_assoc()) {
					$certs[] = $row['nomeCertificazione'];
				}
			}
			$certStmt->close();
			$half = (int)ceil(count($certs) / 2);
		?>
		<div class="col">
			<div class="py-2">
				<?php
					if (count($certs) === 0) {
						echo '<input type="text" class="form-control mb-2" placeholder="Nessuna" value="Nessuna" readonly>';
					} else {
						for ($idx = 0; $idx < $half; $idx++) {
							echo '<input type="text" class="form-control mb-2" placeholder="Certificazione Tecnica" value="' . e($certs[$idx]) . '" readonly>';
						}
					}
				?>
			</div>
		</div>
		<div class="col">
			<div class="py-2">
				<?php
					for ($idx = $half; $idx < count($certs); $idx++) {
						echo '<input type="text" class="form-control mb-2" placeholder="Certificazione Tecnica" value="' . e($certs[$idx]) . '" readonly>';
					}
				?>
			</div>
		</div>
	</div>

	<hr width="100%" size="7" color="#228B22">

	<div class="row">
		<h5>Competenze linguistiche</h5>
		<?php
			$langStmt = $conn->prepare('SELECT nomeLingua, livello, certificazioni FROM parla WHERE email = ?');
			$langStmt->bind_param('s', $email);
			$langStmt->execute();
			$langRes = $langStmt->get_result();
			if (!$langRes || $langRes->num_rows === 0) {
				echo '<div class="row"><div class="col"><input type="text" class="form-control mb-2" placeholder="Nessuna" value="Nessuna" readonly></div><div class="col"></div></div>';
			} else {
				while ($row = $langRes->fetch_assoc()) {
					echo '<div>
							<div class="row">
								<div class="col">
									<div class="py-2">
										<label class="form-label" style="font-weight: bold;">Lingua</label>
										<input type="text" class="form-control" value="' . e($row['nomeLingua']) . '" readonly>
									</div>
								</div>
								<div class="col">
									<div class="py-2">
										<label class="form-label" style="font-weight: bold;">Livello</label>
										<input type="text" class="form-control" value="' . e($row['livello']) . '" readonly>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col">
									<div class="py-2">
										<label class="form-label" style="font-weight: bold;">Certificazioni</label>
										<input type="text" class="form-control" value="' . e($row['certificazioni']) . '" readonly>
									</div>
								</div>
								<div class="col"><div class="py-2"></div></div>
							</div>
						</div>';
				}
			}
			$langStmt->close();
		?>
	</div>

	<hr width="100%" size="7" color="#228B22">

	<div class="row">
		<h5>Esperienze lavorative</h5>
		<?php
			$expStmt = $conn->prepare('SELECT nomeAzienda, dataInizio, dataFine, pcto FROM esperienzeLavorative WHERE email = ?');
			$expStmt->bind_param('s', $email);
			$expStmt->execute();
			$expRes = $expStmt->get_result();
			if (!$expRes || $expRes->num_rows === 0) {
				echo '<div class="row"><div class="col"><input type="text" class="form-control mb-2" placeholder="Nessuna" value="Nessuna" readonly></div><div class="col"></div></div>';
			} else {
				while ($row = $expRes->fetch_assoc()) {
					$pctoChecked = ((int)$row['pcto'] === 1) ? ' checked' : '';
					echo '<div class="col-6">
							<div class="py-2">
								<label class="form-label" style="font-weight: bold;">Azienda</label>
								<input type="text" class="form-control" placeholder="Azienda" value="' . e($row['nomeAzienda']) . '" readonly>
							</div>
						</div>
						<div class="col-2">
							<div class="py-2">
								<label class="form-label" style="font-weight: bold;">Data di inizio</label>
								<input type="date" class="form-control" value="' . e($row['dataInizio']) . '" readonly>
							</div>
						</div>
						<div class="col-2">
							<div class="py-2">
								<label class="form-label" style="font-weight: bold;">Data di fine</label>
								<input type="date" class="form-control" value="' . e($row['dataFine']) . '" readonly>
							</div>
						</div>
						<div class="col-2">
							<div class="py-2">
								<label class="form-label" style="font-weight: bold;">PCTO</label>
								<div class="form-check">
									<input class="form-check-input pcto" style="height: 34px; width: 34px; opacity: 1;" type="checkbox" value="1" name="pcto[]"' . $pctoChecked . ' disabled>
								</div>
							</div>
						</div>';
				}
			}
			$expStmt->close();
		?>
	</div>

	<hr width="100%" size="7" color="#228B22">

	<div class="row">
		<h5>Percorso di studi universitario</h5>
		<?php
			$uniStmt = $conn->prepare('SELECT nomeUniversita, facoltaUniversita, statusUniversita FROM frequenta WHERE email = ?');
			$uniStmt->bind_param('s', $email);
			$uniStmt->execute();
			$uniRes = $uniStmt->get_result();
			if (!$uniRes || $uniRes->num_rows === 0) {
				echo '<div class="row"><div class="col"><input type="text" class="form-control mb-2" placeholder="Nessuno" value="Nessuno" readonly></div><div class="col"></div></div>';
			} else {
				while ($row = $uniRes->fetch_assoc()) {
					echo '<div>
							<div class="row">
								<div class="col">
									<div class="py-2">
										<label class="form-label" style="font-weight: bold;">Università</label>
										<input type="text" class="form-control" placeholder="Università" value="' . e($row['nomeUniversita']) . '" readonly>
									</div>
								</div>
								<div class="col">
									<div class="py-2">
										<label class="form-label" style="font-weight: bold;">Facoltà</label>
										<input type="text" class="form-control" placeholder="Facoltà" value="' . e($row['facoltaUniversita']) . '" readonly>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col">
									<div class="py-2">
										<label class="form-label" style="font-weight: bold;">Status</label>
										<input type="text" class="form-control" placeholder="Status" value="' . e($row['statusUniversita']) . '" readonly>
									</div>
								</div>
								<div class="col"><div class="py-2"></div></div>
							</div>
						</div>';
				}
			}
			$uniStmt->close();
		?>
	</div>
</div>
<?php
if ($ownConnection) {
    mysqli_close($conn);
}
?>
