<?php
// Check End-of-file : feof()
//  • The feof() function checks if the "end-of-file" (EOF) has been reached.
//  • It received one parameter which is the name of the file to be read.
//  • This function returns TRUE if an error occurs, or if EOF has been reached. Otherwise it returns FALSE.
//  • The feof() function is useful for looping through data of unknown length.

    $fb = fopen("file1.txt", "r");
    while (!feof($fb)) {
        $line = fgets($fb);
        echo $line;
    }
    fclose($fb);
?>