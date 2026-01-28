<?php
// The dir() function opens a directory handle and returns an object.

    // Open images directory
    $dir = dir("images");
    // Read directory entries, list the file
    while ($file = $dir->read()) {
        echo "filename: " . $file . "<br/>";
    }
    $dir->close(); // Close a file
?>