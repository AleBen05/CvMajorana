<?php
    session_start();
    if(isset($_SESSION["user"]))
    {
        header("location: ./php/privato.php");
    }

    include "config.php";

    $response = array();

    $email = strip_tags($_POST["emailScolastica"]);
    $password = md5(strip_tags($_POST["password"]));

    $conn = mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
    if (!$conn) {
        $response['success'] = false;
        $response['message'] = "Connessione al database fallita";
        echo json_encode($response);
        die();
    }

    $sql = "SELECT * FROM studenti WHERE email='" . mysqli_real_escape_string($conn, $email) . "' OR emailPersonale='" . mysqli_real_escape_string($conn, $email) . "'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if ($row['password'] == $password) {
            session_start();
            $_SESSION["user"] = $row['email'];
            mysqli_close($conn);
            $response['success'] = true;
            $response['redirectUrl'] = ($email == "admin") ? './php/admin.php' : './php/privato.php';
        } else {
            $response['success'] = false;
            $response['userExists'] = true;
            $response['message'] = "Password errata";
        }
    } else {
        $response['success'] = false;
        $response['userExists'] = false;
        $response['message'] = "Utente non esistente";
    }

    echo json_encode($response);
?>
