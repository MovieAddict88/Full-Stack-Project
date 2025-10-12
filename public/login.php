<?php
require_once __DIR__ . '/../config/config.php';

$error = '';
$next = $_GET['next'] ?? ($_SESSION['redirect_to'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Helpers::validateCsrfOrAbort($_POST['csrf_token'] ?? null);
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL) ?: '';
    $password = $_POST['password'] ?? '';
    if ($email && $password && Auth::login($email, $password)) {
        $redirect = $next ? $next : 'user/dashboard.php';
        unset($_SESSION['redirect_to']);
        Helpers::redirect($redirect);
    } else {
        $error = 'Invalid credentials or account disabled.';
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h1 class="h4 mb-3">Sign in</h1>
        <?php if ($error): ?><div class="alert alert-danger"><?= Helpers::e($error) ?></div><?php endif; ?>
        <form method="post" novalidate>
          <?= Helpers::csrfField() ?>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
          </div>
          <button class="btn btn-primary w-100" type="submit">Login</button>
        </form>
        <div class="text-center mt-3 small">Don't have an account? <a href="<?= Helpers::url('public/register.php') ?>">Register</a></div>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
