<?php
    $myfile = fopen("test1.txt", "w") or die("Unable to open file!");
    $txt = "Muhammad Ali\n";
    fwrite($myfile, $txt);
    $txt = "I am the greatest\n";
    fwrite($myfile, $txt);
    fclose($myfile);
?>