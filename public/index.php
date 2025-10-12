<?php
require_once __DIR__ . '/../config/config.php';
$db = Database::getInstance();
$cars = $db->fetchAll('SELECT * FROM cars WHERE availability = 1 ORDER BY created_at DESC LIMIT 8');
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="hero p-4 p-md-5 mb-4">
  <div class="row align-items-center">
    <div class="col-lg-6">
      <h1 class="display-5 fw-bold">Rent Your Next Ride Effortlessly</h1>
      <p class="lead text-muted">Browse a wide range of cars with transparent pricing. Book online in minutes and hit the road with confidence.</p>
      <a href="<?= Helpers::url('public/cars.php') ?>" class="btn btn-primary btn-lg">Browse Cars</a>
    </div>
    <div class="col-lg-6 mt-4 mt-lg-0">
      <img class="img-fluid" src="<?= Helpers::asset('images/hero-car.svg') ?>" alt="Car">
    </div>
  </div>
</section>

<h2 class="h4 mb-3">Popular Cars</h2>
<div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4">
  <?php foreach ($cars as $car): ?>
    <div class="col">
      <div class="card h-100 card-hover">
        <img class="card-img-top" src="<?= Helpers::e($car['image'] ?: Helpers::asset('images/placeholder-car.jpg')) ?>" alt="Car">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title mb-1"><?= Helpers::e($car['brand'] . ' ' . $car['model']) ?></h5>
          <div class="text-muted small mb-2">Type: <?= Helpers::e($car['type']) ?></div>
          <div class="mt-auto">
            <div class="fw-semibold mb-2"><?= Helpers::money((float)$car['price_per_day']) ?>/day</div>
            <a class="btn btn-outline-primary w-100" href="<?= Helpers::url('public/car_details.php?id=' . (int)$car['id']) ?>">View</a>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
