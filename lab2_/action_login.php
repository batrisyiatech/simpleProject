<?php
    // Function 3: Display the order summary neatly
    function displayOrderSummary($userId, $password) {
        echo "<p><strong>User Id:</strong> " . strtoupper($userId) . "</p>";
        echo "<p><strong>Password:</strong> " . $password . "</p>";

        
        echo "</div>";
    }

    // Process form data when submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Retrieve form data using $_POST
            $userID = $_POST['userId'];
            $userPassword = $_POST['password'];

            // Display the order summary using the function
            displayOrderSummary($userID, $userPassword);
        } else{
            echo "Please go back to login page";
        }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("location:login.php");
        exit();
    }

?>