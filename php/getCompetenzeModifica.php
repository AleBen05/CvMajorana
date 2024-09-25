<?php
    include "./config.php";
    $conn = mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
    if (!$conn) {
        die("Connessione al database fallita: " . mysqli_connect_error());
    }

    $indirizzo = mysqli_real_escape_string($conn, $_POST['indirizzo']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $sqlp = "SELECT nomeCompetenza FROM possiede WHERE email = '$email'";
    $resultp = mysqli_query($conn, $sqlp);
    $certificazioniUtente = [];
    while ($rowp = mysqli_fetch_array($resultp, MYSQLI_ASSOC)) {
        $certificazioniUtente[] = $rowp['nomeCompetenza'];
    }

    // Modifica la query per selezionare le competenze in base all'indirizzo
    $sql = "SELECT nomeCompetenza, descrizioneCompetenza 
            FROM competenze 
            WHERE nomeIndirizzo = '$indirizzo'";
            
    $result = mysqli_query($conn, $sql);
    $cont = 0;
    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
        echo "<div class=\"form-check\">";
        echo "<input class=\"form-check-input\" type=\"checkbox\" value=\"{$row['nomeCompetenza']}\" id=\"competenza$cont\" name=\"competenze[]\""; if(in_array($row['nomeCompetenza'], $certificazioniUtente)) echo " checked"; echo ">";
        echo "<label class=\"form-check-label\" for=\"competenza$cont\">{$row['descrizioneCompetenza']}</label>";
        echo "</div>";
        $cont++;
    }
?>
