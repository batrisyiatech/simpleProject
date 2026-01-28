<?php
// Start session
session_start();

// Destroy all session variables
session_unset();

// Destroy the session
session_destroy();

// Clear the last visit cookie by setting expiration time to the past
setcookie('last_visit', '', time() - 3600, "/");

// Redirect to login page
header("Location: login.php");
exit();
?>