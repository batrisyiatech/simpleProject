<?php
// scandir() : function reads all directories of a folder
    $dir = "images"; //nama file yang nak scan
    // Sort in ascending order - this is default
    $a = scandir($dir);
    // Sort in descending order
    $b = scandir($dir,1);
    print_r($a);
    print_r($b);
?>
