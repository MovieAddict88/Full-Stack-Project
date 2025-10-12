<?php
require_once __DIR__ . '/../config/config.php';
$db = Database::getInstance();
$id = (int)($_GET['id'] ?? 0);
$car = $db->fetch('SELECT * FROM cars WHERE id = :id', ['id' => $id]);
if (!$car) {
    http_response_code(404);
    echo 'Car not found';
    exit;
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="row g-4">
  <div class="col-md-6">
    <div id="carCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <?php
        $images = [];
        if (!empty($car['image'])) { $images[] = $car['image']; }
        $extra = $db->fetchAll('SELECT image_url FROM car_images WHERE car_id = :id ORDER BY id', ['id' => $car['id']]);
        foreach ($extra as $img) { if (!empty($img['image_url'])) { $images[] = $img['image_url']; } }
        if (!$images) { $images[] = Helpers::asset('images/placeholder-car.svg'); }
        foreach ($images as $i => $img): ?>
          <div class="carousel-item <?= $i===0 ? 'active' : '' ?>">
            <img src="<?= Helpers::e($img) ?>" class="d-block w-100 rounded" alt="Car image">
          </div>
        <?php endforeach; ?>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </div>
  <div class="col-md-6">
    <h1 class="h3 mb-1"><?= Helpers::e($car['brand'] . ' ' . $car['model']) ?></h1>
    <div class="text-muted mb-2">Type: <?= Helpers::e($car['type']) ?></div>
    <div class="h4 mb-3 text-primary"><?= Helpers::money((float)$car['price_per_day']) ?>/day</div>
    <p class="text-muted">Enjoy a smooth and comfortable ride with this well-maintained vehicle. Perfect for city trips, vacations, or business travel.</p>
    <div class="d-flex gap-2">
      <a class="btn btn-primary" href="<?= Helpers::url('public/login.php?next=' . urlencode('user/book_car.php?car_id=' . (int)$car['id'])) ?>">Book Now</a>
      <a class="btn btn-outline-secondary" href="<?= Helpers::url('public/cars.php') ?>">Back to Cars</a>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
