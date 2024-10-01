<?php
include "./config.php";
$conn = mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    die("Connessione al database fallita: " . mysqli_connect_error());
}

$indirizzo = mysqli_real_escape_string($conn, $_POST['indirizzo']);

// Modifica la query per selezionare le competenze in base all'indirizzo
$sql = "SELECT nomeCompetenza, descrizioneCompetenza 
        FROM competenze 
        WHERE nomeIndirizzo = '$indirizzo'";
        
$result = mysqli_query($conn, $sql);
$cont = 0;
while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
    echo "<div class=\"form-check\">";
    echo "<input class=\"form-check-input\" type=\"checkbox\" value=\"{$row['nomeCompetenza']}\" id=\"competenza$cont\" name=\"competenze[]\">";
    echo "<label class=\"form-check-label\" for=\"competenza$cont\">{$row['descrizioneCompetenza']}</label>";
    echo "</div>";
    $cont++;
}
?>
