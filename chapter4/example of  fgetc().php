<!DOCTYPE html>
<html>
<body>
    <?php
    //  • The fgetc() function Gets a character from the given file pointer
    //  • Returns a string containing a single character read from the text file.

        $file = fopen("delete.txt", "r");
        echo fgetc($file);
        fclose($file);
    ?>
</body>
</html>