<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start the session
session_start();

// Include the config file
require_once 'config.php';

// Include the database connection file
require_once ROOT_PATH . '/includes/db_connect.php';

// Include the header file
require_once ROOT_PATH . '/includes/header.php';
?>

<?php
// Get all available cars from the database
$sql = "SELECT * FROM cars WHERE availability = 'available'";
$result = $conn->query($sql);
$cars = $result->fetch_all(MYSQLI_ASSOC);
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>Available Cars</h1>
        </div>
    </div>
    <div class="row">
        <?php foreach ($cars as $car): ?>
            <div class="col-md-4">
                <div class="card mb-4">
                    <img src="assets/images/<?php echo $car['image']; ?>" class="card-img-top" alt="<?php echo $car['name']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $car['name']; ?></h5>
                        <p class="card-text">
                            <strong>Brand:</strong> <?php echo $car['brand']; ?><br>
                            <strong>Model:</strong> <?php echo $car['model']; ?><br>
                            <strong>Year:</strong> <?php echo $car['year']; ?><br>
                            <strong>Price:</strong> ₱<?php echo number_format($car['price'], 2); ?> per day
                        </p>
                        <a href="user/book_car.php?id=<?php echo $car['id']; ?>" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
// Include the footer file
require_once ROOT_PATH . '/includes/footer.php';
?>