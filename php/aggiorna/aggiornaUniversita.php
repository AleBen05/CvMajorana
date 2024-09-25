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
    if (isset($_POST["nomeUniversita"]) && isset($_POST["nomeUniversitaOld"])) {
        $nomeUniversita = $_POST["nomeUniversita"];
        $nomeUniversitaOld = $_POST["nomeUniversitaOld"];
        $nomeUniversita = mysqli_real_escape_string($conn, $nomeUniversita);
        $nomeUniversitaOld = mysqli_real_escape_string($conn, $nomeUniversitaOld);
        if($nomeUniversitaOld=="add")
        {
            $sql = "INSERT INTO universita (nomeUniversita) VALUES ('$nomeUniversita')";
            if (mysqli_query($conn, $sql)) {
                echo "Inserimento avvenuto con successo.";
            } else {
                echo "Errore durante l'inserimento': " . mysqli_error($conn);
            }
        }
        else
            if($nomeUniversitaOld=="del")
            {
                $sql = "DELETE FROM universita WHERE `nomeUniversita` = '$nomeUniversita'";
                if (mysqli_query($conn, $sql)) {
                    echo "Cancellazione avvenuta con successo.";
                } else {
                    echo "Errore durante la cancellazione: " . mysqli_error($conn);
                }
            }
            else
            {
                $sql = "UPDATE universita SET nomeUniversita = '$nomeUniversita' WHERE nomeUniversita = '$nomeUniversitaOld'";
                if (mysqli_query($conn, $sql)) {
                    echo "Modifica avvenuta con successo.";
                } else {
                    echo "Errore durante la modifica: " . mysqli_error($conn);
                }
            }
    }
}
?>
