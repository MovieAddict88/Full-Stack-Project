<?php
require_once __DIR__ . '/../config/config.php';
Helpers::requireLogin();
$user = Helpers::currentUser();
$db = Database::getInstance();
$summary = $db->fetch('SELECT COUNT(*) as cnt FROM bookings WHERE user_id = :uid', ['uid' => $user['id']]);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1 class="h4 mb-4">Welcome, <?= Helpers::e($user['name']) ?></h1>
<div class="row g-3">
  <div class="col-sm-6 col-lg-3">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Total Bookings</div>
        <div class="h3 mb-0"><?= (int)($summary['cnt'] ?? 0) ?></div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
