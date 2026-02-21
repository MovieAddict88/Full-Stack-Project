<?php
include 'header.php';

$message = '';

if (isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    $image = trim($_POST['image']);
    $stmt = $pdo->prepare("INSERT INTO categories (name, image) VALUES (?, ?)");
    if ($stmt->execute([$name, $image])) {
        $message = "Category added successfully!";
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $message = "Category deleted!";
}

$categories = get_categories($pdo);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manage Categories</h1>
</div>

<?php if ($message): ?>
    <div class="alert alert-success"><?php echo $message; ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Add New Category</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image URL</label>
                        <input type="url" name="image" class="form-control" placeholder="https://...">
                    </div>
                    <button type="submit" name="add_category" class="btn btn-danger w-100">Add Category</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-3">ID</th>
                            <th class="px-3">Image</th>
                            <th class="px-3">Name</th>
                            <th class="px-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr class="align-middle">
                                <td class="px-3"><?php echo $cat['id']; ?></td>
                                <td class="px-3">
                                    <img src="<?php echo htmlspecialchars($cat['image'], ENT_QUOTES, "UTF-8"); ?>" class="rounded" width="40" height="40" style="object-fit: cover;">
                                </td>
                                <td class="px-3"><?php echo htmlspecialchars($cat['name']); ?></td>
                                <td class="px-3">
                                    <a href="categories.php?delete=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this category?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
