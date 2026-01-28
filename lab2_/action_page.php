<?php
    // Define the associative array for food items and prices (Table 1)
    $foodPrices = array(
        "Nasi Lemak" => 5.00,
        "Burger" => 7.00,
        "Pizza" => 12.00,
        "Fried Rice" => 6.50
    );

    // Function 1: Format add-ons list into a string using implode()
    function getFormattedAddOns($addons) {
        if (empty($addons)) {
            return "None";
        }
        return implode(", ", $addons);
    }

    // Function 2: Calculate total price based on selected food and quantity
    function calculateTotalPrice($food, $quantity, $prices): float|int {
        if (isset($prices[$food])) {
            return $prices[$food] * $quantity;
        }
        return 0;
    }
?>


<?php
    // Function 3: Display the order summary neatly
    function displayOrderSummary($name, $contact, $food, $quantity, $addons, $prices) {
        echo "<div class='order-summary'>";
        echo "<h2>ORDER SUMMARY</h2>";
        echo "<hr>";
        
        // Display customer name in uppercase
        echo "<p><strong>Customer Name:</strong> " . strtoupper($name) . "</p>";
        echo "<p><strong>Contact Number:</strong> " . $contact . "</p>";
        echo "<p><strong>Food Item:</strong> " . $food . "</p>";
        echo "<p><strong>Quantity:</strong> " . $quantity . "</p>";
        
        // Add-ons
        $formattedAddons = getFormattedAddOns($addons);
        echo "<p><strong>Add-ons:</strong> " . $formattedAddons . "</p>";
        
        // Total Price
        $totalPrice = calculateTotalPrice($food, $quantity, $prices);
        echo "<p><strong>Total Price:</strong> RM " . number_format($totalPrice, 2) . "</p>";
        
        echo "</div>";
    }


    // Process form data when submitted
    if ($_POST) {
        // Retrieve form data using $_POST
        $customerName = $_POST['name'];
        $contactNumber = $_POST['contact'];
        $selectedFood = $_POST['food'];
        $orderQuantity = (int)$_POST['quantity'];
        
        // Handle add-ons (numeric array) - check if any add-ons were selected
        $selectedAddons = array();
        if (isset($_POST['addons'])) {
            $selectedAddons = $_POST['addons']; // This is already a numeric array
        }
        
        // Display the order summary using the function
        displayOrderSummary($customerName, $contactNumber, $selectedFood, $orderQuantity, $selectedAddons, $foodPrices);
    }
?>