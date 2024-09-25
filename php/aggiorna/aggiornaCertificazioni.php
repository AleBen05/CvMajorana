<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"] != "admin") {
    header("location: ../../login.php");
    exit;
}

include "../config.php";

$conn = mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
if (!$conn) {
    die("Connessione al database fallita: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["nomeCertificazione"]) && isset($_POST["nomeCertificazioneOld"])) {
        $nomeCertificazione = $_POST["nomeCertificazione"];
        $nomeCertificazioneOld = $_POST["nomeCertificazioneOld"];
        $nomeCertificazione = mysqli_real_escape_string($conn, $nomeCertificazione);
        $nomeCertificazioneOld = mysqli_real_escape_string($conn, $nomeCertificazioneOld);
        if($nomeCertificazioneOld=="add")
        {
            $sql = "INSERT INTO certificazioniTecniche (nomeCertificazione) VALUES ('$nomeCertificazione')";
            if (mysqli_query($conn, $sql)) {
                echo "Inserimento avvenuto con successo.";
            } else {
                echo "Errore durante l'inserimento': " . mysqli_error($conn);
            }
        }
        else
            if($nomeCertificazioneOld=="del")
            {
                $sql = "DELETE FROM certificazioniTecniche WHERE `nomeCertificazione` = '$nomeCertificazione'";
                if (mysqli_query($conn, $sql)) {
                    echo "Cancellazione avvenuta con successo.";
                } else {
                    echo "Errore durante la cancellazione: " . mysqli_error($conn);
                }
            }
            else
            {
                $sql = "UPDATE certificazioniTecniche SET nomeCertificazione = '$nomeCertificazione' WHERE nomeCertificazione = '$nomeCertificazioneOld'";
                if (mysqli_query($conn, $sql)) {
                    echo "Modifica avvenuta con successo.";
                } else {
                    echo "Errore durante la modifica: " . mysqli_error($conn);
                }
            }
    }
}
?>
