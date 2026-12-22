<?php
    session_start();
    if (!isset($_SESSION["user"])) {
        header("location: ../login.php");
        exit;
    } else if ($_SESSION["user"] == "admin") {
        header("location: ./admin.php");
        exit;
    }

    include "./config.php";

    $conn = mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
    if (!$conn) {
        echo "Connessione al database fallita";
        die();
    }

    $oldPassword = md5($_POST["oldPassword"]);
    $newPassword = md5($_POST["newPassword"]);
    $confermaPassword = md5($_POST["confermaPassword"]);

    // Query per ottenere la password attuale dell'utente
    $sql = "SELECT password FROM studenti WHERE email='{$_SESSION["user"]}'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $password = $row["password"];  // Ottiene la password attuale

        // Verifica che la vecchia password sia corretta e che la nuova password e la conferma coincidano
        if ($password == $oldPassword) {
            if ($newPassword == $confermaPassword) {
                // Query per aggiornare la password
                $sql = "UPDATE studenti SET password='$newPassword' WHERE email='{$_SESSION["user"]}'";

                if (mysqli_query($conn, $sql)) {
                    echo json_encode(["success" => true, "message" => "Password cambiata con successo!"]);
                } else {
                    echo json_encode(["success" => false, "message" => "Errore durante il cambio password: " . mysqli_error($conn)]);
                }
            } else {
                echo json_encode(["success" => false, "message" => "Le nuove password non coincidono."]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "La vecchia password non è corretta."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Errore durante la verifica della password attuale."]);
    }

    mysqli_close($conn);
?>
