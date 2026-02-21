<?php
include 'header.php';

$message = '';

if (isset($_POST['add_restaurant'])) {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $image = trim($_POST['image']);
    $rating = (float)$_POST['rating'];
    $time = trim($_POST['delivery_time']);
    $fee = (float)$_POST['delivery_fee'];
    $cat_id = (int)$_POST['category_id'];

    $stmt = $pdo->prepare("INSERT INTO restaurants (name, description, image, rating, delivery_time, delivery_fee, category_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$name, $desc, $image, $rating, $time, $fee, $cat_id])) {
        $message = "Restaurant added!";
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM restaurants WHERE id = ?");
    $stmt->execute([$id]);
    $message = "Restaurant deleted!";
}

$restaurants = $pdo->query("SELECT r.*, c.name as category_name FROM restaurants r LEFT JOIN categories c ON r.category_id = c.id")->fetchAll(PDO::FETCH_ASSOC);
$categories = get_categories($pdo);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manage Restaurants</h1>
    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#addModal">Add Restaurant</button>
</div>

<?php if ($message): ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="px-3">ID</th>
                    <th class="px-3">Name</th>
                    <th class="px-3">Category</th>
                    <th class="px-3">Rating</th>
                    <th class="px-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($restaurants as $res): ?>
                    <tr class="align-middle">
                        <td class="px-3"><?php echo $res['id']; ?></td>
                        <td class="px-3">
                            <div class="d-flex align-items-center">
                                <img src="<?php echo htmlspecialchars($res['image'], ENT_QUOTES, "UTF-8"); ?>" class="rounded me-2" width="40" height="40" style="object-fit: cover;">
                                <span><?php echo htmlspecialchars($res['name']); ?></span>
                            </div>
                        </td>
                        <td class="px-3"><?php echo htmlspecialchars($res['category_name'] ?: 'None'); ?></td>
                        <td class="px-3"><?php echo $res['rating']; ?></td>
                        <td class="px-3">
                            <a href="restaurants.php?delete=<?php echo $res['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Add Restaurant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image URL</label>
                        <input type="url" name="image" class="form-control">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Rating</label>
                            <input type="number" name="rating" class="form-control" step="0.1" min="0" max="5" value="4.0">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Delivery Fee</label>
                            <input type="number" name="delivery_fee" class="form-control" step="1" value="49">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Delivery Time (e.g. 20-30 min)</label>
                        <input type="text" name="delivery_time" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_restaurant" class="btn btn-danger">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
