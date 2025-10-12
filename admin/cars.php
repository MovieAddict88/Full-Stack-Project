<?php
require_once __DIR__ . '/../config/config.php';
Helpers::requireAdmin();
$db = Database::getInstance();

$action = $_GET['action'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Helpers::validateCsrfOrAbort($_POST['csrf_token'] ?? null);
    if ($_POST['form'] === 'create') {
        $brand = trim($_POST['brand'] ?? '');
        $model = trim($_POST['model'] ?? '');
        $type = trim($_POST['type'] ?? 'Sedan');
        $price = (float)($_POST['price_per_day'] ?? 0);
        $avail = isset($_POST['availability']) ? 1 : 0;
        // Handle multiple images; first becomes cover image
        $coverPath = '';
        $paths = [];
        if (!empty($_FILES['images']) && is_array($_FILES['images']['name'])) {
            $uploadDir = __DIR__ . '/../assets/uploads/cars/';
            @mkdir($uploadDir, 0775, true);
            $names = $_FILES['images']['name'];
            $tmps = $_FILES['images']['tmp_name'];
            for ($i = 0; $i < count($names); $i++) {
                if (!$names[$i]) { continue; }
                $ext = pathinfo($names[$i], PATHINFO_EXTENSION);
                $fname = uniqid('car_', true) . '.' . strtolower($ext);
                if (@move_uploaded_file($tmps[$i], $uploadDir . $fname)) {
                    $paths[] = Helpers::url('assets/uploads/cars/' . $fname);
                }
            }
            if ($paths) { $coverPath = $paths[0]; }
        }
        $db->query('INSERT INTO cars (brand, model, type, price_per_day, image, availability, created_at) VALUES (:brand,:model,:type,:price,:image,:avail,NOW())', [
            'brand' => $brand,
            'model' => $model,
            'type' => $type,
            'price' => $price,
            'image' => $coverPath,
            'avail' => $avail,
        ]);
        $newCarId = (int)$db->lastInsertId();
        // Store additional images
        if (count($paths) > 1) {
            for ($i = 1; $i < count($paths); $i++) {
                $db->query('INSERT INTO car_images (car_id, image_url, created_at) VALUES (:id,:url,NOW())', [
                    'id' => $newCarId, 'url' => $paths[$i]
                ]);
            }
        }
        Helpers::redirect('admin/cars.php');
    }
    if ($_POST['form'] === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $db->query('DELETE FROM cars WHERE id = :id', ['id' => $id]);
        Helpers::redirect('admin/cars.php');
    }
}

$cars = $db->fetchAll('SELECT * FROM cars ORDER BY created_at DESC');
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1 class="h4 mb-3">Manage Cars</h1>
<div class="card mb-4">
  <div class="card-body">
    <h2 class="h5">Add New Car</h2>
    <form method="post" enctype="multipart/form-data">
      <?= Helpers::csrfField() ?>
      <input type="hidden" name="form" value="create">
      <div class="row g-3">
        <div class="col-md-3"><input class="form-control" name="brand" placeholder="Brand" required></div>
        <div class="col-md-3"><input class="form-control" name="model" placeholder="Model" required></div>
        <div class="col-md-2">
          <select class="form-select" name="type">
            <?php foreach (["SUV","Sedan","Hatchback","Van","Truck","Coupe"] as $t): ?>
              <option value="<?= $t ?>"><?= $t ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2"><input class="form-control" type="number" step="0.01" name="price_per_day" placeholder="Price/day" required></div>
        <div class="col-md-3"><input class="form-control" type="file" name="images[]" accept="image/*" multiple></div>
        <div class="col-12 d-flex align-items-center gap-2">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="availability" id="avail">
            <label class="form-check-label" for="avail">Available</label>
          </div>
          <button class="btn btn-primary" type="submit">Add Car</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="table-responsive bg-white rounded shadow-sm">
  <table class="table align-middle">
    <thead class="table-light">
      <tr>
        <th>Image</th>
        <th>Brand</th>
        <th>Model</th>
        <th>Type</th>
        <th>Price/Day</th>
        <th>Available</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($cars as $c): ?>
        <tr>
          <td style="width:88px"><img src="<?= Helpers::e($c['image'] ?: Helpers::asset('images/placeholder-car.svg')) ?>" class="rounded" style="width:80px;height:48px;object-fit:cover"></td>
          <td><?= Helpers::e($c['brand']) ?></td>
          <td><?= Helpers::e($c['model']) ?></td>
          <td><?= Helpers::e($c['type']) ?></td>
          <td><?= Helpers::money((float)$c['price_per_day']) ?></td>
          <td><?= $c['availability'] ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' ?></td>
          <td class="text-end">
            <form method="post" onsubmit="return confirm('Delete this car?')" class="d-inline">
              <?= Helpers::csrfField() ?>
              <input type="hidden" name="form" value="delete">
              <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
              <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$cars): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">No cars yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
