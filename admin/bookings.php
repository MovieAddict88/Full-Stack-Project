<?php
require_once __DIR__ . '/../config/config.php';
Helpers::requireAdmin();
$db = Database::getInstance();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Helpers::validateCsrfOrAbort($_POST['csrf_token'] ?? null);
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $allowed = ['approve','reject','cancel','complete'];
    if ($id && in_array($action, $allowed, true)) {
        $statusMap = [
            'approve' => 'approved',
            'reject' => 'rejected',
            'cancel' => 'cancelled',
            'complete' => 'completed',
        ];
        $db->query('UPDATE bookings SET status = :status WHERE id = :id', ['status' => $statusMap[$action], 'id' => $id]);
    }
    Helpers::redirect('admin/bookings.php');
}

$rows = $db->fetchAll('SELECT b.*, u.name, u.email, c.brand, c.model FROM bookings b JOIN users u ON u.id=b.user_id JOIN cars c ON c.id=b.car_id ORDER BY b.created_at DESC');
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1 class="h4 mb-3">Manage Bookings</h1>
<div class="table-responsive bg-white rounded shadow-sm">
  <table class="table align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th>User</th>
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
          <td><?= Helpers::e($r['name']) ?><div class="small text-muted"><?= Helpers::e($r['email']) ?></div></td>
          <td><?= Helpers::e($r['brand'] . ' ' . $r['model']) ?></td>
          <td><?= Helpers::e($r['start_date']) ?> → <?= Helpers::e($r['end_date']) ?></td>
          <td><?= Helpers::money((float)$r['total_price']) ?></td>
          <td><span class="badge bg-secondary text-uppercase"><?= Helpers::e($r['status']) ?></span></td>
          <td>
            <form method="post" class="d-flex gap-1 flex-wrap">
              <?= Helpers::csrfField() ?>
              <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <button name="action" value="approve" class="btn btn-sm btn-success">Approve</button>
              <button name="action" value="reject" class="btn btn-sm btn-warning">Reject</button>
              <button name="action" value="cancel" class="btn btn-sm btn-outline-danger">Cancel</button>
              <button name="action" value="complete" class="btn btn-sm btn-primary">Complete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="6" class="text-center text-muted py-4">No bookings yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
