<?php
require_once __DIR__ . '/../config/config.php';
$db = Database::getInstance();

$brand = trim($_GET['brand'] ?? '');
$type = trim($_GET['type'] ?? '');
$min = is_numeric($_GET['min'] ?? null) ? (float)$_GET['min'] : null;
$max = is_numeric($_GET['max'] ?? null) ? (float)$_GET['max'] : null;
$availability = isset($_GET['availability']) ? (int)$_GET['availability'] : null;

$where = [];
$params = [];
if ($brand !== '') { $where[] = 'brand LIKE :brand'; $params['brand'] = "%$brand%"; }
if ($type !== '') { $where[] = 'type = :type'; $params['type'] = $type; }
if ($min !== null) { $where[] = 'price_per_day >= :min'; $params['min'] = $min; }
if ($max !== null) { $where[] = 'price_per_day <= :max'; $params['max'] = $max; }
if ($availability !== null) { $where[] = 'availability = :availability'; $params['availability'] = $availability; }

$sql = 'SELECT * FROM cars';
if ($where) { $sql .= ' WHERE ' . implode(' AND ', $where); }
$sql .= ' ORDER BY created_at DESC';
$cars = $db->fetchAll($sql, $params);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<h1 class="h3 mb-3">Browse Cars</h1>
<form class="row g-3 mb-4" method="get">
  <div class="col-12 col-sm-6 col-md-3">
    <label class="form-label">Brand</label>
    <input type="text" class="form-control" name="brand" value="<?= Helpers::e($brand) ?>" placeholder="e.g. Toyota">
  </div>
  <div class="col-12 col-sm-6 col-md-3">
    <label class="form-label">Type</label>
    <select class="form-select" name="type">
      <option value="">Any</option>
      <?php foreach (["SUV","Sedan","Hatchback","Van","Truck","Coupe"] as $t): ?>
        <option value="<?= $t ?>" <?= $type===$t?'selected':'' ?>><?= $t ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-6 col-md-2">
    <label class="form-label">Min Price</label>
    <input type="number" step="0.01" class="form-control" name="min" value="<?= Helpers::e((string)($min ?? '')) ?>">
  </div>
  <div class="col-6 col-md-2">
    <label class="form-label">Max Price</label>
    <input type="number" step="0.01" class="form-control" name="max" value="<?= Helpers::e((string)($max ?? '')) ?>">
  </div>
  <div class="col-12 col-md-2 d-flex align-items-end">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" value="1" id="availCheck" name="availability" <?= $availability===1?'checked':'' ?>>
      <label class="form-check-label" for="availCheck">Available only</label>
    </div>
  </div>
  <div class="col-12">
    <button class="btn btn-primary" type="submit">Filter</button>
    <a class="btn btn-outline-secondary" href="<?= Helpers::url('public/cars.php') ?>">Reset</a>
  </div>
</form>

<div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4">
  <?php foreach ($cars as $car): ?>
    <div class="col">
      <div class="card h-100 card-hover">
        <img class="card-img-top" src="<?= Helpers::e($car['image'] ?: Helpers::asset('images/placeholder-car.svg')) ?>" alt="Car">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title mb-1"><?= Helpers::e($car['brand'] . ' ' . $car['model']) ?></h5>
          <div class="text-muted small mb-2">Type: <?= Helpers::e($car['type']) ?></div>
          <div class="mt-auto">
            <div class="fw-semibold mb-2"><?= Helpers::money((float)$car['price_per_day']) ?>/day</div>
            <div class="d-grid gap-2">
              <a class="btn btn-outline-primary" href="<?= Helpers::url('public/car_details.php?id=' . (int)$car['id']) ?>">View</a>
              <a class="btn btn-primary" href="<?= Helpers::url('public/login.php?next=' . urlencode('user/book_car.php?car_id=' . (int)$car['id'])) ?>">Book Now</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  <?php if (!$cars): ?>
    <div class="col"><div class="alert alert-info">No cars found for selected filters.</div></div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
