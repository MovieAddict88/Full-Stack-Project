<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

include 'includes/header.php';
?>

<div class="container mt-5">
    <h2 class="fw-bold mb-4">Your Shopping Cart</h2>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <?php if (empty($_SESSION['cart'])): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fs-1 text-muted mb-3"></i>
                        <h4>Your cart is empty</h4>
                        <p class="text-muted">Looks like you haven't added anything to your cart yet.</p>
                        <a href="index.php" class="btn btn-primary mt-3">Browse Restaurants</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                                <tr id="cart-row-<?php echo $id; ?>">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo $item['image'] ?: 'assets/images/placeholder-food.jpg'; ?>" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                            <span class="fw-bold"><?php echo $item['name']; ?></span>
                                        </div>
                                    </td>
                                    <td>₱<?php echo number_format($item['price'], 2); ?></td>
                                    <td style="width: 150px;">
                                        <div class="input-group input-group-sm">
                                            <button class="btn btn-outline-secondary update-qty" data-id="<?php echo $id; ?>" data-action="minus">-</button>
                                            <input type="text" class="form-control text-center bg-white qty-input" value="<?php echo $item['quantity']; ?>" readonly>
                                            <button class="btn btn-outline-secondary update-qty" data-id="<?php echo $id; ?>" data-action="plus">+</button>
                                        </div>
                                    </td>
                                    <td class="fw-bold">₱<span class="subtotal"><?php echo number_format($item['price'] * $item['quantity'], 2); ?></span></td>
                                    <td class="text-end">
                                        <button class="btn btn-link text-danger remove-item" data-id="<?php echo $id; ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="index.php" class="btn btn-outline-primary"><i class="fas fa-arrow-left me-2"></i>Continue Shopping</a>
                        <button class="btn btn-outline-danger" id="clear-cart">Clear Cart</button>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-4">Order Summary</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <span id="cart-subtotal">₱<?php echo number_format(getCartTotal(), 2); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Delivery Fee</span>
                    <span class="text-success">₱49.00</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4 fw-bold fs-5">
                    <span>Total</span>
                    <span id="cart-total" class="text-primary">₱<?php echo number_format(getCartTotal() + 49, 2); ?></span>
                </div>
                <a href="checkout.php" class="btn btn-primary w-100 py-2 fw-bold <?php echo empty($_SESSION['cart']) ? 'disabled' : ''; ?>">Proceed to Checkout</a>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.update-qty').click(function() {
        const id = $(this).data('id');
        const action = $(this).data('action');
        const input = $(this).siblings('.qty-input');
        let qty = parseInt(input.val());

        if (action === 'plus') qty++;
        else qty--;

        if (qty < 1) return;

        $.ajax({
            url: 'api/cart.php',
            method: 'POST',
            data: { action: 'update', id: id, quantity: qty },
            success: function(response) {
                location.reload();
            }
        });
    });

    $('.remove-item').click(function() {
        const id = $(this).data('id');
        if (confirm('Remove this item from cart?')) {
            $.ajax({
                url: 'api/cart.php',
                method: 'POST',
                data: { action: 'remove', id: id },
                success: function(response) {
                    location.reload();
                }
            });
        }
    });

    $('#clear-cart').click(function() {
        if (confirm('Clear your entire cart?')) {
            $.ajax({
                url: 'api/cart.php',
                method: 'POST',
                data: { action: 'clear' },
                success: function(response) {
                    location.reload();
                }
            });
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
