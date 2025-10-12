<?php
require_once __DIR__ . '/../config/config.php';
Helpers::requireAdmin();
$db = Database::getInstance();
$rows = $db->fetchAll('SELECT p.*, u.name, b.id as booking_ref FROM payments p JOIN bookings b ON b.id=p.booking_id JOIN users u ON u.id=b.user_id ORDER BY p.payment_date DESC');
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1 class="h4 mb-3">Payments</h1>
<div class="table-responsive bg-white rounded shadow-sm">
  <table class="table align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th>Booking</th>
        <th>User</th>
        <th>Amount</th>
        <th>Method</th>
        <th>Status</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td>#<?= (int)$r['booking_ref'] ?></td>
          <td><?= Helpers::e($r['name']) ?></td>
          <td><?= Helpers::money((float)$r['amount']) ?></td>
          <td><?= Helpers::e($r['method']) ?></td>
          <td><span class="badge bg-secondary text-uppercase"><?= Helpers::e($r['status']) ?></span></td>
          <td><?= Helpers::e($r['payment_date']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="6" class="text-center text-muted py-4">No payments yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
