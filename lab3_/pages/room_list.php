<?php
//database configuration
include("../config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Room List</title>
    <!-- Link to external CSS file  -->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- Header Section with Background Image-->
<div style="text-align: center; padding: 50px 20px; margin-bottom: 0;">
    <!-- Text content -->
    <div style="color: white;">
        <h1 style="margin: 0; font-size: 48px; font-weight: bold; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0,0,0,0.8);">Hotel Malaya</h1>
        <p style="margin: 10px 0 0 0; font-size: 16px; letter-spacing: 3px; font-weight: 300; text-shadow: 1px 1px 2px rgba(0,0,0,0.8);">HOTEL ROOM MANAGEMENT SYSTEM</p>
    </div>
</div>

<!-- Navigation-->
<div class="navbar">
    <a href="home.php">Home</a>
    <a href="room_list.php" class="active">Facilities and Room List</a>
    <a href="add_room.php">Add New Rooms</a>
</div>

<!-- Main content-->
<div class="container">
    
    <!-- ROOMS LIST TABLE -->
    <h2>Rooms List</h2>
    <table>
        <tr>
            <th>Room No</th>
            <th>Room Name</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Single</td>
        </tr>
        <tr>
            <td>2</td>
            <td>Double</td>
        </tr>
        <tr>
            <td>3</td>
            <td>Suite</td>
        </tr>
    </table>

    <!-- FACILITIES LIST TABLE -->
    <h2 style="margin-top: 30px;">Facilities List</h2>
    <table>
        <tr>
            <th>Facility No</th>
            <th>Facility Name</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Wifi</td>
        </tr>
        <tr>
            <td>2</td>
            <td>Pool</td>
        </tr>
        <tr>
            <td>3</td>
            <td>Breakfast</td>
        </tr>
    </table>
</div>

<?php
// Close database connection 
mysqli_close($con);
?>

</body>
</html>