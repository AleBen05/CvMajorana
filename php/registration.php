<?php
// Destinatario
$email = filter_input(INPUT_POST, 'emailScolastica', FILTER_VALIDATE_EMAIL);

if (!empty($email)) {
    function generateRandomString($length = 10) {
        return substr(str_shuffle(str_repeat($x='0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length/strlen($x)) )),1,$length);
    }

    $emailToken = generateRandomString(8);

    include "./config.php";

    $conn = mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
    if(!$conn) {
        die("Connessione al database fallita: " . mysqli_connect_error());
    }

    $emailToken = generateRandomString(8); // Genera un nuovo token

    do {
        // Controlla se il token generato esiste già nel database
        $checkTokenSql = "SELECT COUNT(*) as count FROM studenti WHERE emailToken='$emailToken'";
        $checkTokenResult = mysqli_query($conn, $checkTokenSql);

        if ($checkTokenResult) {
            $row = mysqli_fetch_assoc($checkTokenResult);
            $tokenCount = $row['count'];

            if ($tokenCount > 0) {
                // Se il token esiste già, genera un nuovo token
                $emailToken = generateRandomString(8);
            } else {
                // Se il token è univoco, procedi con l'inserimento
                break;
            }
        } else {
            // Gestione dell'errore nel controllo del token
            echo "Errore durante il controllo del token: " . mysqli_error($conn);
            break;
        }
    } while (true);


    $sql = "INSERT INTO `studenti` (`email`, `password`, `emailPersonale`, `emailToken`, `nome`, `cognome`) VALUES ('$email', '', '', '$emailToken', '', '')";

    if(mysqli_query($conn, $sql)) {
        mysqli_close($conn);
        echo "Utente registrato con successo";
    } else {
        mysqli_close($conn);
        echo "Errore, registrazione non effettuata: " . mysqli_error($conn);
    }

    // Oggetto
    $oggetto = "Registrazione CVMajorana";

    // Corpo dell'email
    $messaggio = "Verifica la tua email cliccando questo link:\n";
    $messaggio .= "https://cvmajorana.altervista.org/modulo.php?token=".$emailToken;

    // Intestazioni dell'email
    $intestazioni = "From: CVMajorana <CVMajorana@majorana.org>\r\n";
    $intestazioni .= "MIME-Version: 1.0\r\n";
    $intestazioni .= "Content-type: text/plain; charset=UTF-8\r\n";
    $intestazioni .= "Content-Language: it\r\n"; // Imposta la lingua dell'email su italiano

    // Invia l'email
    if (mail($email, $oggetto, $messaggio, $intestazioni)) {
        echo "Email inviata con successo!";
    } else {
        echo "Si è verificato un errore durante l'invio dell'email.";
    }
} else {
    header("location: ../registration.html");
}
?>
