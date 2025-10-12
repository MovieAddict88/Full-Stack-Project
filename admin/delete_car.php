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

// Get the car ID from the URL
$car_id = $_GET['id'];

// Delete the car from the database
$sql = "DELETE FROM cars WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $car_id);
$stmt->execute();

// Redirect to the cars page
header('Location: cars.php');
exit;
?>