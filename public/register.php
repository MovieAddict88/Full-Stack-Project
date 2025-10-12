<?php
require_once __DIR__ . '/../config/config.php';

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Helpers::validateCsrfOrAbort($_POST['csrf_token'] ?? null);
    $name = trim($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL) ?: '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!$name || !$email || !$password || !$confirm) {
        $error = 'All fields are required.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        [$ok, $msg] = Auth::register($name, $email, $password);
        if ($ok) {
            $success = 'Registration successful. You can now login.';
        } else {
            $error = $msg;
        }
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h1 class="h4 mb-3">Create account</h1>
        <?php if ($error): ?><div class="alert alert-danger"><?= Helpers::e($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?= Helpers::e($success) ?></div><?php endif; ?>
        <form method="post" novalidate>
          <?= Helpers::csrfField() ?>
          <div class="mb-3">
            <label class="form-label">Full name</label>
            <input type="text" class="form-control" name="name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" class="form-control" name="confirm" required>
          </div>
          <button class="btn btn-primary w-100" type="submit">Register</button>
        </form>
        <div class="text-center mt-3 small">Already have an account? <a href="<?= Helpers::url('public/login.php') ?>">Login</a></div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
