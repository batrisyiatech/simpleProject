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

        if(isset($_POST['id'])) {
            $id = $_POST['id'];
            $nama = $_POST['nama'];
            $matric = $_POST['matric'];
            $subjek = $_POST['subjek'];

            $sql_update = "UPDATE `pelajar` SET `nama`='$nama', `matric`='$matric', `subjek`='$subjek' WHERE id='$id'";

            if(mysqli_query($con,$sql_update)){
                echo "<script>alert('Update Successfully!');</script>";
                echo "<script>
                    setTimeout(function(){
                        window.location.href = 'show_all.php';
                    }, 1000);
                </script>";
            } else {
                echo "Error updating record: " . mysqli_error($con);
            }
        } else {
            echo "No data submitted!";
        }

        mysqli_close($con);
    ?>
</body>
</html>