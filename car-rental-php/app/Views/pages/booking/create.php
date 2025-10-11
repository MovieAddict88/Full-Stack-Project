<?php $currencySymbol = \App\Config\Config::$env['CURRENCY_SYMBOL'] ?? '₱'; ?>
<h2 class="mb-3">Book a Car</h2>
<form method="post" action="/booking" class="row g-3">
  <input type="hidden" name="car_id" value="<?php echo (int)($car['id'] ?? 0); ?>">
  <div class="col-md-6">
    <label class="form-label">Start Date</label>
    <input type="date" name="start_date" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">End Date</label>
    <input type="date" name="end_date" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Full Name</label>
    <input type="text" name="full_name" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Phone</label>
    <input type="text" name="phone" class="form-control">
  </div>
  <div class="col-md-6">
    <label class="form-label">Payment Method</label>
    <select name="payment_method" class="form-select">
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
    <button class="btn btn-primary">Proceed to Checkout</button>
  </div>
</form>
