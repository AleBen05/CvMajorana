<?php

    $user=strip_tags($_POST["user"]);
    $pass=strip_tags(crypt($_POST["pass"],md5($user)));

    $conn=mysqli_connect("localhost", "root", "", "verifica");

    if(!$conn)
    {
        echo "Connessione al database fallita";
        die();
    }

    $sql="SELECT * FROM utenti WHERE username='".mysqli_real_escape_string($conn, $user)."' AND password='$pass'";

    $result=mysqli_query($conn,$sql);
    
    if(mysqli_num_rows($result)>0)
    {
        mysqli_close($conn);
        echo"Login effettuato con successo";
    }
    else
    {
        mysqli_close($conn);
        echo"Credenziali non corrette, login non effettuato";
    }
?>