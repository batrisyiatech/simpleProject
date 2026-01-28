<?php
// Include database configuration
include("../config.php");

// Get room ID from URL
$roomID = isset($_GET['id']) ? (int)$_GET['id'] : 0; 

if($roomID == 0) {
    echo "<script>";
    echo "alert('Invalid room ID');";
    echo "window.location.href='../pages/home.php';";
    echo "</script>";
    exit();
}

// Use prepared statement to prevent SQL injection
$sql = "DELETE FROM tblrooms WHERE roomID = ?";

$stmt = mysqli_prepare($con, $sql);

if($stmt) {
    // Bind parameter
    mysqli_stmt_bind_param($stmt, "i", $roomID);
    
    // Execute the statement
    if(mysqli_stmt_execute($stmt)) {
        // Success - redirect to home page
        mysqli_stmt_close($stmt);
        mysqli_close($con);
        
        echo "<script>";
        echo "alert('Room deleted successfully!');";
        echo "window.location.href='../pages/home.php';";
        echo "</script>";
    } else {
        // Error executing query
        echo "<script>";
        echo "alert('Error deleting room: " . mysqli_error($con) . "');";
        echo "window.location.href='../pages/home.php';";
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
?>