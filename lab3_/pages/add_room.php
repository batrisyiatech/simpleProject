<?php
//database configuration 
include("../config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Room</title>
    <!-- Link to external CSS file-->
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

<!-- Navigation menu-->
<div class="navbar">
    <a href="home.php">Home</a>
    <a href="room_list.php">Facilities and Room List</a>
    <a href="add_room.php" class="active">Add New Rooms</a>
</div>

<!-- Main form content -->
<div class="container-sm">
    <h2>Add New Room</h2>
    <br><br>
    <!-- Add room form -->
    <form method="POST" action="../process/add_room_process.php">
        <!-- Room number input -->
        <div class="form-group">
            <label for="roomNumber">Room Name:</label>
            <input type="text" id="roomNumber" name="roomNumber" required>
        </div>

        <!-- Room type selection -->
        <div class="form-group">
            <label for="roomName">Room Type:</label>
            <select id="roomName" name="roomName" required>
                <option value="">-- Select Room Type --</option>
                <?php
                    // Retrieve all room types from database 
                    $sql = "SELECT typeID, typeName FROM lkptype";
                    $result = mysqli_query($con, $sql);
                    
                    // Loop through room types and display as options
                    while($row = mysqli_fetch_array($result)) {
                        echo "<option value='".$row['typeName']."'>".$row['typeName']."</option>";
                    }
                ?>
            </select>
        </div>

        <!-- Facility selection-->
        <div class="form-group">
            <label for="facility">Facility:</label>
            <select id="facility" name="facility" required>
                <option value="">-- Select Facility --</option>
                <?php
                    // Retrieve all facilities from lkpfacility table
                    $sql = "SELECT facilityID, facilityName FROM lkpfacility ORDER BY facilityID";
                    $result = mysqli_query($con, $sql);
                    
                    // Loop through facilities and display as options
                    while($row = mysqli_fetch_array($result)) {
                        echo "<option value='".$row['facilityID']."'>".$row['facilityName']."</option>";
                    }
                ?>
            </select>
        </div>

        <!-- Price input-->
        <div class="form-group">
            <label for="price">Price (RM):</label>
            <input type="number" id="price" name="price" step="0.01" required>
        </div>

        <!-- Submit button only -->
        <div style="text-align: center;">
            <button type="submit" name="submit">Save</button>
        </div>
    </form>
</div>

<?php
// Close database connection   
mysqli_close($con);
?>

</body>
</html>