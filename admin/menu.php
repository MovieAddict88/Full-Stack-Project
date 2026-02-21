<?php
include 'header.php';

$message = '';

if (isset($_POST['add_item'])) {
    $res_id = (int)$_POST['restaurant_id'];
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $image = trim($_POST['image']);

    $stmt = $pdo->prepare("INSERT INTO menu_items (restaurant_id, name, description, price, image) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$res_id, $name, $desc, $price, $image])) {
        $message = "Menu item added!";
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
    $stmt->execute([$id]);
    $message = "Menu item deleted!";
}

$items = $pdo->query("SELECT m.*, r.name as restaurant_name FROM menu_items m JOIN restaurants r ON m.restaurant_id = r.id ORDER BY r.name ASC")->fetchAll(PDO::FETCH_ASSOC);
$restaurants = $pdo->query("SELECT id, name FROM restaurants ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manage Menu Items</h1>
    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#addItemModal">Add Menu Item</button>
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
                    <th class="px-3">Restaurant</th>
                    <th class="px-3">Item Name</th>
                    <th class="px-3">Price</th>
                    <th class="px-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr class="align-middle">
                        <td class="px-3"><?php echo $item['id']; ?></td>
                        <td class="px-3 small"><?php echo htmlspecialchars($item['restaurant_name']); ?></td>
                        <td class="px-3">
                            <div class="d-flex align-items-center">
                                <img src="<?php echo htmlspecialchars($item['image'], ENT_QUOTES, "UTF-8"); ?>" class="rounded me-2" width="40" height="40" style="object-fit: cover;">
                                <span><?php echo htmlspecialchars($item['name']); ?></span>
                            </div>
                        </td>
                        <td class="px-3">₱<?php echo number_format($item['price'], 2); ?></td>
                        <td class="px-3">
                            <a href="menu.php?delete=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Add Menu Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Restaurant</label>
                        <select name="restaurant_id" class="form-select" required>
                            <?php foreach ($restaurants as $res): ?>
                                <option value="<?php echo $res['id']; ?>"><?php echo htmlspecialchars($res['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Item Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" name="price" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image URL</label>
                        <input type="url" name="image" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_item" class="btn btn-danger">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
