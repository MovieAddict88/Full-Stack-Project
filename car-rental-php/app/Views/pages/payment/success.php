<?php $currencySymbol = \App\Config\Config::$env['CURRENCY_SYMBOL'] ?? '₱'; ?>
<div class="text-center py-5">
  <h2 class="fw-bold text-success">Payment Step Complete</h2>
  <p>Booking Reference: <strong><?php echo htmlspecialchars($booking['reference']); ?></strong></p>
  <p>Status: <span class="badge bg-info"><?php echo htmlspecialchars($booking['status']); ?></span></p>
  <a href="/" class="btn btn-primary mt-3">Go Home</a>
  <a href="/payment/checkout?reference=<?php echo urlencode($booking['reference']); ?>" class="btn btn-outline-secondary mt-3">Back to Checkout</a>
</div>
