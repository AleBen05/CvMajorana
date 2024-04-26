<?php
    //Destinatario
    $emailPersonale = $_POST['emailPersonale'];
    $email = $_POST['emailScolastica'];
    $password=$_POST['password'];
    $nome=$_POST['nome'];
    $cognome=$_POST['cognome'];
    // Verifica se l'email è stata inviata correttamente
    if (!empty($email))
    {
        function generateRandomString($length = 10) {
            return substr(str_shuffle(str_repeat($x='0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length/strlen($x)) )),1,$length);
        }

        $emailToken=generateRandomString(8);

        include "./config.php";

        $conn=mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
        if(!$conn)
        {
            echo "Connessione al database fallita";
            die();
        }
        
        $sql="UPDATE studenti SET emailPersonale='$emailPersonale', password='$password', emailToken='$emailToken', nome='$nome', cognome='$cognome', regione='".$_POST['regione']."', provincia='".$_POST['provincia']."', dataNascita='".$_POST['dataNascita']."', telefono='".$_POST['telefono']."' WHERE email='$email';";


        //$sql = "INSERT INTO `studenti` (`email`, `password`, `emailPersonale`, `emailToken`, `nome`, `cognome`) VALUES ('$email', '', '', '$emailToken', '', '')";


        if(mysqli_query($conn,$sql))
        {
            mysqli_close($conn);
            echo"Utente registrato con successo";
        }
        else
        {
            mysqli_close($conn);
            echo"Errore, registrazione non effettuata";
            die();
        }

        //Oggetto
        $oggetto = "Registrazione CVMajorana";

        //Corpo dell'email
        $messaggio = "Verifica la tua email cliccando questo link:\n";
        $messaggio .= "https://cvmajorana.altervista.org/modulo.php?token=".$emailToken;

        // Intestazioni dell'email
        $intestazioni = "From: CVMajorana <CVMajorana@majorana.org>\r\n";
        $intestazioni .= "MIME-Version: 1.0\r\n";
        $intestazioni .= "Content-type: text/plain; charset=UTF-8\r\n";
        $intestazioni .= "Content-Language: it\r\n"; // Imposta la lingua dell'email su italiano

        // Invia l'email
        if (mail($emailPersonale, $oggetto, $messaggio, $intestazioni)) {
            echo "Email inviata con successo!";
        } else {
            echo "Si è verificato un errore durante l'invio dell'email.";
        }
    
    }
    else
    {
        echo "empty";
        //header("location: ../registration.html");
    }
    
?>
