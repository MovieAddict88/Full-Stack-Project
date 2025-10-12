<?php
// Start the session
session_start();

// Include the config file
require_once(dirname(__DIR__) . '/config.php');

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include the database connection file
require_once ROOT_PATH . '/includes/db_connect.php';

// Get the booking ID from the URL
$booking_id = $_GET['id'];

// Get the booking from the database
$sql = "SELECT * FROM bookings WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

// Include the header file
require_once ROOT_PATH . '/includes/header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <h1>Payment</h1>
            <p><strong>Booking ID:</strong> <?php echo $booking['id']; ?></p>
            <p><strong>Total Price:</strong> ₱<?php echo number_format($booking['total_price'], 2); ?></p>
            <hr>
            <h4>Select Payment Method</h4>
            <div class="list-group">
                <a href="pay.php?id=<?php echo $booking_id; ?>&method=paymongo_gcash" class="list-group-item list-group-item-action">Pay with GCash (PayMongo)</a>
                <a href="pay.php?id=<?php echo $booking_id; ?>&method=paymongo_paymaya" class="list-group-item list-group-item-action">Pay with PayMaya (PayMongo)</a>
                <a href="pay.php?id=<?php echo $booking_id; ?>&method=paypal" class="list-group-item list-group-item-action">Pay with PayPal</a>
                <a href="pay.php?id=<?php echo $booking_id; ?>&method=manual" class="list-group-item list-group-item-action">Manual Payment</a>
            </div>
        </div>
    </div>
</div>

<?php
// Include the footer file
require_once ROOT_PATH . '/includes/footer.php';
?>