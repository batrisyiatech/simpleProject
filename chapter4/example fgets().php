<!DOCTYPE html>
<html>
<body>
    <?php
    //  • The fgets() function returns a line from an open file.
    //  • The fgets() function stops returning on a new line, at the specified length, or at EOF, whichever comes first.

        $file = fopen("test.txt", "r");
        echo fgets($file);
        fclose($file);
    ?>
</body>
</html>