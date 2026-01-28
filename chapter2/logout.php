<?php
    session_start(); //start session
    session_destroy(); // Destroy session for logout
    header("Location: login.php"); //go back to login.php
?>

