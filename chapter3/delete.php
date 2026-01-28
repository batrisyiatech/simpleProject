<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Data</title>
</head>
<body>
    
    <?php
        include("conn.php");
        
        if(isset($_GET['id'])) {
            $id = $_GET['id'];

            $sql_delete = "DELETE FROM `pelajar` WHERE id = '$id'";

            if(mysqli_query($con,$sql_delete)) {
                echo "<script>alert('Delete Successfully!');</script>";
                echo "<script>
                    setTimeout(function() {
                        window.location.href = 'show_all.php';
                    }, 1000);
                </script>";
            } else {
                echo "Error deleting record: " . mysqli_error($con);
            }
        } else {
            echo "No ID provided!";
        }
        
        mysqli_close($con);
    ?>
</body>
</html>