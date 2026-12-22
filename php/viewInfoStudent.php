<?php
    // Costruisci la query SQL per selezionare i dati degli studenti in base ai criteri di filtro
    $sql = "SELECT * FROM studenti WHERE email = '$email'";

    $result = mysqli_query($conn, $sql);
	if ($result && mysqli_num_rows($result) > 0) {
		$row = mysqli_fetch_assoc($result);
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
	} else {
		mysqli_close($conn);
		exit;
	}
?>

<!doctype html>
<html lang="it">
<body>

	<div class="container-fluid">

		<div class="row">
			<h5>Dati anagrafici</h5>
			<div class="col">
				<div class="py-2">
					<label class="form-label" style="font-weight: bold;">Nome</label>
					<input type="text" class="form-control" id="nome" name="nome" placeholder="Nome" value="<?php echo $nome; ?>"
						readonly>
				</div>
			</div>
			<div class="col">
				<div class="py-2">
					<label class="form-label" style="font-weight: bold;">Cognome</label>
					<input type="text" class="form-control" id="cognome" name="cognome" placeholder="Cognome"
						value="<?php echo $cognome; ?>" readonly>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col">
				<div class="py-2">
					<label class="form-label" style="font-weight: bold;">Regione di residenza</label>
					<input type="text" class="form-control" id="regione" name="regione" placeholder="Regione"
						value="<?php echo $regione; ?>" readonly>
				</div>
			</div>

			<div class="col">
				<div class="py-2">
					<label class="form-label" style="font-weight: bold;">Provincia di residenza</label>
					<input type="text" class="form-control" id="provincia" name="provincia" placeholder="Provincia"
						value="<?php echo $provincia; ?>" readonly>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col">
				<div class="py-2">
					<label class="form-label" style="font-weight: bold;">Data di nascita</label>
					<input type="date" class="form-control" id="dataNascita" name="dataNascita"
						value="<?php echo $dataNascita; ?>" readonly>
				</div>

			</div>
			<div class="col">
				<div class="py-2">
					<label class="form-label" style="font-weight: bold;">Telefono</label>
					<input type="text" class="form-control" id="telefono" name="telefono" placeholder="Numero di telefono"
						value="<?php echo $telefono; ?>" readonly>
				</div>
			</div>
		</div>

		<hr width="100%" size="7" color="#228B22">

		<div class="row">
			<h5>Diploma</h5>
			<div class="col">
				<div class="py-2">
					<label class="form-label" style="font-weight: bold;">Indirizzo</label>
					<input type="text" class="form-control" id="indirizzo" name="indirizzo" placeholder="Indirizzo"
						value="<?php echo $indirizzo; ?>" readonly>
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
										<input type="range" class="form-range" name="votoUscita" id="votoUscita" min="60" max="100" step="1"
											value="<?php echo $votoUscita; ?>" readonly>
									</div>
									<div class="col-2">
										<div class="range-value" id="rangeV">
											<?php echo $votoUscita; ?>
										</div>
									</div>
								</div>

							</div>
						</div>
						<div class="col-2">
							<label class="form-label" style="font-weight: bold;">Lode</label>
							<div class="form-check ">
								<input class="form-check-input" style="height: 34px; width: 34px; opacity: 1;" type="checkbox" value="1" name="lode"
									id="lode" <?php if($lode==1) echo "checked ";?> disabled>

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
					$sql = "SELECT descrizioneCompetenza FROM possiede, competenze WHERE possiede.nomeCompetenza=competenze.nomeCompetenza AND email = '$email'";
					
					$result = mysqli_query($conn, $sql);
					if(mysqli_num_rows($result)==0)
						echo "<div class=\"row\">
								<div class=\"col\">
									<input type=\"text\" class=\"form-control mb-2\" placeholder=\"Nessuna\" value=\"Nessuna\" readonly>
								</div>
								<div class=\"col\"></div>
								
							</div>";
					else
						while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
						{
							echo "<textarea class=\"form-control mb-2\" placeholder=\"Competenza\" style=\"min-height: fit-content;\" readonly>{$row['descrizioneCompetenza']}</textarea>";
						}
				?>
					
				</div>
			</div>
		</div>

		<hr width="100%" size="7" color="#228B22">

		<div class="row">
			<h5>Certificazioni tecniche</h5>
			<div class="col">
				<div class="py-2">
					<?php
						$sql = "SELECT nomeCertificazione FROM ha WHERE email = '$email'";
						
						$result = mysqli_query($conn, $sql);

						if(mysqli_num_rows($result)==0)
							echo "<input type=\"text\" class=\"form-control mb-2\" placeholder=\"Nessuna\" value=\"Nessuna\" readonly>";
						else
						{
							if(mysqli_num_rows($result)%2==0)
							$riga=mysqli_num_rows($result)/2;
							else
								$riga=mysqli_num_rows($result)/2+1;
							$cont=1;

							while(($row=mysqli_fetch_array($result, MYSQLI_ASSOC)) && ($cont<=$riga))
							{
								echo "<input type=\"text\" class=\"form-control mb-2\" placeholder=\"Certificazione Tecnica\" value=\"{$row['nomeCertificazione']}\" readonly>";
								$cont++;
							}
						}
						
					?>
				</div>

			</div>
			<div class="col">
				<div class="py-2">
					<?php
							mysqli_data_seek($result, $riga);
							while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
							{
								echo "<input type=\"text\" class=\"form-control mb-2\" placeholder=\"Certificazione Tecnica\" value=\"{$row['nomeCertificazione']}\" readonly>";
							}
						?>
				</div>
			</div>
		</div>

		<hr width="100%" size="7" color="#228B22">

		<div class="row">
			<h5>Competenze linguistiche</h5>
			<?php
				$sql = "SELECT * FROM parla WHERE email = '$email'";
						
				$result = mysqli_query($conn, $sql);

				while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
				{
					echo "	<div>
								<div class=\"row\">
									<div class=\"col\">
										<div class=\"py-2\">
											<label class=\"form-label\" style=\"font-weight: bold;\">Lingua</label required>
											<input type=\"text\" class=\"form-control\" id=\"indirizzo\" name=\"indirizzo\" placeholder=\"Indirizzo\"
												value=\"{$row['nomeLingua']}\" readonly>
										</div>
									</div>
									<div class=\"col\">
										<div class=\"py-2\">
											<label class=\"form-label\" style=\"font-weight: bold;\">Livello</label>
											<input type=\"text\" class=\"form-control\" id=\"indirizzo\" name=\"indirizzo\" placeholder=\"Indirizzo\"
												value=\"{$row['livello']}\" readonly>
										</div>
									</div>
								</div>
								<div class=\"row\">
									<div class=\"col\">
										<div class=\"py-2\">
											<label class=\"form-label\" style=\"font-weight: bold;\">Certificazioni</label>
											<input type=\"text\" class=\"form-control\" id=\"indirizzo\" name=\"indirizzo\" placeholder=\"Indirizzo\"
												value=\"{$row['certificazioni']}\" readonly>
										</div>
									</div>
									<div class=\"col\">
										<div class=\"py-2\">
											
										</div>
									</div>
								</div>
							</div>
					";
					
				}
			?>
			
		</div>

		<hr width="100%" size="7" color="#228B22">

		<div class="row">
			<h5>Esperienze lavorative</h5>
			<?php
				$sql = "SELECT * FROM esperienzeLavorative WHERE email = '$email'";
						
				$result = mysqli_query($conn, $sql);

				while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
				{
					echo "
								<div class=\"col-6\">
									<div class=\"py-2\">
										<label class=\"form-label\" style=\"font-weight: bold;\">Azienda</label>
										<input type=\"text\" class=\"form-control\" placeholder=\"Azienda\"
											value=\"{$row['nomeAzienda']}\" readonly>
									</div>
								</div>

								<div class=\"col-2\">
									<div class=\"py-2\">
										<label class=\"form-label\" style=\"font-weight: bold;\">Data di inizio</label>
										<input type=\"date\" class=\"form-control\"
											value=\"{$row['dataInizio']}\" readonly>
									</div>
								</div>

								<div class=\"col-2\">
									<div class=\"py-2\">
										<label class=\"form-label\" style=\"font-weight: bold;\">Data di fine</label>
										<input type=\"date\" class=\"form-control\" id=\"dataNascita\" name=\"dataNascita\"
											value=\"{$row['dataFine']}\" readonly>
									</div>
								</div>
								
								<div class=\"col-2\">
									<div class=\"py-2\">
										<label class=\"form-label\" style=\"font-weight: bold;\">PCTO</label>
										<div class=\"form-check\">
											<input class=\"form-check-input pcto\" style=\"height: 34px; width: 34px; opacity: 1;\" type=\"checkbox\" value=\"1\"
												name=\"pcto[]\" " ; if($row['pcto']==1) echo "checked"; echo " disabled>
										</div>
									</div>
								</div>
					";
					
				}
			?>
			

		</div>

		<hr width="100%" size="7" color="#228B22">

		<div class="row">
			<h5>Percorso di studi universitario</h5>

			<?php
				$sql = "SELECT * FROM frequenta WHERE email = '$email'";
						
				$result = mysqli_query($conn, $sql);

				if(mysqli_num_rows($result)==0)
					echo "<div class=\"row\">
							<div class=\"col\">
								<input type=\"text\" class=\"form-control mb-2\" placeholder=\"Nessuno\" value=\"Nessuno\" readonly>
							</div>
							<div class=\"col\"></div>
							
						</div>";
				else
					while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
					{
						echo "	<div>
									<div class=\"row\">
										<div class=\"col\">
											<div class=\"py-2\">
												<label class=\"form-label\" style=\"font-weight: bold;\">Università</label>
												<input type=\"text\" class=\"form-control\" placeholder=\"Università\"
													value=\"{$row['nomeUniversita']}\" readonly>
											</div>
										</div>
										<div class=\"col\">
											<div class=\"py-2\">
												<label class=\"form-label\" style=\"font-weight: bold;\">Facoltà</label>
												<input type=\"text\" class=\"form-control\" placeholder=\"Facoltà\"
													value=\"{$row['facoltaUniversita']}\" readonly>
											</div>
										</div>
									</div>
					
									<div class=\"row\">
										<div class=\"col\">
											<div class=\"py-2\">
												<label class=\"form-label\" style=\"font-weight: bold;\">Status</label>
												<input type=\"text\" class=\"form-control\" placeholder=\"Status\"
													value=\"{$row['statusUniversita']}\" readonly>
											</div>
										</div>
										<div class=\"col\">
											<div class=\"py-2\"></div>
										</div>
									</div>
								</div>
						";
						
					}
			?>

		</div>
	</div>
</body>

</html>