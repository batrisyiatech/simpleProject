<?php
// Include database configuration
include("../config.php");

// Check if form is submitted
if(isset($_POST['update'])) {
    // Get form data
    $roomID = (int)$_POST['roomID'];  
    $roomNumber = $_POST['roomNumber'];
    $roomType = (int)$_POST['roomType'];  
    $price = $_POST['price'];
    $facility = (int)$_POST['facility'];  
    $status = (int)$_POST['status'];
    
    // Use prepared statement to prevent SQL injection
    $sql = "UPDATE tblrooms 
            SET roomNumber = ?, 
                roomType = ?,  
                price = ?, 
                facility = ?, 
                status = ? 
            WHERE roomID = ?";
    
    $stmt = mysqli_prepare($con, $sql);
    
    if($stmt) {
        // Bind parameters - changed to "sidiii" because roomType is INT
        mysqli_stmt_bind_param($stmt, "sidiii", $roomNumber, $roomType, $price, $facility, $status, $roomID);
        
        // Execute the statement
        if(mysqli_stmt_execute($stmt)) {
            // Success - redirect to home page
            mysqli_stmt_close($stmt);
            mysqli_close($con);
            
            echo "<script>";
            echo "alert('Room updated successfully!');";
            echo "window.location.href='../pages/home.php';";
            echo "</script>";
        } else {
            // Error executing query
            echo "<script>";
            echo "alert('Error updating room: " . mysqli_error($con) . "');";
            echo "window.location.href='../pages/update_room.php?id=".$roomID."';";
            echo "</script>";
        }
        
        mysqli_stmt_close($stmt);
    } else {
        // Error preparing statement
        echo "<script>";
        echo "alert('Error preparing statement: " . mysqli_error($con) . "');";
        echo "window.location.href='../pages/home.php';";
        echo "</script>";
    }
    
    mysqli_close($con);
} else {
    // Form not submitted properly - redirect to home
    header("Location: ../pages/home.php");
    exit();
}
?>