<h1>Our Vehicles</h1>
<div class="vehicle-list">
    <?php
    // Include configuration
    include_once __DIR__ . '/../../config.php';

    // API URL
    $api_url = API_URL . '/read_vehicles.php';

    // Initialize cURL
    $ch = curl_init();

    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Execute cURL
    $json_data = curl_exec($ch);

    // Close cURL
    curl_close($ch);


    // Decode JSON data
    $data = json_decode($json_data);

    if (isset($data->records) && !empty($data->records)) {
        foreach ($data->records as $vehicle) {
            echo '<div class="vehicle-item">';
            echo '<img src="' . htmlspecialchars($vehicle->image_url) . '" alt="' . htmlspecialchars($vehicle->make) . ' ' . htmlspecialchars($vehicle->model) . '">';
            echo '<h3>' . htmlspecialchars($vehicle->make) . ' ' . htmlspecialchars($vehicle->model) . ' (' . htmlspecialchars($vehicle->year) . ')</h3>';
            echo '<p><strong>Rate:</strong> PHP ' . htmlspecialchars($vehicle->daily_rate) . '/day</p>';
            echo '<a href="index.php?page=vehicle&id=' . htmlspecialchars($vehicle->id) . '">View Details</a>';
            echo '</div>';
        }
    } else {
        echo '<p>No vehicles found.</p>';
    }
    ?>
</div>
