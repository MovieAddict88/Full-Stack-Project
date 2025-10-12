<?php
require_once __DIR__ . '/../config/config.php';
Helpers::requireAdmin();
$db = Database::getInstance();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Helpers::validateCsrfOrAbort($_POST['csrf_token'] ?? null);
    $settings = [
        'site_logo' => trim($_POST['site_logo'] ?? ''),
        'contact_email' => trim($_POST['contact_email'] ?? ''),
        'stripe_key' => trim($_POST['stripe_key'] ?? ''),
        'stripe_secret' => trim($_POST['stripe_secret'] ?? ''),
        'paypal_client' => trim($_POST['paypal_client'] ?? ''),
        'paypal_secret' => trim($_POST['paypal_secret'] ?? ''),
    ];
    foreach ($settings as $k => $v) {
        $exists = $db->fetch('SELECT id FROM settings WHERE setting_key = :k', ['k' => $k]);
        if ($exists) {
            $db->query('UPDATE settings SET setting_value = :v WHERE setting_key = :k', ['v' => $v, 'k' => $k]);
        } else {
            $db->query('INSERT INTO settings (setting_key, setting_value) VALUES (:k,:v)', ['k' => $k, 'v' => $v]);
        }
    }
    Helpers::redirect('admin/settings.php');
}

$rows = $db->fetchAll('SELECT * FROM settings');
$current = [];
foreach ($rows as $r) { $current[$r['setting_key']] = $r['setting_value']; }
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1 class="h4 mb-3">System Settings</h1>
<form method="post" class="bg-white p-3 rounded shadow-sm">
  <?= Helpers::csrfField() ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Logo URL</label>
      <input class="form-control" name="site_logo" value="<?= Helpers::e($current['site_logo'] ?? '') ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">Contact Email</label>
      <input type="email" class="form-control" name="contact_email" value="<?= Helpers::e($current['contact_email'] ?? '') ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">Stripe Publishable Key</label>
      <input class="form-control" name="stripe_key" value="<?= Helpers::e($current['stripe_key'] ?? '') ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">Stripe Secret Key</label>
      <input class="form-control" name="stripe_secret" value="<?= Helpers::e($current['stripe_secret'] ?? '') ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">PayPal Client ID</label>
      <input class="form-control" name="paypal_client" value="<?= Helpers::e($current['paypal_client'] ?? '') ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">PayPal Secret</label>
      <input class="form-control" name="paypal_secret" value="<?= Helpers::e($current['paypal_secret'] ?? '') ?>">
    </div>
    <div class="col-12">
      <button class="btn btn-primary" type="submit">Save Settings</button>
    </div>
  </div>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
