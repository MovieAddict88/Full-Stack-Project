<?php
require_once __DIR__ . '/../config/config.php';
Helpers::requireLogin();
$user = Helpers::currentUser();
$db = Database::getInstance();
$rows = $db->fetchAll('SELECT b.*, c.brand, c.model FROM bookings b JOIN cars c ON c.id=b.car_id WHERE b.user_id = :uid ORDER BY b.created_at DESC', ['uid' => $user['id']]);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1 class="h4 mb-3">My Bookings</h1>
<div class="table-responsive bg-white rounded shadow-sm">
  <table class="table align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th>Car</th>
        <th>Period</th>
        <th>Total</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= Helpers::e($r['brand'] . ' ' . $r['model']) ?></td>
        <td><?= Helpers::e($r['start_date']) ?> → <?= Helpers::e($r['end_date']) ?></td>
        <td><?= Helpers::money((float)$r['total_price']) ?></td>
        <td><span class="badge bg-secondary text-uppercase"><?= Helpers::e($r['status']) ?></span></td>
        <td>
          <a class="btn btn-sm btn-outline-secondary" href="<?= Helpers::url('invoice_generator.php?booking_id=' . (int)$r['id']) ?>">Invoice</a>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
      <tr><td colspan="5" class="text-center text-muted py-4">No bookings found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
