<?php
// Database connection
$host = "127.0.0.1";      
$user = "root";             
$pass = "";              
$db = "hrms";           // Database name

// Create database connection using mysqli
$con = mysqli_connect($host, $user, $pass, $db);

// Check if connection is successful 
if (!$con) {
    // If connection fails, display error message 
    die("Error: " . mysqli_connect_error());
} else {
    // Connection successful - no output needed 
}
?>