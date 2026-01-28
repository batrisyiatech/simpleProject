<?php
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Complaint Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        
        <!-- Header (Topic 2.3 - HTML in PHP) -->
        <div class="header">
            <h1>Complaint Form</h1>
            <p>Submit Your Complaint</p>
        </div>
        
        <!-- Info text -->
        <div class="info-text">
            <strong>Note:</strong> All complaints will be reviewed confidentially.
        </div>
        
        <!-- Form - POST Method (Topic 2.6.3 - POST Method) -->
        <form id="complaintForm" action="submit_complaint.php" method="POST" onsubmit="return validateForm()">
            
            <!-- Student Name (Topic 2.6.1 - Text Input) -->
            <div class="form-group">
                <label>Student Name <span class="required">*</span></label>
                <input type="text" id="studentName" name="studentName" placeholder="Enter your name" required>
                <div class="error-message" id="nameError"></div>
            </div>
            
            <!-- Matric Number - 12 characters (Topic 2.6.1 - Text Input) -->
            <div class="form-group">
                <label>Matric Number <span class="required">*</span></label>
                <input type="text" id="matricNumber" name="matricNumber" 
                    placeholder="e.g., A123456789012" 
                    maxlength="12" required>
                <div class="error-message" id="matricError"></div>
            </div>
            
            <!-- Department (Topic 2.6.1 - Dropdown/Select) -->
            <div class="form-group">
                <label>Department <span class="required">*</span></label>
                <select id="department" name="department" required>
                    <option value="">-- Select --</option>
                    <option value="JTMK">JTMK</option>
                    <option value="JKE">JKE</option>
                    <option value="JP">JP</option>
                </select>
                <div class="error-message" id="deptError"></div>
            </div>
            
            <!-- Category (Topic 2.6.1 - Dropdown) -->
            <div class="form-group">
                <label>Category <span class="required">*</span></label>
                <select id="category" name="category" required>
                    <option value="">-- Select --</option>
                    <option value="Bullying">Bullying</option>
                    <option value="Vape">Vaping</option>
                    <option value="Discipline">Discipline</option>
                    <option value="Facility">Facility</option>
                    <option value="Others">Others</option>
                </select>
                <div class="error-message" id="categoryError"></div>
            </div>
            
            <!-- Description (Topic 2.6.1 - Textarea) -->
            <div class="form-group">
                <label>Description <span class="required">*</span></label>
                <textarea id="description" name="description" 
                        placeholder="Describe the incident (min. 20 characters)" 
                        required></textarea>
                <div class="error-message" id="descError"></div>
            </div>
            
            <!-- Anonymous (Topic 2.6.1 - Radio Button) -->
            <div class="form-group">
                <label>Submit as Anonymous? <span class="required">*</span></label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="anonymous" value="Yes" required> Yes
                    </label>
                    <label>
                        <input type="radio" name="anonymous" value="No" required> No
                    </label>
                </div>
                <div class="error-message" id="anonError"></div>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="submit-btn">Submit Complaint</button>
            
        </form>
        
        <br>
        <a href="index.php" class="back-btn">← Back to Home</a>
        
    </div>

    <!-- JavaScript - Client Side Validation (Topic 2.6.5) -->
    <script>
        // Function to validate form (Topic 2.5 - Functions)
        function validateForm() {
            // Variable declaration (Topic 2.3.5 - Variables)
            let isValid = true;
            
            // Clear previous errors
            document.querySelectorAll('.error-message').forEach(function(el) {
                el.style.display = 'none';
            });
            
            // Validate Name - min 3 characters (Topic 2.3.8 - Operators)
            const name = document.getElementById('studentName').value.trim();
            if (name.length < 3) {
                showError('nameError', 'Name must be at least 3 characters');
                isValid = false;
            }
            
            // Validate Matrix Number - exactly 12 characters (Topic 2.4.1 - String)
            const matric = document.getElementById('matricNumber').value.trim();
            if (matric.length !== 12) {
                showError('matricError', 'Matric must be exactly 12 characters');
                isValid = false;
            }
            
            // Validate Department (Topic 2.3.10 - IF statement)
            const dept = document.getElementById('department').value;
            if (dept === '') {
                showError('deptError', 'Please select department');
                isValid = false;
            }
            
            // Validate Category
            const category = document.getElementById('category').value;
            if (category === '') {
                showError('categoryError', 'Please select category');
                isValid = false;
            }
            
            // Validate Description - min 20 characters (Topic 2.4.1 - String Length)
            const desc = document.getElementById('description').value.trim();
            if (desc.length < 20) {
                showError('descError', 'Description must be at least 20 characters');
                isValid = false;
            }
            
            // Validate Anonymous radio button
            const anonRadio = document.querySelector('input[name="anonymous"]:checked');
            if (!anonRadio) {
                showError('anonError', 'Please select Yes or No');
                isValid = false;
            }
            
            return isValid;
        }
        
        // Function to show error message (Topic 2.5 - User Defined Function)
        function showError(elementId, message) {
            const errorElement = document.getElementById(elementId);
            errorElement.textContent = message;
            errorElement.style.display = 'block';
        }
        
        // Real-time validation for Matric Number (Topic 2.4 - String Manipulation)
        document.getElementById('matricNumber').addEventListener('input', function() {
            const value = this.value;
            
            // Conditional styling (Topic 2.3.10 - IF...ELSE)
            if (value.length === 12) {
                this.style.borderColor = '#4caf50'; // Green - correct
            } else if (value.length > 0) {
                this.style.borderColor = '#f44336'; // Red - wrong
            } else {
                this.style.borderColor = '#ddd'; // Gray - empty
            }
        });
    </script>
</body>
</html>