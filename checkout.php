<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$cart = get_cart();
if (empty($cart)) {
    redirect('index.php');
}

include 'includes/header.php';

$total = 0;
$delivery_fee = 0;
foreach ($cart as $item_id => $qty) {
    $item = get_menu_item($pdo, $item_id);
    if ($item) {
        $total += $item['price'] * $qty;
        if ($delivery_fee == 0) $delivery_fee = $item['delivery_fee'];
    }
}
$grand_total = $total + $delivery_fee;
?>

<div class="container my-5">
    <h2 class="fw-bold mb-4">Checkout</h2>

    <div class="row">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Delivery Details</h5>
                    <form action="api/place_order.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Delivery Address</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="Enter your full address (Street, Barangay, City)" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" value="Cash on Delivery" checked>
                                <label class="form-check-label">Cash on Delivery</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" value="GCash" disabled>
                                <label class="form-check-label text-muted">GCash (Coming Soon)</label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-danger btn-lg w-100 mt-3">Confirm Order</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Review</h5>
                    <?php
                    foreach ($cart as $item_id => $qty):
                        $item = get_menu_item($pdo, $item_id);
                        if ($item):
                    ?>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span><?php echo $qty; ?>x <?php echo htmlspecialchars($item['name']); ?></span>
                            <span>₱<?php echo number_format($item['price'] * $qty, 2); ?></span>
                        </div>
                    <?php
                        endif;
                    endforeach;
                    ?>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>₱<?php echo number_format($total, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Delivery Fee</span>
                        <span>₱<?php echo number_format($delivery_fee, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold fs-5 text-danger">
                        <span>Grand Total</span>
                        <span>₱<?php echo number_format($grand_total, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
