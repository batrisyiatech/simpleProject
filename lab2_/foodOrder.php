<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Food Order System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="form-container">
        <h1>Online Food Order System</h1>
        
        <!-- HTML Form for food order -->
        <form method="POST" action="action_page.php">
            
            <!-- Customer Name Input -->
            <div class="form-group">
                <label for="name">Customer Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <!-- Contact Number Input -->
            <div class="form-group">
                <label for="contact">Contact Number:</label>
                <input type="tel" id="contact" name="contact" required>
            </div>
            
            <!-- Food Item Selection (Dropdown) -->
            <div class="form-group">
                <label for="food">Select Food Item:</label>
                <select id="food" name="food" required>
                    <option value="">-- Select Food --</option>
                    <option value="Nasi Lemak">Nasi Lemak RM5.00</option>
                    <option value="Burger">Burger RM7.00</option>
                    <option value="Pizza">Pizza RM12.00</option>
                    <option value="Fried Rice">Fried Rice RM6.50</option>
                </select>
            </div>
            
            <!-- Quantity Input -->
            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" min="1" max="10" required>
            </div>
            
            <!-- Add-ons Selection (Checkboxes) -->
            <div class="form-group">
                <label>Add-ons:</label>
                <div class="checkbox-group">
                    <input type="checkbox" id="extra_sauce" name="addons[]" value="Extra Sauce">
                    <label for="extra_sauce" style="display: inline;">Extra Sauce</label><br>
                    
                    <input type="checkbox" id="extra_cheese" name="addons[]" value="Extra Cheese">
                    <label for="extra_cheese" style="display: inline;">Extra Cheese</label><br>
                    
                    <input type="checkbox" id="drinks" name="addons[]" value="Drinks">
                    <label for="drinks" style="display: inline;">Drinks</label><br>
                </div>
            </div>
            
            <!-- Submit Button -->
            <div class="form-group" style="text-align: center;">
                <input type="submit" value="Place Order" class="submit-btn">
            </div>
            
        </form>
    </div>
</body>
</html>
