<?php
require_once __DIR__ . '/../config/config.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Helpers::validateCsrfOrAbort($_POST['csrf_token'] ?? null);
    $dbHost = trim($_POST['db_host'] ?? DB_HOST);
    $dbName = trim($_POST['db_name'] ?? DB_NAME);
    $dbUser = trim($_POST['db_user'] ?? DB_USER);
    $dbPass = trim($_POST['db_pass'] ?? DB_PASS);

    try {
        $pdo = new PDO('mysql:host=' . $dbHost, $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        // Run SQL file
        $sql = file_get_contents(__DIR__ . '/../db_setup.sql');
        $sql = str_replace(['`crms`'], '`' . $dbName . '`', $sql);
        $pdo->exec($sql);
        $success = true;
    } catch (Throwable $e) {
        $errors[] = $e->getMessage();
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h1 class="h4 mb-3">CRMS Installer</h1>
        <?php if ($success): ?>
          <div class="alert alert-success">Database initialized successfully. Default admin: admin@crms.local / admin123</div>
          <a class="btn btn-primary" href="<?= Helpers::url('public/index.php') ?>">Go to site</a>
        <?php else: ?>
          <?php if ($errors): ?><div class="alert alert-danger"><strong>Installation failed:</strong><br><?= Helpers::e(implode("\n", $errors)) ?></div><?php endif; ?>
          <form method="post">
            <?= Helpers::csrfField() ?>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label">DB Host</label><input class="form-control" name="db_host" value="<?= Helpers::e(DB_HOST) ?>"></div>
              <div class="col-md-6"><label class="form-label">DB Name</label><input class="form-control" name="db_name" value="<?= Helpers::e(DB_NAME) ?>"></div>
              <div class="col-md-6"><label class="form-label">DB User</label><input class="form-control" name="db_user" value="<?= Helpers::e(DB_USER) ?>"></div>
              <div class="col-md-6"><label class="form-label">DB Password</label><input type="password" class="form-control" name="db_pass" value="<?= Helpers::e(DB_PASS) ?>"></div>
              <div class="col-12"><button class="btn btn-primary" type="submit">Install</button></div>
            </div>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
