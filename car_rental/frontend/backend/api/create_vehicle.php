<?php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include database and object files
include_once '../config/db.php';
include_once '../models/vehicle.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Instantiate vehicle object
$vehicle = new Vehicle($db);

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Make sure data is not empty
if (
    !empty($data->make) &&
    !empty($data->model) &&
    !empty($data->year) &&
    !empty($data->license_plate) &&
    !empty($data->vin) &&
    !empty($data->daily_rate)
) {
    // Set vehicle property values
    $vehicle->make = $data->make;
    $vehicle->model = $data->model;
    $vehicle->year = $data->year;
    $vehicle->license_plate = $data->license_plate;
    $vehicle->vin = $data->vin;
    $vehicle->status = 'available'; // Default status
    $vehicle->daily_rate = $data->daily_rate;
    $vehicle->image_url = isset($data->image_url) ? $data->image_url : '';

    // Create the vehicle
    if ($vehicle->create()) {
        // Set response code - 201 created
        http_response_code(201);
        // Tell the user
        echo json_encode(array("message" => "Vehicle was created."));
    } else {
        // Set response code - 503 service unavailable
        http_response_code(503);
        // Tell the user
        echo json_encode(array("message" => "Unable to create vehicle."));
    }
} else {
    // Set response code - 400 bad request
    http_response_code(400);
    // Tell the user
    echo json_encode(array("message" => "Unable to create vehicle. Data is incomplete."));
}
?>