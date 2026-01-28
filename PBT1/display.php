<?php
// Start session
session_start();

// Check if user is logged in
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Check if bookings array exists
$bookings = isset($_SESSION['bookings']) ? $_SESSION['bookings'] : array();

// Calculate grand total
$grandTotal = 0;
foreach($bookings as $booking) {
    $grandTotal += $booking['totalPrice'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking List</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .display-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: center;
        }
        .table-container {
            overflow-x: auto;
        }
        .btn-logout {
            background: #dc3545;
            border: none;
        }
        .btn-new-booking {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .grand-total {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        .no-bookings {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="display-container">
            <div class="header-section">
                <h2>🎬 Cinema Booking List</h2>
                <p class="mb-0">User: <?php echo htmlspecialchars($_SESSION['username']); ?></p>
            </div>
            
            <?php if(count($bookings) > 0): ?>
            <div class="table-container">
                <table class="table table-striped table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No.</th>
                            <th>Movie</th>
                            <th>Seat Type</th>
                            <th>Number of Seats</th>
                            <th>Extras</th>
                            <th>Seat Price (RM)</th>
                            <th>Extra Price (RM)</th>
                            <th>Total Price (RM)</th>
                            <th>Booking Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $counter = 1;
                        foreach($bookings as $booking): 
                        ?>
                        <tr>
                            <td><?php echo $counter++; ?></td>
                            <td><?php echo htmlspecialchars($booking['movie']); ?></td>
                            <td><?php echo htmlspecialchars($booking['seatType']); ?></td>
                            <td><?php echo htmlspecialchars($booking['numSeats']); ?></td>
                            <td>
                                <?php 
                                if(!empty($booking['extras'])) {
                                    echo htmlspecialchars(implode(', ', $booking['extras']));
                                } else {
                                    echo 'None';
                                }
                                ?>
                            </td>
                            <td><?php echo number_format($booking['seatPrice'], 2); ?></td>
                            <td><?php echo number_format($booking['extraPrice'], 2); ?></td>
                            <td><strong><?php echo number_format($booking['totalPrice'], 2); ?></strong></td>
                            <td><?php echo htmlspecialchars($booking['bookingTime']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="grand-total">
                <div class="row">
                    <div class="col-md-8">
                        <h4>Grand Total:</h4>
                    </div>
                    <div class="col-md-4 text-end">
                        <h4 class="text-success"><strong>RM <?php echo number_format($grandTotal, 2); ?></strong></h4>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <small class="text-muted">Total Bookings: <?php echo count($bookings); ?></small>
                    </div>
                </div>
            </div>
            
            <?php else: ?>
            <div class="no-bookings">
                <h4>No bookings yet!</h4>
                <p>Start by making your first booking.</p>
            </div>
            <?php endif; ?>
            
            <div class="d-grid gap-2 mt-4">
                <a href="cinemaBooking.php" class="btn btn-primary btn-lg btn-new-booking">Make New Booking</a>
                <a href="logout.php" class="btn btn-danger btn-lg btn-logout">Logout</a>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>