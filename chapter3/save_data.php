<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Save Data to The Database</title>
</head>
<body>
    
    <?php
        include("conn.php");

        $nama = $_POST['nama'];
        $matric = $_POST['matric'];
        $subjek = $_POST['subjek'];

        $sql_insert = "INSERT INTO `pelajar` (`nama`,`matric`,`subjek`) VALUES('$nama','$matric','$subjek')";
        $res = mysqli_query($con,$sql_insert);
    ?>

    <table>
        <tr>
            <th>Bil.</th>
            <th>Nama</th>
            <th>Matric</th>
            <th>Subjek</th>
        </tr>

        <?php
            $sql_display = "SELECT * FROM pelajar";
            $res_display = mysqli_query($con,$sql_display);
            $bil = 1;

            while($row = mysqli_fetch_array($res_display))
            {
                $data_nama = $row[1];
                $data_matric = $row[2];
                $data_subjek = $row[3];

                echo "<tr>";
                    echo"<td>";
                        echo $bil++;
                    echo "</td>"; echo "<td>";
                        echo $data_nama;
                    echo"</td>";

                    echo"<td>";
                        echo $data_matric;
                    echo"</td>";

                    echo"<td>";
                        echo $data_subjek;
                    echo"</td>";
                echo "</tr>";
            }

            mysqli_close($con); //close connection
        ?>
    </table>
</body>
</html>