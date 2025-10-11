<?php $currencySymbol = \App\Config\Config::$env['CURRENCY_SYMBOL'] ?? '₱'; ?>
<div class="row">
  <div class="col-md-6">
    <img src="<?php echo htmlspecialchars($car['image_url'] ?? '/assets/img/placeholder.jpg'); ?>" class="img-fluid rounded" alt="car">
  </div>
  <div class="col-md-6">
    <h2 class="fw-bold"><?php echo htmlspecialchars($car['model']); ?></h2>
    <p>Daily rate: <strong><?php echo $currencySymbol . number_format($car['rate_per_day'], 2); ?></strong></p>
    <p>Seats: <?php echo (int)($car['seats'] ?? 4); ?> | Transmission: <?php echo htmlspecialchars($car['transmission'] ?? 'AT'); ?></p>
    <a href="/booking?car_id=<?php echo (int)$car['id']; ?>" class="btn btn-primary">Book this car</a>
  </div>
</div>
