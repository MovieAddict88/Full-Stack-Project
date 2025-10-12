<?php
require_once __DIR__ . '/../config/config.php';
$db = Database::getInstance();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Helpers::validateCsrfOrAbort($_POST['csrf_token'] ?? null);
    $name = trim($_POST['name'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name && $message && Helpers::currentUser()) {
        $db->query('INSERT INTO feedback (user_id, message, created_at) VALUES (:uid,:msg,NOW())', [
            'uid' => Helpers::currentUser()['id'],
            'msg' => $message,
        ]);
        $msg = 'Thanks for your feedback!';
    } else {
        $msg = 'Please login and write a message.';
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1 class="h4 mb-3">Contact & Feedback</h1>
<?php if ($msg): ?><div class="alert alert-info"><?= Helpers::e($msg) ?></div><?php endif; ?>
<form method="post" class="bg-white p-3 rounded shadow-sm">
  <?= Helpers::csrfField() ?>
  <div class="mb-3"><label class="form-label">Your Name</label><input class="form-control" name="name" value="<?= Helpers::e(Helpers::currentUser()['name'] ?? '') ?>" required></div>
  <div class="mb-3"><label class="form-label">Message</label><textarea class="form-control" name="message" rows="5" required></textarea></div>
  <button class="btn btn-primary" type="submit">Send</button>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
