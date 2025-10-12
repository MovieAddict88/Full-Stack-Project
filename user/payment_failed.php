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

// Update the payment status to 'failed'
$sql = "UPDATE payments SET status = 'failed' WHERE booking_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $booking_id);
$stmt->execute();

// Include the header file
require_once ROOT_PATH . '/includes/header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <h1>Payment Failed</h1>
            <p>Your payment has failed. Please try again.</p>
            <a href="payment.php?id=<?php echo $booking_id; ?>" class="btn btn-primary">Try Again</a>
        </div>
    </div>
</div>

<?php
// Include the footer file
require_once ROOT_PATH . '/includes/footer.php';
?>