<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$success = '';
$error = '';

// Handle Actions
if (isset($_POST['add_restaurant'])) {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $address = sanitize($_POST['address']);
    $category_id = (int)$_POST['category_id'];
    $image = sanitize($_POST['image']);

    if (!empty($name)) {
        $stmt = $pdo->prepare("INSERT INTO restaurants (name, description, address, category_id, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $address, $category_id, $image]);
        $success = "Restaurant added successfully.";
    }
}

if (isset($_POST['edit_restaurant'])) {
    $id = (int)$_POST['id'];
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $address = sanitize($_POST['address']);
    $category_id = (int)$_POST['category_id'];
    $image = sanitize($_POST['image']);

    if (!empty($name)) {
        $stmt = $pdo->prepare("UPDATE restaurants SET name = ?, description = ?, address = ?, category_id = ?, image = ? WHERE id = ?");
        $stmt->execute([$name, $description, $address, $category_id, $image, $id]);
        $success = "Restaurant updated successfully.";
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM restaurants WHERE id = ?");
    $stmt->execute([$id]);
    $success = "Restaurant deleted successfully.";
}

$restaurants = $pdo->query("SELECT r.*, c.name as category_name FROM restaurants r LEFT JOIN categories c ON r.category_id = c.id ORDER BY r.id DESC")->fetchAll();
$categories = getCategories($pdo);

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Manage Restaurants</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-plus me-2"></i>Add New Restaurant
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
                        <th>CATEGORY</th>
                        <th>ADDRESS</th>
                        <th class="text-end pe-4">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($restaurants as $res): ?>
                    <tr>
                        <td class="ps-4"><?php echo $res['id']; ?></td>
                        <td>
                            <img src="<?php echo $res['image'] ?: '../assets/images/placeholder-restaurant.jpg'; ?>" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                        </td>
                        <td class="fw-bold"><?php echo $res['name']; ?></td>
                        <td><span class="badge bg-light text-dark border"><?php echo $res['category_name']; ?></span></td>
                        <td class="small"><?php echo $res['address']; ?></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-outline-info me-2 edit-btn"
                                    data-id="<?php echo $res['id']; ?>"
                                    data-name="<?php echo $res['name']; ?>"
                                    data-description="<?php echo $res['description']; ?>"
                                    data-address="<?php echo $res['address']; ?>"
                                    data-category_id="<?php echo $res['category_id']; ?>"
                                    data-image="<?php echo $res['image']; ?>"
                                    data-bs-toggle="modal" data-bs-target="#editModal">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="restaurants.php?delete=<?php echo $res['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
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
                    <h5 class="modal-title">Add New Restaurant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Restaurant Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image URL</label>
                        <input type="text" name="image" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_restaurant" class="btn btn-primary">Save Restaurant</button>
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
                    <h5 class="modal-title">Edit Restaurant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Restaurant Name</label>
                            <input type="text" name="name" id="edit-name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" id="edit-category_id" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="edit-description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" id="edit-address" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image URL</label>
                        <input type="text" name="image" id="edit-image" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_restaurant" class="btn btn-primary">Update Restaurant</button>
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
        $('#edit-address').val($(this).data('address'));
        $('#edit-category_id').val($(this).data('category_id'));
        $('#edit-image').val($(this).data('image'));
    });
});
</script>

<?php include 'includes/footer.php'; ?>
