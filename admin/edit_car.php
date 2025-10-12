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

// If the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $availability = $_POST['availability'];

    // Update the car in the database
    $sql = "UPDATE cars SET name = ?, brand = ?, model = ?, year = ?, price = ?, availability = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssdsi', $name, $brand, $model, $year, $price, $availability, $car_id);
    $stmt->execute();

    // Redirect to the cars page
    header('Location: cars.php');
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
        <div class="col-md-3">
            <div class="list-group">
                <a href="index.php" class="list-group-item list-group-item-action">Dashboard</a>
                <a href="cars.php" class="list-group-item list-group-item-action active">Manage Cars</a>
                <a href="bookings.php" class="list-group-item list-group-item-action">Manage Bookings</a>
                <a href="users.php" class="list-group-item list-group-item-action">Manage Users</a>
                <a href="payments.php" class="list-group-item list-group-item-action">Manage Payments</a>
            </div>
        </div>
        <div class="col-md-9">
            <h1>Edit Car</h1>
            <form action="edit_car.php?id=<?php echo $car_id; ?>" method="post">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?php echo $car['name']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="brand">Brand</label>
                    <input type="text" name="brand" id="brand" class="form-control" value="<?php echo $car['brand']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="model">Model</label>
                    <input type="text" name="model" id="model" class="form-control" value="<?php echo $car['model']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="year">Year</label>
                    <input type="number" name="year" id="year" class="form-control" value="<?php echo $car['year']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="price">Price (per day)</label>
                    <input type="number" name="price" id="price" class="form-control" step="0.01" value="<?php echo $car['price']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="availability">Availability</label>
                    <select name="availability" id="availability" class="form-control">
                        <option value="available" <?php if ($car['availability'] === 'available') echo 'selected'; ?>>Available</option>
                        <option value="unavailable" <?php if ($car['availability'] === 'unavailable') echo 'selected'; ?>>Unavailable</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update Car</button>
            </form>
        </div>
    </div>
</div>

<?php
// Include the footer file
require_once ROOT_PATH . '/includes/footer.php';
?>