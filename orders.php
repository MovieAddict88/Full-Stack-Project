<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container mt-5">
    <h2 class="fw-bold mb-4">My Orders</h2>

    <?php if (isset($_SESSION['order_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['order_success']; unset($_SESSION['order_success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
        <div class="card border-0 shadow-sm p-5 text-center">
            <i class="fas fa-receipt fs-1 text-muted mb-3"></i>
            <h4>No orders yet</h4>
            <p class="text-muted">You haven't placed any orders yet. Start ordering your favorite food!</p>
            <a href="index.php" class="btn btn-primary mt-2">Discover Restaurants</a>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($orders as $order): ?>
            <div class="col-12 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <span class="text-muted small d-block">ORDER ID</span>
                                <span class="fw-bold text-primary">#<?php echo $order['id']; ?></span>
                            </div>
                            <div class="col-md-3">
                                <span class="text-muted small d-block">DATE</span>
                                <span class="fw-bold"><?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></span>
                            </div>
                            <div class="col-md-2">
                                <span class="text-muted small d-block">TOTAL AMOUNT</span>
                                <span class="fw-bold text-dark">₱<?php echo number_format($order['total_amount'], 2); ?></span>
                            </div>
                            <div class="col-md-3">
                                <span class="text-muted small d-block">STATUS</span>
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
                                <span class="badge <?php echo $status_class[$order['status']]; ?> text-capitalize px-3">
                                    <?php echo str_replace('_', ' ', $order['status']); ?>
                                </span>
                            </div>
                            <div class="col-md-2 text-md-end mt-3 mt-md-0">
                                <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-outline-primary btn-sm px-3">View Details</a>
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
