<?php
require_once __DIR__ . '/../config/config.php';
Helpers::requireLogin();
$user = Helpers::currentUser();
$db = Database::getInstance();

$carId = (int)($_GET['car_id'] ?? 0);
$car = $db->fetch('SELECT * FROM cars WHERE id = :id', ['id' => $carId]);
if (!$car) { http_response_code(404); echo 'Car not found'; exit; }

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Helpers::validateCsrfOrAbort($_POST['csrf_token'] ?? null);
    $start = $_POST['start_date'] ?? '';
    $end = $_POST['end_date'] ?? '';
    $pickup = trim($_POST['pickup_location'] ?? '');

    if (!$start || !$end || !$pickup) {
        $error = 'All fields are required';
    } else {
        $days = Helpers::daysBetween($start, $end);
        if ($days <= 0) {
            $error = 'End date must be after start date';
        } else {
            // Simple availability check: ensure no overlapping approved bookings
            $overlap = $db->fetch('SELECT id FROM bookings WHERE car_id=:cid AND status IN ("approved","completed","pending") AND NOT (end_date <= :start OR start_date >= :end)', [
                'cid' => $carId,
                'start' => $start,
                'end' => $end,
            ]);
            if ($overlap) {
                $error = 'Selected dates are not available.';
            } else {
                $total = $days * (float)$car['price_per_day'];
                $db->query('INSERT INTO bookings (user_id, car_id, start_date, end_date, total_price, status, created_at) VALUES (:uid,:cid,:start,:end,:total,:status,NOW())', [
                    'uid' => $user['id'],
                    'cid' => $carId,
                    'start' => $start,
                    'end' => $end,
                    'total' => $total,
                    'status' => 'pending',
                ]);
                $bookingId = (int)$db->lastInsertId();
                Helpers::redirect('payment_gateway.php?booking_id=' . $bookingId);
            }
        }
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1 class="h4 mb-3">Book <?= Helpers::e($car['brand'] . ' ' . $car['model']) ?></h1>
<?php if ($error): ?><div class="alert alert-danger"><?= Helpers::e($error) ?></div><?php endif; ?>
<form method="post" class="bg-white p-3 rounded shadow-sm">
  <?= Helpers::csrfField() ?>
  <div class="row g-3">
    <div class="col-md-4">
      <label class="form-label">Start Date</label>
      <input type="date" class="form-control" name="start_date" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">End Date</label>
      <input type="date" class="form-control" name="end_date" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Pickup Location</label>
      <input type="text" class="form-control" name="pickup_location" placeholder="e.g. Downtown Office" required>
    </div>
    <div class="col-12">
      <button class="btn btn-primary" type="submit">Proceed to Payment</button>
      <a class="btn btn-outline-secondary" href="<?= Helpers::url('public/car_details.php?id=' . (int)$car['id']) ?>">Cancel</a>
    </div>
  </div>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
