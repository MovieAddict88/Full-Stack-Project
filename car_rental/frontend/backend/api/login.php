<?php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include database and object files
include_once '../config/db.php';
include_once '../models/user.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Instantiate user object
$user = new User($db);

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Make sure data is not empty
if (!empty($data->username) && !empty($data->password)) {
    // Set user property values
    $user->username = $data->username;

    // Check if username exists and password is correct
    if ($user->usernameExists() && password_verify($data->password, $user->password)) {
        // Set response code - 200 OK
        http_response_code(200);
        // Create a token (for simplicity, we'll use a simple array)
        $token = array(
            "message" => "Successful login.",
            "data" => array(
                "id" => $user->id,
                "username" => $user->username,
                "role" => $user->role
            )
        );
        echo json_encode($token);
    } else {
        // Set response code - 401 Unauthorized
        http_response_code(401);
        // Tell the user
        echo json_encode(array("message" => "Login failed."));
    }
} else {
    // Set response code - 400 bad request
    http_response_code(400);
    // Tell the user
    echo json_encode(array("message" => "Unable to login. Data is incomplete."));
}
?>