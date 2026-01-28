<?php
// Start session (Topic 2.7 - Session)
session_start();

// Database configuration (Topic 3.2.1 - Database Connection)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "complaintsystemdb";

// Create connection (Topic 3.2.1 - MySQLi Connection)
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection (Topic 2.3.10 - IF statement)
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* =============================================
   FUNCTION 1: Generate Report ID
   Topic: 2.5 - User Defined Function
   Purpose: Create unique report ID (CMP + timestamp)
   ============================================= */
function generateReportID() {
    // Get current date & time (Topic 2.3 - date() function)
    $timestamp = date("YmdHis"); // Format: 20251103145030
    
    // Concatenation (Topic 2.3.8 - Concatenation Operator)
    $reportID = "CMP" . $timestamp;
    
    return $reportID;
}

/* =============================================
   FUNCTION 2: Sanitize Input
   Topic: 2.8 - Secure Coding (Input Filtering)
   Purpose: Clean user input to prevent XSS attacks
   ============================================= */
function sanitizeInput($data) {
    $data = trim($data);           // Remove whitespace
    $data = stripslashes($data);   // Remove slashes
    $data = htmlspecialchars($data); // Convert special chars
    return $data;
}

/* =============================================
   FUNCTION 3: Validate Input
   Topic: 2.6.5 - Server Side Validation
   Purpose: Check if input data is correct format
   ============================================= */
function validateInput($data, $type) {
    // Switch statement (Topic 2.3.10 - SWITCH)
    switch($type) {
        case 'name':
            // Name must be at least 3 characters (Topic 2.4 - strlen)
            if (strlen($data) < 3) {
                return false;
            }
            return true;
            
        case 'matric':
            // Matric must be exactly 12 characters (Topic 2.4 - String)
            if (strlen($data) !== 12) {
                return false;
            }
            return true;
            
        case 'description':
            // Description must be at least 20 characters
            if (strlen($data) < 20) {
                return false;
            }
            return true;
            
        default:
            return true;
    }
}

/* =============================================
   MAIN PROCESSING
   Topic: 2.6.3 - POST Method
   ============================================= */

// Check if form submitted using POST (Topic 2.6.3)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Initialize error array (Topic 2.4.5 - Array)
    $errors = array();
    
    // Get form data using $_POST (Topic 2.6.4 - Retrieve Form Data)
    $studentName = sanitizeInput($_POST['studentName']);
    $matricNumber = sanitizeInput($_POST['matricNumber']);
    $department = sanitizeInput($_POST['department']);
    $category = sanitizeInput($_POST['category']);
    $description = sanitizeInput($_POST['description']);
    $anonymous = sanitizeInput($_POST['anonymous']);
    
    /* =============================================
       SERVER-SIDE VALIDATION
       Topic: 2.6.5 - Server Side Validation
       ============================================= */
    
    // Validate Student Name (Topic 2.3.10 - IF...ELSE)
    if (empty($studentName)) {
        $errors[] = "Student Name is required";
    } elseif (!validateInput($studentName, 'name')) {
        $errors[] = "Student Name must be at least 3 characters";
    }
    
    // Validate Matric Number
    if (empty($matricNumber)) {
        $errors[] = "Matric Number is required";
    } elseif (!validateInput($matricNumber, 'matric')) {
        $errors[] = "Matric Number must be exactly 12 characters";
    }
    
    // Validate Department
    if (empty($department)) {
        $errors[] = "Department is required";
    }
    
    // Validate Category
    if (empty($category)) {
        $errors[] = "Category is required";
    }
    
    // Validate Description
    if (empty($description)) {
        $errors[] = "Description is required";
    } elseif (!validateInput($description, 'description')) {
        $errors[] = "Description must be at least 20 characters";
    }
    
    // Validate Anonymous
    if (empty($anonymous)) {
        $errors[] = "Anonymous option is required";
    }
    
    /* =============================================
       IF VALIDATION FAILS - Show Errors
       Topic: 2.4.7 - Array count()
       ============================================= */
    if (count($errors) > 0) {
        echo "<!DOCTYPE html>";
        echo "<html><head><title>Error</title>";
        echo "<link rel='stylesheet' href='style.css'></head><body>";
        echo "<div class='container'>";
        echo "<h2 style='color: red;'>Validation Error</h2>";
        echo "<ul>";
        
        // Loop through errors (Topic 2.3.10 - FOREACH loop)
        foreach ($errors as $error) {
            echo "<li>" . $error . "</li>";
        }
        
        echo "</ul>";
        echo "<a href='javascript:history.back()' class='back-btn'>Go Back</a>";
        echo "</div></body></html>";
        exit();
    }
    
    /* =============================================
       IF VALIDATION SUCCESS - Save to Database
       Topic: 3.2.3 - Insert Data into Database
       ============================================= */
    
    // Generate Report ID (Call function - Topic 2.5)
    $reportID = generateReportID();
    
    // Get current date & time (Topic 2.3 - date function)
    $submittedDate = date("Y-m-d H:i:s");
    
    // Prepare SQL statement - Prevent SQL Injection (Topic 2.8 - SQL Injection Prevention)
    $sql = "INSERT INTO complaints (report_id, student_name, matric_number, department, category, description, anonymous, submitted_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    // Prepared statement (Topic 2.8 - Secure Coding)
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $reportID, $studentName, $matricNumber, $department, $category, $description, $anonymous, $submittedDate);
    
    // Execute statement (Topic 3.2.7 - Execute SQL)
    if ($stmt->execute()) {
        
        /* =============================================
           FILE LOGGING - Save to CSV
           Topic: 4.1 - File and Directory Handling
           ============================================= */
        
        // Create logs directory if not exists (Topic 4.1 - Create Directory)
        $logDir = "logs";
        if (!file_exists($logDir)) {
            mkdir($logDir, 0755, true); // Create folder with permission
        }
        
        // Log file path
        $logFile = $logDir . "/complaints.csv";
        
        // Check if file exists (Topic 4.1 - Check file existence)
        $fileExists = file_exists($logFile);
        
        // Open file for appending (Topic 4.1.2 - fopen)
        $file = fopen($logFile, "a");
        
        if ($file) {
            // If file is new, add CSV header (Topic 2.3.10 - IF statement)
            if (!$fileExists) {
                $header = array("Report ID", "Student Name", "Matric Number", "Department", "Category", "Description", "Anonymous", "Submitted Date");
                fputcsv($file, $header); // Write header (Topic 4.1.2 - fwrite)
            }
            
            // Prepare data for CSV (Topic 2.4.7 - Array)
            $csvData = array(
                $reportID,
                $studentName,
                $matricNumber,
                $department,
                $category,
                $description,
                $anonymous,
                $submittedDate
            );
            
            // Write to CSV file (Topic 4.1.2 - fputcsv)
            fputcsv($file, $csvData);
            
            // Close file (Topic 4.1.2 - fclose)
            fclose($file);
        }
        
        /* =============================================
           SUCCESS MESSAGE
           ============================================= */
        echo "<!DOCTYPE html>";
        echo "<html><head><title>Success</title>";
        echo "<link rel='stylesheet' href='style.css'></head><body>";
        echo "<div class='success-container'>";
        echo "<div class='success-icon'>✓</div>";
        echo "<h2 style='color: #4caf50;'>Complaint Submitted!</h2>";
        echo "<p>Your complaint has been recorded.</p>";
        
        // Display Report ID (Topic 2.3 - echo statement)
        echo "<div class='report-id'>Report ID: " . $reportID . "</div>";
        
        // Display info (Topic 2.3.8 - Concatenation)
        echo "<div style='text-align: left; margin: 20px 0;'>";
        echo "<strong>Date:</strong> " . date("d/m/Y H:i:s") . "<br>";
        echo "<strong>Department:</strong> " . $department . "<br>";
        echo "<strong>Category:</strong> " . $category . "<br>";
        echo "<strong>Anonymous:</strong> " . $anonymous . "<br>";
        echo "</div>";
        
        // Buttons
        echo "<a href='complaint_form.php' class='btn'>Submit Another</a> ";
        echo "<a href='index.php' class='btn' style='background: #757575;'>Home</a>";
        
        echo "</div></body></html>";
        
    } else {
        // Database error (Topic 2.3.10 - ELSE)
        echo "Error: " . $stmt->error;
    }
    
    // Close statement (Topic 3.2.1 - Close connection)
    $stmt->close();
    
} else {
    // If accessed directly without POST, redirect
    header("Location: complaint_form.php");
    exit();
}

// Close database connection (Topic 3.2.1)
$conn->close();
?>