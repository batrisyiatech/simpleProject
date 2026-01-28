<?php
// move_uploaded_file() function moves an uploaded file to a new destination/directory

    move_uploaded_file($_FILES["file"]["tmp_name"], "upload/" . $_FILES["file"]["name"]);
    echo "Stored in: " . "upload/" . $_FILES["file"]["name"];
?>