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

// Get the car ID from the URL
$car_id = $_GET['id'];

// If the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Calculate the total price
    $sql = "SELECT price FROM cars WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $car_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $car = $result->fetch_assoc();
    $price_per_day = $car['price'];
    $days = (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24);
    $total_price = $days * $price_per_day;

    // Insert the booking into the database
    $sql = "INSERT INTO bookings (user_id, car_id, start_date, end_date, total_price) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iissd', $_SESSION['user_id'], $car_id, $start_date, $end_date, $total_price);
    $stmt->execute();
    $booking_id = $stmt->insert_id;

    // Redirect to the payment page
    header('Location: payment.php?id=' . $booking_id);
    exit;
}

// Get the car from the database
$sql = "SELECT * FROM cars WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $car_id);
$stmt->execute();
$result = $stmt->get_result();
$car = $result->fetch_assoc();

// Include the header file
require_once ROOT_PATH . '/includes/header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <h1>Book Car: <?php echo $car['name']; ?></h1>
            <form action="book_car.php?id=<?php echo $car_id; ?>" method="post">
                <div class="form-group">
                    <label for="start_date">Start Date</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="end_date">End Date</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Book Now</button>
            </form>
        </div>
    </div>
</div>

<?php
// Include the footer file
require_once ROOT_PATH . '/includes/footer.php';
?>