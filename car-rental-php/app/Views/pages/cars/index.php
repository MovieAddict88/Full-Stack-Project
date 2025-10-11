<?php $currencySymbol = \App\Config\Config::$env['CURRENCY_SYMBOL'] ?? '₱'; ?>
<h2 class="mb-3">Available Cars</h2>
<div class="row g-3">
<?php foreach ($cars as $car): ?>
  <div class="col-md-4">
    <div class="card h-100 shadow-sm">
      <img src="<?php echo htmlspecialchars($car['image_url'] ?? '/assets/img/placeholder.jpg'); ?>" class="card-img-top" alt="car">
      <div class="card-body">
        <h5 class="card-title"><?php echo htmlspecialchars($car['model']); ?></h5>
        <p class="card-text text-muted">Daily rate: <?php echo $currencySymbol . number_format($car['rate_per_day'], 2); ?></p>
        <a href="/cars/view?id=<?php echo (int)$car['id']; ?>" class="btn btn-outline-primary">View</a>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
