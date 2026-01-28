<?php
    // Database configuration constants
    define('DB_SERVER', 'localhost');
    define('DB_USERNAME', 'hp_40355900');
    define('DB_PASSWORD', 'ss2gW@8qfHNwxcR');
    define('DB_NAME', 'hp_40355900_complaintsystem');

    // Create database connection
    function getDatabaseConnection() {
        $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
        
        // Check connection
        if ($conn->connect_error) {
            die("Database Connection Failed: " . $conn->connect_error);
        }
        
        // Set charset to UTF-8
        $conn->set_charset("utf8");
        
        return $conn;
    }

    // Function to close database connection
    function closeDatabaseConnection($conn) {
        if ($conn) {
            $conn->close();
        }
    }
?>