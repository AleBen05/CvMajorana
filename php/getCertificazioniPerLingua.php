<?php
    include "../php/config.php";
    $conn = mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
    if (!$conn) {
        die("Connessione al database fallita: " . mysqli_connect_error());
    }

    // Query SQL per ottenere le certificazioni linguistiche
    $sql = "SELECT nomeCertificazione, nomeLingua FROM certificazioniLingua";
    $result = mysqli_query($conn, $sql);

    $certificazioniPerLingua = array();

    // Estrai i dati dal risultato della query
    if (mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $lingua = $row["nomeLingua"];
        $nomeCertificazione = $row["nomeCertificazione"];
        // Aggiungi la certificazione alla lingua corrispondente nell'array
        if (!isset($certificazioniPerLingua[$lingua])) {
        $certificazioniPerLingua[$lingua] = array();
        }
        array_push($certificazioniPerLingua[$lingua], $nomeCertificazione);
    }
    } else {
    echo "0 risultati";
    }

    // Chiudi la connessione
    mysqli_close($conn);

    // Invia le certificazioni linguistiche al client in formato JSON
    header('Content-Type: application/json');
    echo json_encode($certificazioniPerLingua);
?>
