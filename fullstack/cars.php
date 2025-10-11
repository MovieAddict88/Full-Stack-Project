<?php
include 'includes/header.php';
require_once 'includes/db_config.php';

// Fetch all cars from the database
$stmt = $pdo->query("SELECT * FROM cars WHERE available = 1");
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h1>Our Cars</h1>
    <div class="car-grid">
        <?php foreach ($cars as $car): ?>
            <div class="car-card">
                <img src="images/<?php echo htmlspecialchars($car['image']); ?>" alt="<?php echo htmlspecialchars($car['name']); ?>">
                <div class="car-details">
                    <h3><?php echo htmlspecialchars($car['name']); ?></h3>
                    <p><?php echo htmlspecialchars($car['model']); ?> - <?php echo htmlspecialchars($car['year']); ?></p>
                    <p class="price">₱<?php echo number_format($car['price_per_day'], 2); ?>/day</p>
                    <a href="booking.php?car_id=<?php echo $car['id']; ?>" class="btn">Book Now</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>