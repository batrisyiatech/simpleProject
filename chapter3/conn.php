<?php
    $host = "127.0.0.1";
    $user = "root";
    $pass = "";
    $db = "sistem_maklumat_pelajar";

    $con = mysqli_connect($host, $user, $pass, $db);

    if(!$con){
        die("Error".mysqli_connect_error());
    }else{
        echo"<h3>Great,connection success!</h3>";
    }
?>