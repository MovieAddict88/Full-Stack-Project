<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    $_SESSION['success'] = "Please login to place an order.";
    redirect('login.php');
}

if (empty($_SESSION['cart'])) {
    redirect('index.php');
}

// Get user address
$stmt = $pdo->prepare("SELECT address FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = sanitize($_POST['address']);
    $total_amount = getCartTotal() + 49; // Including delivery fee

    if (empty($address)) {
        $error = "Please provide a delivery address.";
    } else {
        try {
            $pdo->beginTransaction();

            // Create Order
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, delivery_address) VALUES (?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $total_amount, $address]);
            $order_id = $pdo->lastInsertId();

            // Add Order Items
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, food_item_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($_SESSION['cart'] as $item_id => $item) {
                $stmt->execute([$order_id, $item_id, $item['quantity'], $item['price']]);
            }

            $pdo->commit();

            // Clear Cart
            $_SESSION['cart'] = [];

            $_SESSION['order_success'] = "Thank you! Your order has been placed successfully.";
            redirect('orders.php');

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Failed to place order: " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h3 class="fw-bold mb-4">Checkout</h3>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <h5 class="mb-3">Delivery Information</h5>
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">DELIVERY ADDRESS</label>
                        <textarea name="address" class="form-control" rows="3" required><?php echo $user['address']; ?></textarea>
                    </div>

                    <h5 class="mb-3">Payment Method</h5>
                    <div class="mb-4">
                        <div class="form-check p-3 border rounded mb-2">
                            <input class="form-check-input ms-0 me-3" type="radio" name="payment" id="cod" checked>
                            <label class="form-check-label fw-bold" for="cod">
                                Cash on Delivery (COD)
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">Place Order (₱<?php echo number_format(getCartTotal() + 49, 2); ?>)</button>
                </form>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3">Order Summary</h5>
                <?php foreach ($_SESSION['cart'] as $item): ?>
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted"><?php echo $item['quantity']; ?>x <?php echo $item['name']; ?></span>
                    <span>₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                </div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <span>₱<?php echo number_format(getCartTotal(), 2); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2 text-success">
                    <span>Delivery Fee</span>
                    <span>₱49.00</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total</span>
                    <span class="text-primary">₱<?php echo number_format(getCartTotal() + 49, 2); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
