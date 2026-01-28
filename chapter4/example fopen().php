<?php
// $fh = fopen("test.txt", "mode");
//  $fh is a variable that contains information that identify the location of the open file
//  Mode is what you intended to do with the file

// Open the file in specified directories/location.
//  $handle = fopen('C:/xampp/htdocs/lab10/try.txt', 'r'); 

// Open a file of another website.
//  • Use URL but only with a read mode. 
// $handle = fopen('http://blabla.com/index.html', 'r'); 

    $filename = "delete.txt"; 
    $fd = fopen($filename, "r"); 
    $contents = fread($fd, filesize($filename)); 
    fclose($fd); // Closing the file. Close the file after you have finished reading or writing it 
    echo $contents;
?>