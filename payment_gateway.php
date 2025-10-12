<?php
require_once __DIR__ . '/config/config.php';
Helpers::requireLogin();
$db = Database::getInstance();

$bookingId = (int)($_GET['booking_id'] ?? 0);
$booking = $db->fetch('SELECT b.*, c.brand, c.model FROM bookings b JOIN cars c ON c.id=b.car_id WHERE b.id=:id AND b.user_id=:uid', ['id' => $bookingId, 'uid' => $_SESSION['user']['id']]);
if (!$booking) { http_response_code(404); echo 'Booking not found'; exit; }

// Simulated sandbox payment page with success callback
$paid = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Helpers::validateCsrfOrAbort($_POST['csrf_token'] ?? null);
    $method = $_POST['method'] ?? 'stripe';
    try {
        $txn = 'TXN-' . strtoupper(bin2hex(random_bytes(6)));
        $db->begin();
        $db->query('INSERT INTO payments (booking_id, amount, method, transaction_id, status, payment_date) VALUES (:bid,:amt,:method,:txn,:status,NOW())', [
            'bid' => $booking['id'],
            'amt' => $booking['total_price'],
            'method' => $method,
            'txn' => $txn,
            'status' => 'paid',
        ]);
        $db->query('UPDATE bookings SET status = "approved" WHERE id = :id', ['id' => $booking['id']]);
        $db->commit();
        $paid = true;
        Helpers::sendEmail($_SESSION['user']['email'], 'Booking Confirmed', "Your booking #{$booking['id']} is confirmed. Transaction: {$txn}.");
    } catch (Throwable $e) {
        $db->rollBack();
        $error = $e->getMessage();
    }
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<h1 class="h4 mb-3">Payment</h1>
<div class="card shadow-sm">
  <div class="card-body">
    <div class="mb-3">Booking #<?= (int)$booking['id'] ?> - <?= Helpers::e($booking['brand'] . ' ' . $booking['model']) ?></div>
    <div class="h5">Amount: <?= Helpers::money((float)$booking['total_price']) ?></div>
    <?php if ($error): ?><div class="alert alert-danger mt-3"><?= Helpers::e($error) ?></div><?php endif; ?>
    <?php if ($paid): ?>
      <div class="alert alert-success mt-3">Payment successful! <a href="<?= Helpers::url('user/bookings.php') ?>">View bookings</a> or <a href="<?= Helpers::url('invoice_generator.php?booking_id=' . (int)$booking['id']) ?>">download invoice</a>.</div>
    <?php else: ?>
      <form method="post" class="mt-3">
        <?= Helpers::csrfField() ?>
        <div class="mb-3">
          <label class="form-label">Payment Method</label>
          <select name="method" class="form-select">
            <option value="stripe">Stripe (Sandbox)</option>
            <option value="paypal">PayPal (Sandbox)</option>
          </select>
        </div>
        <button class="btn btn-primary" type="submit">Pay Now</button>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
