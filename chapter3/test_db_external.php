<?php
    include("conn.php");

    $sql = "SELECT * from pelajar";
    $res = mysqli_query($con,$sql);
    
    while($row = mysqli_fetch_array($res))
    {
        echo $row['id']. "<br/>";
        echo $row['nama']. "<br/>";
        echo $row['matric']. "<br/>";
        echo $row['subjek']. "<br/>";
    }

    mysqli_close($con); //close the connection
?>