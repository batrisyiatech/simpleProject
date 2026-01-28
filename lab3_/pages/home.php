<?php
//database configuration
include("../config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hotel Room Management System</title>
    <!-- Link to external CSS file-->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- Header Section with Background Image-->
<div style="text-align: center; padding: 50px 20px; margin-bottom: 0;">
    <!-- Text content -->
    <div style="color: white;">
        <h1><strong>Hotel Malaya</strong></h1>
        <p style="margin: 10px 0 0 0; font-size: 16px; letter-spacing: 3px; font-weight: 300; text-shadow: 1px 1px 2px rgba(0,0,0,0.8);">HOTEL ROOM MANAGEMENT SYSTEM</p>
    </div>
</div>

<!-- Navigation-->
<div class="navbar">
    <a href="home.php"  class="active">Home</a>
    <a href="room_list.php">Facilities and Room List</a>
    <a href="add_room.php">Add New Rooms</a>
</div>

<!-- Main content-->
<div class="container" style="background-color: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
    <?php
        // Retrieve all rooms from database with room type from lkptype table
        $sql = "SELECT tblrooms.roomID, tblrooms.roomNumber, tblrooms.roomName, 
            tblrooms.price, tblrooms.status, tblrooms.facility,
            lkpfacility.facilityName,
            lkptype.typeName
            FROM tblrooms 
            LEFT JOIN lkpfacility ON tblrooms.facility = lkpfacility.facilityID
            LEFT JOIN lkptype ON tblrooms.roomType = lkptype.typeID
            ORDER BY tblrooms.roomID";
        
        $result = mysqli_query($con, $sql);
        
        // Check if there are rooms
        if(mysqli_num_rows($result) > 0) {
            // Display table with rooms
            echo "<table>";
            echo "<tr>";
            echo "<th>Room No</th>";
            echo "<th>Room Name</th>";
            echo "<th>Type</th>";
            echo "<th>Facility</th>";
            echo "<th>Price</th>";
            echo "<th>Status</th>";
            echo "<th>Action</th>";
            echo "</tr>";
            
            // Loop through rooms and display in table
            while($row = mysqli_fetch_array($result)) {
                // Format room number: R-001, R-002, etc
                $formattedRoomNo = 'R-' . str_pad($row['roomID'], 3, '0', STR_PAD_LEFT);
                
                // Determine status color and text
                $status_class = "";
                $status_text = "";
                
                if($row['status'] == 1) {
                    $status_class = "status-available";
                    $status_text = "Available";
                } elseif($row['status'] == 2) {
                    $status_class = "status-booked";
                    $status_text = "Booked";
                } elseif($row['status'] == 3) {
                    $status_class = "status-maintenance";
                    $status_text = "Maintenance";
                }
                
                echo "<tr>";
                echo "<td>".$formattedRoomNo."</td>";
                echo "<td>".$row['roomNumber']."</td>";  // Display roomNumber as Room Name
                echo "<td>".($row['typeName'] ? $row['typeName'] : '-')."</td>";  // Display type from lkptype
                echo "<td>".($row['facilityName'] ? $row['facilityName'] : '-')."</td>";
                echo "<td>RM ".number_format($row['price'], 2)."</td>";
                echo "<td class='".$status_class."'>".$status_text."</td>";
                echo "<td>";
                echo "<a href='update_room.php?id=".$row['roomID']."' class='action-btn btn-edit'>Edit</a>";
                echo "<a href='../process/delete_room_process.php?id=".$row['roomID']."' class='action-btn btn-delete' onclick='return confirm(\"Are you sure you want to delete this room?\");'>Delete</a>";
                echo "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            // No records found
            echo "<div style='text-align: center; padding: 40px 0;'>";
            echo "<h2><strong>Rooms List</strong></h2><br>";
            echo "<h2><strong>No Record Found</strong></h2><br>";
            echo "<p>Welcome to Hotel Room Management System</p><br>";
            echo "<p>Select a menu above to manage your room details, types, and facilities.</p>";
            echo "</div>";
        }
    ?>
</div>

<?php
// Close database connection 
mysqli_close($con);
?>

</body>
</html>