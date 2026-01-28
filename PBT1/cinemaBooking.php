<?php
// Start session
session_start();

// Check if user is logged in
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Initialize bookings array in session if not exists
if(!isset($_SESSION['bookings'])) {
    $_SESSION['bookings'] = array();
}

// Track first login and last visit
if(!isset($_SESSION['first_login'])) {
    $_SESSION['first_login'] = true;
    $_SESSION['last_visit'] = date('Y-m-d H:i:s');
} else {
    $_SESSION['first_login'] = false;
    // Update last visit time
    $_SESSION['last_visit'] = date('Y-m-d H:i:s');
}

// Function to calculate seat price
function calcSeatPrice($seatType, $numSeats) {
    $prices = array(
        'Standard' => 15,
        'Premium' => 25,
        'VIP' => 40
    );
    return $prices[$seatType] * $numSeats;
}

// Function to calculate extra price
function calcExtraPrice($extras) {
    $total = 0;
    $prices = array(
        'Popcorn' => 8,
        'Drink' => 5
    );
    
    if(is_array($extras)) {
        foreach($extras as $extra) {
            if(isset($prices[$extra])) {
                $total += $prices[$extra];
            }
        }
    }
    return $total;
}

// Function to calculate total price
function calcTotalPrice($seatPrice, $extraPrice) {
    return $seatPrice + $extraPrice;
}

// Process form submission
if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $movie = filter_input(INPUT_POST, 'movie', FILTER_SANITIZE_STRING);
    $seatType = filter_input(INPUT_POST, 'seatType', FILTER_SANITIZE_STRING);
    $numSeats = filter_input(INPUT_POST, 'numSeats', FILTER_VALIDATE_INT);
    $extras = isset($_POST['extras']) ? $_POST['extras'] : array();
    
    // Validate all required fields
    if(!empty($movie) && !empty($seatType) && $numSeats > 0) {
        // Calculate prices
        $seatPrice = calcSeatPrice($seatType, $numSeats);
        $extraPrice = calcExtraPrice($extras);
        $totalPrice = calcTotalPrice($seatPrice, $extraPrice);
        
        // Store booking in session array
        $booking = array(
            'movie' => $movie,
            'seatType' => $seatType,
            'numSeats' => $numSeats,
            'extras' => $extras,
            'seatPrice' => $seatPrice,
            'extraPrice' => $extraPrice,
            'totalPrice' => $totalPrice,
            'bookingTime' => date('Y-m-d H:i:s')
        );
        
        $_SESSION['bookings'][] = $booking;
        
        // Redirect to display page
        header("Location: display.php");
        exit();
    }
}

// Get current date and time (1 hour ahead)
$currentDateTime = date('Y-m-d H:i:s', strtotime('+1 hour'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema Booking</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .booking-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
        }
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .form-label {
            font-weight: bold;
            color: #333;
        }
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-logout {
            background: #dc3545;
            border: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="booking-container">
            <div class="header-section">
                <h2 class="mb-3">🎬 Cinema Ticket Booking</h2>
                <p class="mb-2"><strong>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</strong></p>
                <p class="mb-2">Current Date & Time: <?php echo $currentDateTime; ?></p>
                
                <?php if($_SESSION['first_login']): ?>
                <div class="alert alert-success mt-3 mb-0">
                    <strong>Welcome!</strong> This is your first time logging in.
                </div>
                <?php else: ?>
                <div class="alert alert-info mt-3 mb-0">
                    <strong>Welcome back!</strong> Your last visit was on: <?php echo htmlspecialchars($_SESSION['last_visit']); ?>
                </div>
                <?php endif; ?>
            </div>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" id="bookingForm">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="movie" class="form-label">Select Movie</label>
                        <select class="form-select" id="movie" name="movie" required>
                            <option value="">Choose a movie...</option>
                            <option value="Avatar: The Way of Water">Avatar: The Way of Water</option>
                            <option value="Top Gun: Maverick">Top Gun: Maverick</option>
                            <option value="Spider-Man: No Way Home">Spider-Man: No Way Home</option>
                            <option value="Avengers: Endgame">Avengers: Endgame</option>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="seatType" class="form-label">Seat Type</label>
                        <select class="form-select" id="seatType" name="seatType" required>
                            <option value="">Choose seat type...</option>
                            <option value="Standard">Standard (RM 15)</option>
                            <option value="Premium">Premium (RM 25)</option>
                            <option value="VIP">VIP (RM 40)</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="numSeats" class="form-label">Number of Seats</label>
                    <input type="number" class="form-control" id="numSeats" name="numSeats" min="1" max="10" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Extra Items</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="extras[]" value="Popcorn" id="popcorn">
                        <label class="form-check-label" for="popcorn">
                            Popcorn (RM 8)
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="extras[]" value="Drink" id="drink">
                        <label class="form-check-label" for="drink">
                            Drink (RM 5)
                        </label>
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg btn-submit">Book Now</button>
                    <a href="display.php" class="btn btn-info btn-lg">View All Bookings</a>
                    <a href="logout.php" class="btn btn-danger btn-lg btn-logout">Logout</a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Client-side validation
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            const movie = document.getElementById('movie').value;
            const seatType = document.getElementById('seatType').value;
            const numSeats = document.getElementById('numSeats').value;
            
            if(!movie || !seatType || !numSeats || numSeats < 1) {
                e.preventDefault();
                alert('Please fill in all required fields!');
                return false;
            }
        });
    </script>
</body>
</html>