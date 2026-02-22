<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$success = '';
$error = '';

// Handle Actions
if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = sanitize($_POST['status']);

    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);
    $success = "Order #$order_id status updated to $status.";
}

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'view' && $id > 0) {
    // View Details
    $stmt = $pdo->prepare("SELECT o.*, u.name as user_name, u.email as user_email, u.phone as user_phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
    $stmt->execute([$id]);
    $order = $stmt->fetch();

    if (!$order) redirect('orders.php');

    $stmt = $pdo->prepare("SELECT oi.*, fi.name as food_name FROM order_items oi JOIN food_items fi ON oi.food_item_id = fi.id WHERE oi.order_id = ?");
    $stmt->execute([$id]);
    $items = $stmt->fetchAll();
} else {
    // List Orders
    $orders = $pdo->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC")->fetchAll();
}

include 'includes/header.php';
?>

<div class="mb-4">
    <h2 class="fw-bold"><?php echo $action === 'view' ? "Order #$id Details" : "Manage Orders"; ?></h2>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($action === 'view'): ?>
    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Items Ordered</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light text-muted small">
                                <tr>
                                    <th class="ps-4">ITEM</th>
                                    <th>PRICE</th>
                                    <th class="text-center">QTY</th>
                                    <th class="text-end pe-4">SUBTOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                <tr>
                                    <td class="ps-4 py-3 fw-bold"><?php echo $item['food_name']; ?></td>
                                    <td>₱<?php echo number_format($item['price'], 2); ?></td>
                                    <td class="text-center"><?php echo $item['quantity']; ?></td>
                                    <td class="text-end pe-4 fw-bold">₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white py-3 px-4">
                    <div class="row justify-content-end">
                        <div class="col-md-5 text-end">
                            <h5 class="fw-bold text-primary">Total: ₱<?php echo number_format($order['total_amount'], 2); ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Customer Info</h5>
                </div>
                <div class="card-body">
                    <p class="mb-1 fw-bold"><?php echo $order['user_name']; ?></p>
                    <p class="mb-1 text-muted small"><?php echo $order['user_email']; ?></p>
                    <p class="mb-3 text-muted small"><?php echo $order['user_phone']; ?></p>
                    <hr>
                    <label class="text-muted small fw-bold d-block mb-1">DELIVERY ADDRESS</label>
                    <p class="small"><?php echo nl2br($order['delivery_address']); ?></p>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Update Status</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="order_id" value="<?php echo $id; ?>">
                        <div class="mb-3">
                            <select name="status" class="form-select">
                                <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo $order['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="preparing" <?php echo $order['status'] == 'preparing' ? 'selected' : ''; ?>>Preparing</option>
                                <option value="out_for_delivery" <?php echo $order['status'] == 'out_for_delivery' ? 'selected' : ''; ?>>Out for Delivery</option>
                                <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" name="update_status" class="btn btn-primary w-100">Update Order Status</button>
                    </form>
                </div>
            </div>
            <a href="orders.php" class="btn btn-link text-muted mt-3"><i class="fas fa-arrow-left me-2"></i>Back to Orders</a>
        </div>
    </div>
<?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light text-muted small">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>CUSTOMER</th>
                            <th>DATE</th>
                            <th>TOTAL</th>
                            <th>STATUS</th>
                            <th class="text-end pe-4">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $o): ?>
                        <tr>
                            <td class="ps-4 fw-bold">#<?php echo $o['id']; ?></td>
                            <td><?php echo $o['user_name']; ?></td>
                            <td><?php echo date('M d, Y H:i', strtotime($o['created_at'])); ?></td>
                            <td class="fw-bold">₱<?php echo number_format($o['total_amount'], 2); ?></td>
                            <td>
                                <?php
                                $status_class = [
                                    'pending' => 'bg-secondary',
                                    'confirmed' => 'bg-info',
                                    'preparing' => 'bg-warning text-dark',
                                    'out_for_delivery' => 'bg-primary',
                                    'delivered' => 'bg-success',
                                    'cancelled' => 'bg-danger'
                                ];
                                ?>
                                <span class="badge <?php echo $status_class[$o['status']]; ?> text-capitalize">
                                    <?php echo str_replace('_', ' ', $o['status']); ?>
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="orders.php?action=view&id=<?php echo $o['id']; ?>" class="btn btn-sm btn-outline-primary">View Details</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
