<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (isset($_POST['update_qty'])) {
    $item_id = (int)$_POST['item_id'];
    $qty = (int)$_POST['qty'];
    update_cart($item_id, $qty);
}

if (isset($_GET['remove'])) {
    $item_id = (int)$_GET['remove'];
    update_cart($item_id, 0);
    redirect('cart.php');
}

include 'includes/header.php';
?>

<div class="container my-5">
    <h2 class="fw-bold mb-4">Your Shopping Cart</h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="p-3">Item</th>
                                <th class="p-3">Price</th>
                                <th class="p-3">Quantity</th>
                                <th class="p-3">Subtotal</th>
                                <th class="p-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $cart = get_cart();
                            $total = 0;
                            $delivery_fee = 0;
                            if (empty($cart)):
                            ?>
                                <tr>
                                    <td colspan="5" class="text-center p-5">
                                        <div class="mb-3"><i class="fas fa-shopping-basket fs-1 text-muted"></i></div>
                                        <p class="text-muted">Your cart is empty.</p>
                                        <a href="index.php" class="btn btn-danger">Start Shopping</a>
                                    </td>
                                </tr>
                            <?php
                            else:
                                foreach ($cart as $item_id => $qty):
                                    $item = get_menu_item($pdo, $item_id);
                                    if ($item):
                                        $subtotal = $item['price'] * $qty;
                                        $total += $subtotal;
                                        if ($delivery_fee == 0) $delivery_fee = $item['delivery_fee'];
                            ?>
                                <tr class="align-middle">
                                    <td class="p-3">
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo htmlspecialchars($item['image'], ENT_QUOTES, "UTF-8"); ?>" class="rounded me-3" width="60" height="60" style="object-fit: cover;">
                                            <div>
                                                <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($item['name']); ?></h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-3">₱<?php echo number_format($item['price'], 2); ?></td>
                                    <td class="p-3">
                                        <form method="POST" class="d-flex align-items-center" style="max-width: 120px;">
                                            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                            <div class="input-group input-group-sm">
                                                <button type="submit" name="update_qty" class="btn btn-outline-secondary" onclick="this.form.qty.value--; if(this.form.qty.value < 0) this.form.qty.value=0;">-</button>
                                                <input type="number" name="qty" class="form-control text-center" value="<?php echo $qty; ?>" min="0" readonly>
                                                <button type="submit" name="update_qty" class="btn btn-outline-secondary" onclick="this.form.qty.value++;">+</button>
                                            </div>
                                        </form>
                                    </td>
                                    <td class="p-3 fw-bold">₱<?php echo number_format($subtotal, 2); ?></td>
                                    <td class="p-3">
                                        <a href="cart.php?remove=<?php echo $item['id']; ?>" class="text-muted"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php
                                    endif;
                                endforeach;
                            endif;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>₱<?php echo number_format($total, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Delivery Fee</span>
                        <span>₱<?php echo number_format($delivery_fee, 2); ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold mb-4 fs-5">
                        <span>Total</span>
                        <span class="text-danger">₱<?php echo number_format($total + $delivery_fee, 2); ?></span>
                    </div>
                    <?php if (is_logged_in()): ?>
                        <a href="checkout.php" class="btn btn-danger w-100 py-3 <?php echo empty($cart) ? 'disabled' : ''; ?>">Proceed to Checkout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-danger w-100 py-3 <?php echo empty($cart) ? 'disabled' : ''; ?>">Login to Checkout</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
