<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data</title>
</head>
<body>
    
    <?php
        include("conn.php");

        $id = $_GET['id'];

        $sql_display = "SELECT * FROM pelajar WHERE id =" . $id;

        $res_display = mysqli_query($con,$sql_display);

        while($row=mysqli_fetch_array($res_display))
        {
            $data_id = $row[0];
            $data_nama = $row[1];
            $data_matric = $row[2];
            $data_subjek = $row[3];
        }
    ?>

    <form action="update_confirm.php" method="post">
        <div>Nama</div>
        <div>
            <input type="text" name="nama" value="<?php echo $data_nama;?>">
        </div>

        <div>Matric</div>
        <div>
            <input type="text" name="matric" value="<?php echo $data_matric;?>">
        </div>

        <div>Subjek</div>
        <div>
            <input type="text" name="subjek" value="<?php echo $data_subjek;?>">
        </div>

        <div>
            <input type="submit" name="submit">
            <input type="hidden" name="id" value="<?php echo $data_id;?>">
        </div>
    </form>
</body>
</html>