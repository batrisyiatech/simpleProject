<?php
    // Prevent direct access
    session_start();
    
    $logFile = "logs/complaints.csv";
    
    // Check if file exists
    if (!file_exists($logFile)) {
        die("Log file not found!");
    }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View CSV Log</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="csv-container">
        <a href="admin.php" class="back-btn">← Back to Admin</a>
        
        <h2>📄 CSV Log File Contents</h2>
        <p>File: <?php echo $logFile; ?></p>
        
        <table class="csv-table">
            <?php
                // Open and read CSV file (Topic 4.1.2 - Read File)
                $file = fopen($logFile, "r");
                
                if ($file) {
                    $rowCount = 0;
                    
                    // Read line by line using fgetcsv() (Topic 4.1.2.c)
                    while (($data = fgetcsv($file)) !== FALSE) {
                        echo "<tr>";
                        
                        foreach ($data as $cell) {
                            if ($rowCount == 0) {
                                // Header row
                                echo "<th>" . htmlspecialchars($cell) . "</th>";
                            } else {
                                // Data rows
                                echo "<td>" . htmlspecialchars($cell) . "</td>";
                            }
                        }
                        
                        echo "</tr>";
                        $rowCount++;
                    }
                    
                    fclose($file); // Close file (Topic 4.1.2.a)
                    
                    echo "<tr><td colspan='100%' style='text-align:center; color: #666; padding: 20px;'>";
                    echo "Total Records: " . ($rowCount - 1); // Minus header
                    echo "</td></tr>";
                    
                } else {
                    echo "<tr><td>Error opening file!</td></tr>";
                }
            ?>
        </table>
    </div>
</body>
</html>