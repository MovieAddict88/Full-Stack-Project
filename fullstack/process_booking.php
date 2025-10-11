<?php
require_once 'includes/db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $car_id = $_POST['car_id'];
    $customer_name = trim($_POST['customer_name']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $price_per_day = $_POST['price_per_day'];

    // Basic validation
    if (empty($customer_name) || empty($start_date) || empty($end_date)) {
        // Handle error, redirect back to booking form with message
        header("location: booking.php?car_id=$car_id&error=emptyfields");
        exit;
    }

    $startDateTime = new DateTime($start_date);
    $endDateTime = new DateTime($end_date);
    $interval = $startDateTime->diff($endDateTime);
    $days = $interval->days;

    if ($days <= 0) {
        // Handle error, end date must be after start date
        header("location: booking.php?car_id=$car_id&error=invalid_dates");
        exit;
    }

    $total_price = $days * $price_per_day;

    try {
        $sql = "INSERT INTO bookings (car_id, customer_name, start_date, end_date, total_price) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        $stmt->execute([$car_id, $customer_name, $start_date, $end_date, $total_price]);

        // Redirect to a confirmation page
        header("location: booking_confirmation.php");
        exit;
    } catch (PDOException $e) {
        // Handle error, maybe log it and show a generic error message
        die("Error: " . $e->getMessage());
    }
} else {
    header("location: index.php");
    exit;
}
?>