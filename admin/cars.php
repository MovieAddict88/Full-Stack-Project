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

// Get all cars from the database
$sql = "SELECT * FROM cars";
$result = $conn->query($sql);
$cars = $result->fetch_all(MYSQLI_ASSOC);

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
            <h1>Manage Cars</h1>
            <a href="add_car.php" class="btn btn-primary mb-3">Add Car</a>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Brand</th>
                        <th>Model</th>
                        <th>Year</th>
                        <th>Price</th>
                        <th>Availability</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cars as $car): ?>
                        <tr>
                            <td><?php echo $car['id']; ?></td>
                            <td><?php echo $car['name']; ?></td>
                            <td><?php echo $car['brand']; ?></td>
                            <td><?php echo $car['model']; ?></td>
                            <td><?php echo $car['year']; ?></td>
                            <td><?php echo $car['price']; ?></td>
                            <td><?php echo $car['availability']; ?></td>
                            <td>
                                <a href="edit_car.php?id=<?php echo $car['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="delete_car.php?id=<?php echo $car['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// Include the footer file
require_once ROOT_PATH . '/includes/footer.php';
?>