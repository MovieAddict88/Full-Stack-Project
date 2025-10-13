<?php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Include database and object files
include_once '../config/db.php';
include_once '../models/vehicle.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Instantiate vehicle object
$vehicle = new Vehicle($db);

// Query vehicles
$stmt = $vehicle->read();
$num = $stmt->rowCount();

// Check if more than 0 record found
if ($num > 0) {
    // Vehicles array
    $vehicles_arr = array();
    $vehicles_arr["records"] = array();

    // Retrieve our table contents
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $vehicle_item = array(
            "id" => $id,
            "make" => $make,
            "model" => $model,
            "year" => $year,
            "license_plate" => $license_plate,
            "vin" => $vin,
            "status" => $status,
            "daily_rate" => $daily_rate,
            "image_url" => $image_url
        );
        array_push($vehicles_arr["records"], $vehicle_item);
    }

    // Set response code - 200 OK
    http_response_code(200);

    // Show vehicles data in json format
    echo json_encode($vehicles_arr);
} else {
    // Set response code - 404 Not found
    http_response_code(404);

    // Tell the user no vehicles found
    echo json_encode(
        array("message" => "No vehicles found.")
    );
}
?>