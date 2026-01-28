<?php
// Include database configuration 
include("../config.php");

// Get the room ID from URL parameter using prepared statement
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id == 0) {
    die("Invalid room ID");
}

// Use prepared statement to prevent SQL injection
$sql = "SELECT roomID, roomNumber, roomType, price, status, facility
        FROM tblrooms 
        WHERE roomID = ?";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Fetch the result 
$row = mysqli_fetch_array($result);

if(!$row) {
    die("Room not found");
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Room</title>
    <!-- Link to external CSS file-->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- Header Section -->
<div style="text-align: center; padding: 50px 20px; margin-bottom: 0;">
    <div style="color: white;">
        <h1 style="margin: 0; font-size: 48px; font-weight: bold; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0,0,0,0.8);">Hotel Malaya</h1>
        <p style="margin: 10px 0 0 0; font-size: 16px; letter-spacing: 3px; font-weight: 300; text-shadow: 1px 1px 2px rgba(0,0,0,0.8);">HOTEL ROOM MANAGEMENT SYSTEM</p>
    </div>
</div>

<!-- Navigation menu-->
<div class="navbar">
    <a href="home.php">Home</a>
    <a href="room_list.php">Facilities and Room List</a>
    <a href="add_room.php">Add New Rooms</a>
</div>

<!-- Main form content-->
<div class="container-sm">
    <h2>Update Room Information</h2> <br>
    
    <!-- Update room form-->
    <form method="POST" action="../process/update_room_process.php">
        <!-- Room number input - displays current value-->
        <div class="form-group">
            <label for="roomNumber">Room Number:</label>
            <input type="text" id="roomNumber" name="roomNumber" value="<?php echo htmlspecialchars($row['roomNumber']); ?>" required>
        </div>

        <!-- Room type selection - pre-select current value-->
        <div class="form-group">
            <label for="roomType">Room Type:</label>
            <select id="roomType" name="roomType" required>
                <option value="">-- Select Room Type --</option>
                <?php
                    $sql_types = "SELECT typeID, typeName FROM lkptype ORDER BY typeID";
                    $result_types = mysqli_query($con, $sql_types);
                    
                    while($type_row = mysqli_fetch_array($result_types)) {
                        $selected = ($type_row['typeID'] == $row['roomType']) ? 'selected' : '';
                        echo "<option value='".$type_row['typeID']."' $selected>".$type_row['typeName']."</option>";
                    }
                ?>
            </select>
        </div>

        <!-- Price input - displays current value-->
        <div class="form-group">
            <label for="price">Price (RM):</label>
            <input type="number" id="price" name="price" step="0.01" value="<?php echo htmlspecialchars($row['price']); ?>" required>
        </div>

        <!-- Facility selection - pre-select current value-->
        <div class="form-group">
            <label for="facility">Facility:</label>
            <select id="facility" name="facility" required>
                <option value="">-- Select Facility --</option>
                <?php
                    // Retrieve all facilities from database
                    $sql_facilities = "SELECT facilityID, facilityName FROM lkpfacility ORDER BY facilityID";
                    $result_facilities = mysqli_query($con, $sql_facilities);
                    
                    // Loop through facilities and display as options
                    while($fac_row = mysqli_fetch_array($result_facilities)) {
                        // Pre-select the current facility
                        $selected = ($fac_row['facilityID'] == $row['facility']) ? 'selected' : '';
                        echo "<option value='".$fac_row['facilityID']."' $selected>".$fac_row['facilityName']."</option>";
                    }
                ?>
            </select>
        </div>

        <!-- Status selection - pre-select current value -->
        <div class="form-group">
            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="1" <?php if($row['status'] == 1) echo 'selected'; ?>>Available</option>
                <option value="2" <?php if($row['status'] == 2) echo 'selected'; ?>>Booked</option>
                <option value="3" <?php if($row['status'] == 3) echo 'selected'; ?>>Maintenance</option>
            </select>
        </div>

        <!-- Hidden field to pass room ID to POST-->
        <input type="hidden" name="roomID" value="<?php echo $id; ?>">

        <!-- Update and Cancel buttons-->
        <div class="btn-group">
            <button type="submit" name="update">Update</button>
        </div>
    </form>
</div>

<?php
// Close database connection 
mysqli_close($con);
?>

</body>
</html>