<?php
// • The unlink() function is used to delete a txt file.
// • Make sure the file you want to delete is not open.

 $file = fopen("test.txt","w");
 echo fwrite($file,"Hello World. Testing!");
 fclose($file);
 unlink("test.txt");
?>