<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Testing database connection...<br>";

// Try different hosts
$hosts = ['localhost', '127.0.0.1', 'localhost:/tmp/mysql.sock'];
$username = 'hp_40355900';
$password = 'ss2gW@8qfHNwxcR';
$dbname = 'hp_40355900_complaintsystem';

foreach ($hosts as $host) {
    echo "<br>Trying: $host ... ";
    $conn = @new mysqli($host, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        echo "❌ Failed: " . $conn->connect_error;
    } else {
        echo "✅ SUCCESS!";
        $conn->close();
        break;
    }
}
?>