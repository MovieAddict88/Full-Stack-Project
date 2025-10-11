<h2 class="mb-3">Manage Cars</h2>
<div class="card mb-3">
  <div class="card-body">
    <form method="post" action="/admin/cars" class="row g-3">
      <div class="col-md-3"><input class="form-control" name="model" placeholder="Model" required></div>
      <div class="col-md-2"><input class="form-control" name="rate_per_day" type="number" step="0.01" placeholder="Rate/Day" required></div>
      <div class="col-md-2"><input class="form-control" name="seats" type="number" value="4"></div>
      <div class="col-md-2">
        <select class="form-select" name="transmission">
          <option value="AT">AT</option>
          <option value="MT">MT</option>
        </select>
      </div>
      <div class="col-md-3"><input class="form-control" name="image_url" placeholder="Image URL"></div>
      <div class="col-12"><button class="btn btn-success">Add Car</button></div>
    </form>
  </div>
</div>

<table class="table table-striped">
  <thead><tr><th>ID</th><th>Model</th><th>Rate</th><th>Seats</th><th>Trans</th><th>Active</th><th>Action</th></tr></thead>
  <tbody>
    <?php foreach ($cars as $car): ?>
    <tr>
      <td><?php echo (int)$car['id']; ?></td>
      <td><?php echo htmlspecialchars($car['model']); ?></td>
      <td><?php echo number_format($car['rate_per_day'],2); ?></td>
      <td><?php echo (int)$car['seats']; ?></td>
      <td><?php echo htmlspecialchars($car['transmission']); ?></td>
      <td><?php echo (int)$car['is_active'] ? 'Yes' : 'No'; ?></td>
      <td>
        <form method="post" action="/admin/cars/update" class="d-inline">
          <input type="hidden" name="id" value="<?php echo (int)$car['id']; ?>">
          <input name="model" value="<?php echo htmlspecialchars($car['model']); ?>">
          <input name="rate_per_day" type="number" step="0.01" value="<?php echo (float)$car['rate_per_day']; ?>">
          <input name="seats" type="number" value="<?php echo (int)$car['seats']; ?>">
          <select name="transmission"><option <?php echo $car['transmission']==='AT'?'selected':''; ?>>AT</option><option <?php echo $car['transmission']==='MT'?'selected':''; ?>>MT</option></select>
          <input name="image_url" value="<?php echo htmlspecialchars($car['image_url']); ?>">
          <select name="is_active"><option value="1" <?php echo $car['is_active']?'selected':''; ?>>Yes</option><option value="0" <?php echo !$car['is_active']?'selected':''; ?>>No</option></select>
          <button class="btn btn-sm btn-primary">Save</button>
        </form>
        <form method="post" action="/admin/cars/delete" class="d-inline ms-2">
          <input type="hidden" name="id" value="<?php echo (int)$car['id']; ?>">
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
