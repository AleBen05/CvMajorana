<?php
// Destinatario
$email = filter_input(INPUT_POST, 'emailScolastica', FILTER_VALIDATE_EMAIL);

if (!empty($email)) {
    function generateRandomString($length = 10) {
        return substr(str_shuffle(str_repeat($x='0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length/strlen($x)) )),1,$length);
    }

    include "./config.php";

    $conn = mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
    if(!$conn) {
        die("Connessione al database fallita: " . mysqli_connect_error());
    }

    // Controlla se l'email esiste già nel database
    $sql = "SELECT nome FROM studenti WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (empty($row['nome'])) {
            // Se il nome è vuoto, invia di nuovo l'email di verifica
            $emailToken = generateRandomString(15);

            do {
                // Controlla se il token generato esiste già nel database
                $checkTokenSql = "SELECT COUNT(*) as count FROM studenti WHERE emailToken='$emailToken'";
                $checkTokenResult = mysqli_query($conn, $checkTokenSql);

                if ($checkTokenResult) {
                    $tokenRow = mysqli_fetch_assoc($checkTokenResult);
                    $tokenCount = $tokenRow['count'];

                    if ($tokenCount > 0) {
                        // Se il token esiste già, genera un nuovo token
                        $emailToken = generateRandomString(15);
                    } else {
                        // Se il token è univoco, procedi con l'inserimento
                        $updateTokenSql = "UPDATE studenti SET emailToken='$emailToken' WHERE email='$email'";
                        if (!mysqli_query($conn, $updateTokenSql)) {
                            echo "Errore durante l'aggiornamento del token: " . mysqli_error($conn);
                        }
                        break;
                    }
                } else {
                    // Gestione dell'errore nel controllo del token
                    echo "Errore durante il controllo del token: " . mysqli_error($conn);
                    break;
                }
            } while (true);

            // Oggetto
            $oggetto = "Registrazione CVMajorana";

            // Corpo dell'email
            $messaggio = "Completa la registrazione seguendo questo link:\n";
            $messaggio .= "https://cvmajorana.altervista.org/modulo.php?token=".$emailToken;

            // Intestazioni dell'email
            $intestazioni = "From: CVMajorana <CVMajorana@majorana.org>\r\n";
            $intestazioni .= "MIME-Version: 1.0\r\n";
            $intestazioni .= "Content-type: text/plain; charset=UTF-8\r\n";
            $intestazioni .= "Content-Language: it-IT\r\n"; // Imposta la lingua dell'email su italiano

            // Invia l'email
            if (mail($email, $oggetto, $messaggio, $intestazioni)) {
                header("Location: ../email.html");
            } else {
                echo "Si è verificato un errore durante l'invio dell'email.";
            }
        } else {
            // Se il nome non è vuoto, reindirizza alla pagina di login
            header("Location: ../login.php");
        }
    } else {
        // Se l'email non esiste, inserisci un nuovo record
        $emailToken = generateRandomString(15);

        do {
            // Controlla se il token generato esiste già nel database
            $checkTokenSql = "SELECT COUNT(*) as count FROM studenti WHERE emailToken='$emailToken'";
            $checkTokenResult = mysqli_query($conn, $checkTokenSql);

            if ($checkTokenResult) {
                $tokenRow = mysqli_fetch_assoc($checkTokenResult);
                $tokenCount = $tokenRow['count'];

                if ($tokenCount > 0) {
                    // Se il token esiste già, genera un nuovo token
                    $emailToken = generateRandomString(15);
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

        $sql = "INSERT INTO studenti (email, emailToken) VALUES ('$email', '$emailToken')";

        if (mysqli_query($conn, $sql)) {
            echo "Utente registrato con successo";
        } else {
            echo "Errore, registrazione non effettuata: " . mysqli_error($conn);
        }

        // Oggetto
        $oggetto = "Registrazione CVMajorana";

        // Corpo dell'email
        $messaggio = "Completa la registrazione seguendo questo link:\n";
        $messaggio .= "https://cvmajorana.altervista.org/modulo.php?token=".$emailToken;

        // Intestazioni dell'email
        $intestazioni = "From: CVMajorana <CVMajorana@majorana.org>\r\n";
        $intestazioni .= "MIME-Version: 1.0\r\n";
        $intestazioni .= "Content-type: text/plain; charset=UTF-8\r\n";
        $intestazioni .= "Content-Language: it-IT\r\n"; // Imposta la lingua dell'email su italiano

        // Invia l'email
        if (mail($email, $oggetto, $messaggio, $intestazioni)) {
            header("Location: ../email.html");
        } else {
            echo "Si è verificato un errore durante l'invio dell'email.";
        }
    }

    mysqli_close($conn);
} else {
    header("Location: ../registration.html");
}
?>
