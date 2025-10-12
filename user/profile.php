<?php
require_once __DIR__ . '/../config/config.php';
Helpers::requireLogin();
$user = Helpers::currentUser();
$db = Database::getInstance();

$infoMsg = '';
$passMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Helpers::validateCsrfOrAbort($_POST['csrf_token'] ?? null);
    if (($_POST['form'] ?? '') === 'info') {
        $name = trim($_POST['name'] ?? '');
        if ($name) {
            $db->query('UPDATE users SET name = :n WHERE id = :id', ['n' => $name, 'id' => $user['id']]);
            $_SESSION['user']['name'] = $name;
            $infoMsg = 'Profile updated.';
        }
    }
    if (($_POST['form'] ?? '') === 'password') {
        $current = $_POST['current'] ?? '';
        $new = $_POST['new'] ?? '';
        $confirm = $_POST['confirm'] ?? '';
        $full = $db->fetch('SELECT password FROM users WHERE id = :id', ['id' => $user['id']]);
        if (!$full || !Security::verifyPassword($current, $full['password'])) {
            $passMsg = 'Current password incorrect.';
        } elseif ($new !== $confirm || strlen($new) < 6) {
            $passMsg = 'Passwords must match and be at least 6 chars.';
        } else {
            $db->query('UPDATE users SET password = :p WHERE id = :id', ['p' => Security::hashPassword($new), 'id' => $user['id']]);
            $passMsg = 'Password updated.';
        }
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1 class="h4 mb-3">My Profile</h1>
<div class="row g-3">
  <div class="col-md-6">
    <div class="card shadow-sm"><div class="card-body">
      <h2 class="h6">Profile info</h2>
      <?php if ($infoMsg): ?><div class="alert alert-success"><?= Helpers::e($infoMsg) ?></div><?php endif; ?>
      <form method="post">
        <?= Helpers::csrfField() ?>
        <input type="hidden" name="form" value="info">
        <div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= Helpers::e($user['name']) ?>" required></div>
        <button class="btn btn-primary" type="submit">Save</button>
      </form>
    </div></div>
  </div>
  <div class="col-md-6">
    <div class="card shadow-sm"><div class="card-body">
      <h2 class="h6">Change password</h2>
      <?php if ($passMsg): ?><div class="alert alert-info"><?= Helpers::e($passMsg) ?></div><?php endif; ?>
      <form method="post">
        <?= Helpers::csrfField() ?>
        <input type="hidden" name="form" value="password">
        <div class="mb-3"><label class="form-label">Current</label><input type="password" class="form-control" name="current" required></div>
        <div class="mb-3"><label class="form-label">New</label><input type="password" class="form-control" name="new" required></div>
        <div class="mb-3"><label class="form-label">Confirm</label><input type="password" class="form-control" name="confirm" required></div>
        <button class="btn btn-primary" type="submit">Update password</button>
      </form>
    </div></div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
