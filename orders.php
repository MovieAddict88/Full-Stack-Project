<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="container my-5">
    <h2 class="fw-bold mb-4">My Orders</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Your order has been placed successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-5 text-center">
                <i class="fas fa-receipt fs-1 text-muted mb-3"></i>
                <p class="text-muted">You haven't placed any orders yet.</p>
                <a href="index.php" class="btn btn-danger">Order Now</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($orders as $order): ?>
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted small">Order #<?php echo $order['id']; ?></span>
                                <span class="mx-2 text-muted">|</span>
                                <span class="text-muted small"><?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></span>
                            </div>
                            <span class="badge <?php
                                echo match($order['status']) {
                                    'Pending' => 'bg-secondary',
                                    'Preparing' => 'bg-info',
                                    'On the Way' => 'bg-warning text-dark',
                                    'Delivered' => 'bg-success',
                                    'Cancelled' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                            ?>"><?php echo $order['status']; ?></span>
                        </div>
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6 class="fw-bold mb-3">Items:</h6>
                                    <?php
                                    $stmt_items = $pdo->prepare("SELECT oi.*, mi.name FROM order_items oi JOIN menu_items mi ON oi.menu_item_id = mi.id WHERE oi.order_id = ?");
                                    $stmt_items->execute([$order['id']]);
                                    $items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);
                                    foreach ($items as $item):
                                    ?>
                                        <div class="small mb-1"><?php echo $item['quantity']; ?>x <?php echo htmlspecialchars($item['name']); ?> (₱<?php echo number_format($item['price'], 2); ?>)</div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <div class="text-muted small mb-1">Total Amount:</div>
                                    <div class="fw-bold fs-5 text-danger">₱<?php echo number_format($order['total_amount'], 2); ?></div>
                                    <div class="text-muted small mt-2">Payment: <?php echo $order['payment_method']; ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
