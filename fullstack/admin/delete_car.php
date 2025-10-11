<?php
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}

require_once '../includes/db_config.php';

$car_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($car_id > 0) {
    try {
        // First, delete bookings associated with the car
        $sql = "DELETE FROM bookings WHERE car_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$car_id]);

        // Then, delete the car
        $sql = "DELETE FROM cars WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$car_id]);

        header("location: dashboard.php");
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    header("location: dashboard.php");
}
?>