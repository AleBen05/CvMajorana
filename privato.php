<?php
    session_start();
    if(!isset($_SESSION["user"]))
    {
        header("location: ../login.php");
        exit;
    }
   

?>

<!doctype html>
<html lang="it">
    <body>
        <H2>Area Privata</H2>
        <?php
            echo $_SESSION["user"];
        ?>
        <a href=./logout.php>Logout</a>
    </body>
</html>