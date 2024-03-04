<?php
    $email=$_POST["emailScolastica"];
    $password=$_POST["password"];

    if($email=="test" || $email=="volpo")
    {
        if($password=="test")
        {
            session_start();
            $_SESSION["user"]=$email;
            header("location: ./privato.php");
        }
        else
            echo "Password errata";

    }
    else
    echo "Email errata";

?>