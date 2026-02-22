<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$restaurant = getRestaurant($pdo, $id);

if (!$restaurant) {
    redirect('index.php');
}

$menu_items = getMenuItems($pdo, $id);

include 'includes/header.php';
?>

<!-- Restaurant Header -->
<div class="restaurant-banner position-relative text-white" style="height: 300px;">
    <img src="<?php echo $restaurant['image'] ?: 'assets/images/placeholder-restaurant.jpg'; ?>" class="w-100 h-100 position-absolute" style="object-fit: cover; filter: brightness(0.6);" alt="<?php echo $restaurant['name']; ?>">
    <div class="container position-relative h-100 d-flex flex-column justify-content-end pb-5">
        <h1 class="display-4 fw-bold mb-2"><?php echo $restaurant['name']; ?></h1>
        <p class="lead mb-0"><i class="fas fa-map-marker-alt me-2"></i><?php echo $restaurant['address']; ?></p>
        <div class="mt-3">
            <span class="badge bg-warning text-dark px-3 py-2 fw-bold"><i class="fas fa-star me-1"></i> 4.5 Rating</span>
            <span class="ms-2 badge bg-light text-dark px-3 py-2 fw-bold"><i class="fas fa-clock me-1"></i> 20-30 mins</span>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="row">
        <!-- Sidebar Categories (could be added later) -->
        <div class="col-lg-8">
            <h3 class="fw-bold mb-4">Menu Items</h3>
            <?php if (empty($menu_items)): ?>
                <div class="alert alert-info">No menu items available for this restaurant yet.</div>
            <?php else: ?>
                <div class="row g-4 mb-5">
                    <?php foreach ($menu_items as $item): ?>
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm mb-3 menu-item-card">
                            <div class="row g-0">
                                <div class="col-4 col-md-3">
                                    <img src="<?php echo $item['image'] ?: 'assets/images/placeholder-food.jpg'; ?>" class="img-fluid rounded-start h-100" alt="<?php echo $item['name']; ?>" style="object-fit: cover; min-height: 120px;">
                                </div>
                                <div class="col-8 col-md-9">
                                    <div class="card-body d-flex flex-column h-100">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <h5 class="card-title fw-bold mb-1"><?php echo $item['name']; ?></h5>
                                            <span class="text-primary fw-bold">₱<?php echo number_format($item['price'], 2); ?></span>
                                        </div>
                                        <p class="card-text text-muted small flex-grow-1"><?php echo $item['description']; ?></p>
                                        <div class="text-end">
                                            <button class="btn btn-primary btn-sm px-4 add-to-cart"
                                                    data-id="<?php echo $item['id']; ?>"
                                                    data-name="<?php echo $item['name']; ?>"
                                                    data-price="<?php echo $item['price']; ?>"
                                                    data-image="<?php echo $item['image']; ?>">
                                                <i class="fas fa-plus me-1"></i> Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Cart Preview (Desktop) -->
        <div class="col-lg-4 d-none d-lg-block">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-shopping-basket me-2 text-primary"></i>Your Order</h5>
                    <div id="cart-preview-items">
                        <!-- Items will be loaded here via JS -->
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-shopping-cart fs-1 mb-3"></i>
                            <p>Your cart is empty.</p>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3 fw-bold fs-5">
                        <span>Total:</span>
                        <span id="cart-preview-total">₱0.00</span>
                    </div>
                    <a href="cart.php" class="btn btn-primary w-100 py-2 fw-bold">View Cart</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
