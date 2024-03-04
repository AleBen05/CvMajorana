<?php
    session_start();
    if(!isset($_SESSION["user"]))
    {
        header("location: ../login.html");
        exit;
    }
   

?>

<!DOCTYPE html>
    <body>
        <H2>Area Privata</H2>
        <?php
            echo $_SESSION["user"];
        ?>
        <a href=./logout.php>Logout</a>
    </body>
</html>