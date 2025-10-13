<?php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Include database and object files
include_once '../config/db.php';
include_once '../models/booking.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Instantiate booking object
$booking = new Booking($db);

// Query bookings
$stmt = $booking->read();
$num = $stmt->rowCount();

// Check if more than 0 record found
if ($num > 0) {
    // Bookings array
    $bookings_arr = array();
    $bookings_arr["records"] = array();

    // Retrieve our table contents
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $booking_item = array(
            "id" => $id,
            "user_id" => $user_id,
            "username" => $username,
            "vehicle_id" => $vehicle_id,
            "vehicle_make" => $make,
            "vehicle_model" => $model,
            "start_date" => $start_date,
            "end_date" => $end_date,
            "total_cost" => $total_cost,
            "status" => $status
        );
        array_push($bookings_arr["records"], $booking_item);
    }

    // Set response code - 200 OK
    http_response_code(200);

    // Show bookings data in json format
    echo json_encode($bookings_arr);
} else {
    // Set response code - 404 Not found
    http_response_code(404);

    // Tell the user no bookings found
    echo json_encode(
        array("message" => "No bookings found.")
    );
}
?>