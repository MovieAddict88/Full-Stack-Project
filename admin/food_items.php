<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$success = '';
$error = '';

// Handle Actions
if (isset($_POST['add_food'])) {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = (float)$_POST['price'];
    $restaurant_id = (int)$_POST['restaurant_id'];
    $image = sanitize($_POST['image']);

    if (!empty($name)) {
        $stmt = $pdo->prepare("INSERT INTO food_items (name, description, price, restaurant_id, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $price, $restaurant_id, $image]);
        $success = "Food item added successfully.";
    }
}

if (isset($_POST['edit_food'])) {
    $id = (int)$_POST['id'];
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = (float)$_POST['price'];
    $restaurant_id = (int)$_POST['restaurant_id'];
    $image = sanitize($_POST['image']);

    if (!empty($name)) {
        $stmt = $pdo->prepare("UPDATE food_items SET name = ?, description = ?, price = ?, restaurant_id = ?, image = ? WHERE id = ?");
        $stmt->execute([$name, $description, $price, $restaurant_id, $image, $id]);
        $success = "Food item updated successfully.";
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM food_items WHERE id = ?");
    $stmt->execute([$id]);
    $success = "Food item deleted successfully.";
}

$food_items = $pdo->query("SELECT f.*, r.name as restaurant_name FROM food_items f JOIN restaurants r ON f.restaurant_id = r.id ORDER BY f.id DESC")->fetchAll();
$restaurants = $pdo->query("SELECT id, name FROM restaurants ORDER BY name ASC")->fetchAll();

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Manage Food Items</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-plus me-2"></i>Add New Food Item
    </button>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="bg-light text-muted small">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>IMAGE</th>
                        <th>NAME</th>
                        <th>RESTAURANT</th>
                        <th>PRICE</th>
                        <th class="text-end pe-4">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($food_items as $food): ?>
                    <tr>
                        <td class="ps-4"><?php echo $food['id']; ?></td>
                        <td>
                            <img src="<?php echo $food['image'] ?: '../assets/images/placeholder-food.jpg'; ?>" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                        </td>
                        <td class="fw-bold"><?php echo $food['name']; ?></td>
                        <td><?php echo $food['restaurant_name']; ?></td>
                        <td class="fw-bold text-primary">₱<?php echo number_format($food['price'], 2); ?></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-outline-info me-2 edit-btn"
                                    data-id="<?php echo $food['id']; ?>"
                                    data-name="<?php echo $food['name']; ?>"
                                    data-description="<?php echo $food['description']; ?>"
                                    data-price="<?php echo $food['price']; ?>"
                                    data-restaurant_id="<?php echo $food['restaurant_id']; ?>"
                                    data-image="<?php echo $food['image']; ?>"
                                    data-bs-toggle="modal" data-bs-target="#editModal">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="food_items.php?delete=<?php echo $food['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Food Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Food Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Restaurant</label>
                            <select name="restaurant_id" class="form-select" required>
                                <?php foreach ($restaurants as $res): ?>
                                    <option value="<?php echo $res['id']; ?>"><?php echo $res['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price (₱)</label>
                            <input type="number" step="0.01" name="price" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Image URL</label>
                            <input type="text" name="image" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_food" class="btn btn-primary">Save Food Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="id" id="edit-id">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Food Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Food Name</label>
                            <input type="text" name="name" id="edit-name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Restaurant</label>
                            <select name="restaurant_id" id="edit-restaurant_id" class="form-select" required>
                                <?php foreach ($restaurants as $res): ?>
                                    <option value="<?php echo $res['id']; ?>"><?php echo $res['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price (₱)</label>
                            <input type="number" step="0.01" name="price" id="edit-price" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Image URL</label>
                            <input type="text" name="image" id="edit-image" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="edit-description" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_food" class="btn btn-primary">Update Food Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.edit-btn').click(function() {
        $('#edit-id').val($(this).data('id'));
        $('#edit-name').val($(this).data('name'));
        $('#edit-description').val($(this).data('description'));
        $('#edit-price').val($(this).data('price'));
        $('#edit-restaurant_id').val($(this).data('restaurant_id'));
        $('#edit-image').val($(this).data('image'));
    });
});
</script>

<?php include 'includes/footer.php'; ?>
