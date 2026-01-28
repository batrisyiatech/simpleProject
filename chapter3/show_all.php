<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show all data from database</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>Bil.</th>
            <th>Nama</th>
            <th>Matric</th>
            <th>Subjek</th>
            <th>Action</th>
        </tr>
        <?php
            include("conn.php");

            $sql_display = "SELECT * FROM pelajar";
            $res_display = mysqli_query($con,$sql_display);
            $bil = 1;

            while($row = mysqli_fetch_array($res_display))
            {
                $data_id = $row['id'];
                $data_nama = $row['nama'];
                $data_matric = $row['matric'];
                $data_subjek = $row['subjek'];

                echo "<tr>";
                    echo "<td>" . $bil++ . "</td>";
                    echo "<td>" . $data_nama . "</td>";
                    echo "<td>" . $data_matric . "</td>";
                    echo "<td>" . $data_subjek . "</td>";
                    echo "<td>";
                        echo "<a href=\"update.php?id=" . $data_id . "\">Update</a> ";
                        echo "<a href=\"delete.php?id=" . $data_id . "\" onclick=\"return confirm('Delete this item?')\">Delete</a>";
                    echo "</td>";
                echo "</tr>";
            }

            mysqli_close($con);
        ?>
    </table>
</body>
</html>