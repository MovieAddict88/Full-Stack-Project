<?php
include 'includes/header.php';
require_once 'includes/db_config.php';

// For demonstration, we'll just show all bookings.
// In a real application, you would filter this by the logged-in user.
$stmt = $pdo->query("SELECT b.id, c.name as car_name, b.customer_name, b.start_date, b.end_date, b.total_price FROM bookings b JOIN cars c ON b.car_id = c.id ORDER BY b.booking_date DESC");
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <h1>My Bookings</h1>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Car</th>
                    <th>Name</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Total Price</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($booking['id']); ?></td>
                        <td><?php echo htmlspecialchars($booking['car_name']); ?></td>
                        <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($booking['start_date']); ?></td>
                        <td><?php echo htmlspecialchars($booking['end_date']); ?></td>
                        <td>₱<?php echo number_format($booking['total_price'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>