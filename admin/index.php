<?php
include 'header.php';

// Stats
$user_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$res_count = $pdo->query("SELECT COUNT(*) FROM restaurants")->fetchColumn();
$order_count = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'Delivered'")->fetchColumn() ?: 0;

$recent_orders = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <h6 class="text-uppercase small">Total Users</h6>
                <h2 class="fw-bold mb-0"><?php echo $user_count; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <h6 class="text-uppercase small">Total Restaurants</h6>
                <h2 class="fw-bold mb-0"><?php echo $res_count; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm bg-info text-white">
            <div class="card-body">
                <h6 class="text-uppercase small">Total Orders</h6>
                <h2 class="fw-bold mb-0"><?php echo $order_count; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body">
                <h6 class="text-uppercase small">Revenue (Delivered)</h6>
                <h2 class="fw-bold mb-0">₱<?php echo number_format($revenue, 2); ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Recent Orders</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-3">ID</th>
                        <th class="px-3">User</th>
                        <th class="px-3">Amount</th>
                        <th class="px-3">Status</th>
                        <th class="px-3">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $order): ?>
                        <tr>
                            <td class="px-3"><?php echo $order['id']; ?></td>
                            <td class="px-3"><?php echo htmlspecialchars($order['username']); ?></td>
                            <td class="px-3">₱<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td class="px-3"><span class="badge bg-secondary"><?php echo $order['status']; ?></span></td>
                            <td class="px-3"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
