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

// If the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];

    // Upload the image
    $image = $_FILES['image']['name'];
    $target = ROOT_PATH . '/assets/images/' . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    // Insert the car into the database
    $sql = "INSERT INTO cars (name, brand, model, year, price, image) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssds', $name, $brand, $model, $year, $price, $image);
    $stmt->execute();

    // Redirect to the cars page
    header('Location: cars.php');
    exit;
}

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
            <h1>Add Car</h1>
            <form action="add_car.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="brand">Brand</label>
                    <input type="text" name="brand" id="brand" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="model">Model</label>
                    <input type="text" name="model" id="model" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="year">Year</label>
                    <input type="number" name="year" id="year" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="price">Price (per day)</label>
                    <input type="number" name="price" id="price" class="form-control" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="image">Image</label>
                    <input type="file" name="image" id="image" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Add Car</button>
            </form>
        </div>
    </div>
</div>

<?php
// Include the footer file
require_once ROOT_PATH . '/includes/footer.php';
?>