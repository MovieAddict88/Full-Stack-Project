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

// Get the booking ID and payment method from the URL
$booking_id = $_GET['id'];
$payment_method = $_GET['method'];

// Get the booking from the database
$sql = "SELECT * FROM bookings WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

// Get the user from the database
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// If the payment method is manual
if ($payment_method === 'manual') {
    // Insert the payment into the database
    $sql = "INSERT INTO payments (booking_id, amount, payment_method, status) VALUES (?, ?, ?, 'pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ids', $booking_id, $booking['total_price'], $payment_method);
    $stmt->execute();

    // Redirect to the dashboard
    header('Location: dashboard.php');
    exit;
}

// If the payment method is PayMongo
if (strpos($payment_method, 'paymongo_') === 0) {
    // Include the PayMongo library
    require_once ROOT_PATH . '/includes/paymongo/PayMongo.php';

    // Set the PayMongo API key
    PayMongo::setApiKey(PAYMONGO_SECRET_KEY);

    // Create a source
    $source = \PayMongo\Source::create([
        'type' => str_replace('paymongo_', '', $payment_method),
        'amount' => $booking['total_price'] * 100,
        'currency' => 'PHP',
        'redirect' => [
            'success' => 'http://' . $_SERVER['HTTP_HOST'] . '/user/payment_success.php?id=' . $booking_id,
            'failed' => 'http://' . $_SERVER['HTTP_HOST'] . '/user/payment_failed.php?id=' . $booking_id,
        ],
        'billing' => [
            'name' => $user['name'],
            'email' => $user['email'],
        ],
    ]);

    // Insert the payment into the database
    $sql = "INSERT INTO payments (booking_id, amount, payment_method, transaction_id, status) VALUES (?, ?, ?, ?, 'pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('idss', $booking_id, $booking['total_price'], $payment_method, $source->id);
    $stmt->execute();

    // Redirect to the PayMongo checkout URL
    header('Location: ' . $source->redirect->checkout_url);
    exit;
}

// If the payment method is PayPal
if ($payment_method === 'paypal') {
    // TODO: Implement PayPal payment integration
    // For now, we will just insert the payment as pending
    $sql = "INSERT INTO payments (booking_id, amount, payment_method, status) VALUES (?, ?, ?, 'pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ids', $booking_id, $booking['total_price'], $payment_method);
    $stmt->execute();

    // Redirect to the dashboard
    header('Location: dashboard.php');
    exit;
}
?>