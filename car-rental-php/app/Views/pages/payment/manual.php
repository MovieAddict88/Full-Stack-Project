<?php $currencySymbol = \App\Config\Config::$env['CURRENCY_SYMBOL'] ?? '₱'; ?>
<h2 class="mb-3">Manual Payment Instructions</h2>
<div class="alert alert-info">
  <?php echo nl2br(htmlspecialchars($instructions)); ?>
</div>
<div class="card">
  <div class="card-body">
    <p>Please pay <strong><?php echo $currencySymbol . number_format($amount, 2); ?></strong> and upload proof of payment.</p>
    <form method="post" action="/payment/confirm-manual" enctype="multipart/form-data">
      <input type="hidden" name="reference" value="<?php echo htmlspecialchars($booking['reference']); ?>">
      <input type="hidden" name="part" value="<?php echo htmlspecialchars(($_POST['part'] ?? 'deposit')); ?>">
      <div class="mb-3">
        <label class="form-label">Upload Proof (screenshot/receipt)</label>
        <input type="file" name="proof" class="form-control" accept="image/*,application/pdf">
      </div>
      <button class="btn btn-primary">Submit for Verification</button>
    </form>
  </div>
</div>
