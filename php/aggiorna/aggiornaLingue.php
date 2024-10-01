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
    if (isset($_POST["nomeLingua"]) && isset($_POST["nomeLinguaOld"])) {
        $nomeLingua = $_POST["nomeLingua"];
        $nomeLinguaOld = $_POST["nomeLinguaOld"];
        $nomeLingua = mysqli_real_escape_string($conn, $nomeLingua);
        $nomeLinguaOld = mysqli_real_escape_string($conn, $nomeLinguaOld);
        if($nomeLinguaOld=="add")
        {
            $sql = "INSERT INTO lingue (nomeLingua) VALUES ('$nomeLingua')";
            if (mysqli_query($conn, $sql)) {
                echo "Inserimento avvenuto con successo.";
            } else {
                echo "Errore durante l'inserimento': " . mysqli_error($conn);
            }
        }
        else
            if($nomeLinguaOld=="del")
            {
                $sql = "DELETE FROM lingue WHERE `nomeLingua` = '$nomeLingua'";
                if (mysqli_query($conn, $sql)) {
                    echo "Cancellazione avvenuta con successo.";
                } else {
                    echo "Errore durante la cancellazione: " . mysqli_error($conn);
                }
            }
            else
            {
                $sql = "UPDATE lingue SET nomeLingua = '$nomeLingua' WHERE nomeLingua = '$nomeLinguaOld'";
                if (mysqli_query($conn, $sql)) {
                    echo "Modifica avvenuta con successo.";
                } else {
                    echo "Errore durante la modifica: " . mysqli_error($conn);
                }
            }
    }
}
?>
