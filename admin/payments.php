<?php
// Start the session
session_start();

// Include the config file
require_once(dirname(__DIR__) . '/config.php');

// If the user is not logged in or is not an admin, redirect to the login page
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../user/login.php');
    exit;
}

// Include the database connection file
require_once ROOT_PATH . '/includes/db_connect.php';

// Get all payments from the database
$sql = "SELECT payments.*, bookings.id AS booking_id FROM payments
        JOIN bookings ON payments.booking_id = bookings.id";
$result = $conn->query($sql);
$payments = $result->fetch_all(MYSQLI_ASSOC);

// Include the header file
require_once ROOT_PATH . '/includes/header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-md-3">
            <div class="list-group">
                <a href="index.php" class="list-group-item list-group-item-action">Dashboard</a>
                <a href="cars.php" class="list-group-item list-group-item-action">Manage Cars</a>
                <a href="bookings.php" class="list-group-item list-group-item-action">Manage Bookings</a>
                <a href="users.php" class="list-group-item list-group-item-action">Manage Users</a>
                <a href="payments.php" class="list-group-item list-group-item-action active">Manage Payments</a>
            </div>
        </div>
        <div class="col-md-9">
            <h1>Manage Payments</h1>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Booking ID</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Transaction ID</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?php echo $payment['id']; ?></td>
                            <td><?php echo $payment['booking_id']; ?></td>
                            <td><?php echo $payment['amount']; ?></td>
                            <td><?php echo $payment['payment_method']; ?></td>
                            <td><?php echo $payment['transaction_id']; ?></td>
                            <td><?php echo $payment['status']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// Include the footer file
require_once ROOT_PATH . '/includes/footer.php';
?>