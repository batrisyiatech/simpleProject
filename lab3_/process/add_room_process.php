<?php
include("../config.php");

if(isset($_POST['submit'])) {
    $roomNumber = $_POST['roomNumber'];
    $roomName = $_POST['roomName']; // This is the typeName from the form
    $price = $_POST['price'];
    $facility = $_POST['facility'];
    
    // Status automatically set to Available (1)
    $statusInt = 1;
    
    // Get the typeID based on the typeName selected
    $sql_type = "SELECT typeID FROM lkptype WHERE typeName = ?";
    $stmt_type = mysqli_prepare($con, $sql_type);
    mysqli_stmt_bind_param($stmt_type, "s", $roomName);
    mysqli_stmt_execute($stmt_type);
    $result_type = mysqli_stmt_get_result($stmt_type);
    $type_row = mysqli_fetch_array($result_type);
    $roomType = $type_row['typeID'];
    mysqli_stmt_close($stmt_type);
    
    // Use prepared statement to prevent SQL injection
    $sql = "INSERT INTO tblrooms (roomNumber, roomName, roomType, price, facility, status) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ssidii", $roomNumber, $roomName, $roomType, $price, $facility, $statusInt);
    
    if(mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        echo "<script>";
        echo "alert('Room added successfully!');";
        echo "window.location.href='../pages/home.php';";
        echo "</script>";
    } else {
        echo "<script>";
        echo "alert('Error: " . mysqli_error($con) . "');";
        echo "window.location.href='../pages/add_room.php';";
        echo "</script>";
    }
    
    mysqli_stmt_close($stmt);
}

mysqli_close($con);
?>