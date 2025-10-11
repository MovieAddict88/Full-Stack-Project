<?php
include 'includes/header.php';
require_once 'includes/db_config.php';

$car_id = isset($_GET['car_id']) ? (int)$_GET['car_id'] : 0;

if ($car_id === 0) {
    header("Location: cars.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$car_id]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$car) {
    header("Location: cars.php");
    exit;
}
?>

<div class="container">
    <h1>Book: <?php echo htmlspecialchars($car['name']); ?></h1>
    <div class="booking-form-container">
        <form action="process_booking.php" method="post">
            <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
            <input type="hidden" name="price_per_day" value="<?php echo $car['price_per_day']; ?>">

            <div class="form-group">
                <label for="customer_name">Full Name</label>
                <input type="text" id="customer_name" name="customer_name" required>
            </div>
            <div class="form-group">
                <label for="start_date">Start Date</label>
                <input type="date" id="start_date" name="start_date" required>
            </div>
            <div class="form-group">
                <label for="end_date">End Date</label>
                <input type="date" id="end_date" name="end_date" required>
            </div>
            <button type="submit" class="btn">Confirm Booking</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>