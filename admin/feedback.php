<?php
require_once __DIR__ . '/../config/config.php';
Helpers::requireAdmin();
$db = Database::getInstance();
$rows = $db->fetchAll('SELECT f.*, u.name, u.email FROM feedback f JOIN users u ON u.id=f.user_id ORDER BY f.created_at DESC');
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1 class="h4 mb-3">User Feedback</h1>
<div class="table-responsive bg-white rounded shadow-sm">
  <table class="table align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th>User</th>
        <th>Message</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= Helpers::e($r['name']) ?><div class="small text-muted"><?= Helpers::e($r['email']) ?></div></td>
          <td><?= nl2br(Helpers::e($r['message'])) ?></td>
          <td><?= Helpers::e($r['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="3" class="text-center text-muted py-4">No feedback yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
