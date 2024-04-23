<?php
    include "config.php";

    $email=strip_tags($_POST["emailScolastica"]);
    $password=strip_tags($_POST["password"]);

    $conn=mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
    if(!$conn)
    {
        echo "Connessione al database fallita";
        die();
    }

    $sql="SELECT * FROM studenti WHERE email='".mysqli_real_escape_string($conn, $email)."' AND password='$password'";

    $result=mysqli_query($conn,$sql);
    
    if(mysqli_num_rows($result)>0)
    {
        mysqli_close($conn);
        session_start();
        $_SESSION["user"]=$email;
        header("location: ./privato.php");
    }
    else
    {
        mysqli_close($conn);
        echo"Credenziali non corrette, login non effettuato";
    }

?>