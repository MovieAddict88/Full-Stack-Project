<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM restaurants WHERE id = ?");
$stmt->execute([$id]);
$restaurant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$restaurant) {
    redirect('index.php');
}

if (isset($_POST['add_to_cart'])) {
    $item_id = (int)$_POST['item_id'];
    add_to_cart($item_id, 1);
    $success_msg = "Item added to cart!";
}

$menu_items = get_menu_items($pdo, $id);

include 'includes/header.php';
?>

<div class="restaurant-banner position-relative text-white" style="height: 300px;">
    <img src="<?php echo htmlspecialchars($restaurant['image'], ENT_QUOTES, "UTF-8"); ?>" class="w-100 h-100" style="object-fit: cover; filter: brightness(0.6);">
    <div class="position-absolute bottom-0 start-0 p-5">
        <div class="container">
            <h1 class="display-4 fw-bold"><?php echo htmlspecialchars($restaurant['name']); ?></h1>
            <p class="lead mb-2"><?php echo htmlspecialchars($restaurant['description']); ?></p>
            <div class="d-flex align-items-center">
                <span class="me-3"><i class="fas fa-star text-warning"></i> <?php echo $restaurant['rating']; ?></span>
                <span class="me-3"><i class="far fa-clock"></i> <?php echo $restaurant['delivery_time']; ?></span>
                <span><i class="fas fa-motorcycle"></i> ₱<?php echo number_format($restaurant['delivery_fee'], 2); ?> Delivery</span>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <?php if (isset($success_msg)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $success_msg; ?>
            <a href="cart.php" class="alert-link ms-2">View Cart</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8">
            <h3 class="fw-bold mb-4">Menu</h3>
            <div class="row g-4">
                <?php if (empty($menu_items)): ?>
                    <div class="col-12">
                        <div class="alert alert-info">No menu items available for this restaurant yet.</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($menu_items as $item): ?>
                        <div class="col-12 col-md-6">
                            <div class="card h-100 border-0 shadow-sm overflow-hidden d-flex flex-row">
                                <img src="<?php echo htmlspecialchars($item['image'], ENT_QUOTES, "UTF-8"); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 120px; height: 120px; object-fit: cover;">
                                <div class="card-body p-3 d-flex flex-column justify-content-between">
                                    <div>
                                        <h5 class="card-title fw-bold mb-1 fs-6"><?php echo htmlspecialchars($item['name']); ?></h5>
                                        <p class="card-text text-muted small mb-2"><?php echo htmlspecialchars($item['description']); ?></p>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-danger">₱<?php echo number_format($item['price'], 2); ?></span>
                                        <form method="POST">
                                            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" name="add_to_cart" class="btn btn-sm btn-outline-danger rounded-circle">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">Your Cart</h5>
                    <?php
                    $cart = get_cart();
                    if (empty($cart)):
                    ?>
                        <p class="text-muted text-center">Your cart is empty</p>
                    <?php else: ?>
                        <div class="cart-summary mb-3">
                            <?php
                            $total = 0;
                            foreach ($cart as $item_id => $qty):
                                $item = get_menu_item($pdo, $item_id);
                                if ($item):
                                    $subtotal = $item['price'] * $qty;
                                    $total += $subtotal;
                            ?>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="small"><?php echo $qty; ?>x <?php echo htmlspecialchars($item['name']); ?></span>
                                    <span class="small">₱<?php echo number_format($subtotal, 2); ?></span>
                                </div>
                            <?php
                                endif;
                            endforeach;
                            ?>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total</span>
                                <span>₱<?php echo number_format($total, 2); ?></span>
                            </div>
                        </div>
                        <a href="cart.php" class="btn btn-danger w-100">Checkout</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
