<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Verify order belongs to user
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    redirect('orders.php');
}

// Get order items
$stmt = $pdo->prepare("SELECT oi.*, fi.name as food_name, fi.image FROM order_items oi JOIN food_items fi ON oi.food_item_id = fi.id WHERE oi.order_id = ?");
$stmt->execute([$id]);
$items = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container mt-5">
    <div class="d-flex align-items-center mb-4">
        <a href="orders.php" class="btn btn-outline-secondary me-3 btn-sm"><i class="fas fa-arrow-left"></i></a>
        <h2 class="fw-bold mb-0">Order Details #<?php echo $order['id']; ?></h2>
    </div>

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
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo $item['image'] ?: 'assets/images/placeholder-food.jpg'; ?>" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                            <span class="fw-bold"><?php echo $item['food_name']; ?></span>
                                        </div>
                                    </td>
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
                        <div class="col-md-5">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal</span>
                                <span>₱<?php echo number_format($order['total_amount'] - 49, 2); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Delivery Fee</span>
                                <span>₱49.00</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold fs-5 text-primary">
                                <span>Total</span>
                                <span>₱<?php echo number_format($order['total_amount'], 2); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Order Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="text-muted small fw-bold d-block mb-1">STATUS</label>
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
                        <span class="badge <?php echo $status_class[$order['status']]; ?> text-capitalize px-3 py-2">
                            <?php echo str_replace('_', ' ', $order['status']); ?>
                        </span>
                    </div>
                    <div class="mb-4">
                        <label class="text-muted small fw-bold d-block mb-1">ORDER DATE</label>
                        <span class="fw-bold"><?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></span>
                    </div>
                    <div class="mb-4">
                        <label class="text-muted small fw-bold d-block mb-1">DELIVERY ADDRESS</label>
                        <span class="text-dark"><?php echo nl2br($order['delivery_address']); ?></span>
                    </div>
                    <div class="mb-0">
                        <label class="text-muted small fw-bold d-block mb-1">PAYMENT METHOD</label>
                        <span class="badge bg-light text-dark border px-3 py-2">Cash on Delivery</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
