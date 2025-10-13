<?php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include database and object files
include_once '../config/db.php';
include_once '../models/booking.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Instantiate booking object
$booking = new Booking($db);

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Make sure data is not empty
if (
    !empty($data->user_id) &&
    !empty($data->vehicle_id) &&
    !empty($data->start_date) &&
    !empty($data->end_date) &&
    !empty($data->total_cost)
) {
    // Set booking property values
    $booking->user_id = $data->user_id;
    $booking->vehicle_id = $data->vehicle_id;
    $booking->start_date = $data->start_date;
    $booking->end_date = $data->end_date;
    $booking->total_cost = $data->total_cost;
    $booking->status = 'pending'; // Default status

    // Create the booking
    if ($booking->create()) {
        // Set response code - 201 created
        http_response_code(201);
        // Tell the user
        echo json_encode(array("message" => "Booking was created."));
    } else {
        // Set response code - 503 service unavailable
        http_response_code(503);
        // Tell the user
        echo json_encode(array("message" => "Unable to create booking."));
    }
} else {
    // Set response code - 400 bad request
    http_response_code(400);
    // Tell the user
    echo json_encode(array("message" => "Unable to create booking. Data is incomplete."));
}
?>