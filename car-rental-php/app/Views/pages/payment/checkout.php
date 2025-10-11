<?php $currencySymbol = \App\Config\Config::$env['CURRENCY_SYMBOL'] ?? '₱'; ?>
<h2 class="mb-3">Checkout</h2>
<div class="card">
  <div class="card-body">
    <p>Booking Reference: <strong><?php echo htmlspecialchars($booking['reference']); ?></strong></p>
    <p>Total: <strong><?php echo $currencySymbol . number_format($booking['total_amount'], 2); ?></strong></p>
    <p>Deposit (20%): <strong><?php echo $currencySymbol . number_format($booking['deposit_amount'], 2); ?></strong></p>
    <p>Balance: <strong><?php echo $currencySymbol . number_format($booking['balance_amount'], 2); ?></strong></p>

    <form method="post" action="/payment/confirm" class="row g-3">
      <input type="hidden" name="reference" value="<?php echo htmlspecialchars($booking['reference']); ?>">
      <div class="col-md-6">
        <label class="form-label">Pay For</label>
        <select name="part" class="form-select">
          <option value="deposit">Deposit</option>
          <option value="balance">Balance</option>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Method</label>
        <select name="method" class="form-select">
          <option value="manual">Manual/Cash</option>
          <option value="bank">Bank Transfer</option>
          <option value="gcash">GCash</option>
          <option value="paymaya">PayMaya</option>
          <option value="paypal">PayPal</option>
          <option value="stripe">Stripe</option>
          <option value="paymongo">PayMongo</option>
        </select>
      </div>
      <div class="col-12">
        <button class="btn btn-success">Continue</button>
      </div>
    </form>
  </div>
</div>
