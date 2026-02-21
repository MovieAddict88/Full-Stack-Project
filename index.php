<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
include 'includes/header.php';

$category_id = isset($_GET['category']) ? $_GET['category'] : null;
$search = isset($_GET['search']) ? $_GET['search'] : null;

$categories = get_categories($pdo);
$restaurants = get_restaurants($pdo, $category_id, $search);
?>

<div class="hero-section text-center py-5 bg-danger text-white mb-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Filipino Flavors, Fast</h1>
        <p class="lead">Order from the best local restaurants in your area.</p>
        <div class="row justify-content-center mt-4">
            <div class="col-md-6">
                <form action="index.php" method="GET" class="input-group mb-3">
                    <input type="text" name="search" class="form-control form-control-lg" placeholder="Search food or restaurants..." value="<?php echo htmlspecialchars($search); ?>">
                    <button class="btn btn-dark btn-lg" type="submit">Search</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Categories -->
    <section class="mb-5">
        <h3 class="mb-4 fw-bold">Categories</h3>
        <div class="row g-3">
            <div class="col-6 col-md-2">
                <a href="index.php" class="text-decoration-none">
                    <div class="card h-100 border-0 shadow-sm text-center py-3 <?php echo !$category_id ? 'bg-danger text-white' : ''; ?>">
                        <div class="card-body">
                            <i class="fas fa-th-large mb-2 fs-3"></i>
                            <div class="small fw-bold">All</div>
                        </div>
                    </div>
                </a>
            </div>
            <?php foreach ($categories as $cat): ?>
                <div class="col-6 col-md-2">
                    <a href="index.php?category=<?php echo $cat['id']; ?>" class="text-decoration-none">
                        <div class="card h-100 border-0 shadow-sm text-center py-3 <?php echo $category_id == $cat['id'] ? 'bg-danger text-white' : ''; ?>">
                            <div class="card-body">
                                <img src="<?php echo htmlspecialchars($cat['image'], ENT_QUOTES, "UTF-8"); ?>" class="rounded-circle mb-2" width="40" height="40" style="object-fit: cover;">
                                <div class="small fw-bold text-dark <?php echo $category_id == $cat['id'] ? 'text-white' : ''; ?>"><?php echo htmlspecialchars($cat['name']); ?></div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Restaurants -->
    <section>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">
                <?php
                if ($search) echo "Search results for '$search'";
                elseif ($category_id) {
                    $cat_name = '';
                    foreach ($categories as $cat) if ($cat['id'] == $category_id) $cat_name = $cat['name'];
                    echo "$cat_name Restaurants";
                }
                else echo "Featured Restaurants";
                ?>
            </h3>
        </div>

        <?php if (empty($restaurants)): ?>
            <div class="alert alert-info">No restaurants found. Try searching for something else!</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($restaurants as $res): ?>
                    <div class="col-md-4">
                        <a href="restaurant.php?id=<?php echo $res['id']; ?>" class="text-decoration-none text-dark">
                            <div class="card h-100 border-0 shadow-sm overflow-hidden restaurant-card">
                                <img src="<?php echo htmlspecialchars($res['image'], ENT_QUOTES, "UTF-8"); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($res['name']); ?>" style="height: 200px; object-fit: cover;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h5 class="card-title fw-bold mb-0"><?php echo htmlspecialchars($res['name']); ?></h5>
                                        <span class="badge bg-warning text-dark"><i class="fas fa-star"></i> <?php echo $res['rating']; ?></span>
                                    </div>
                                    <p class="card-text text-muted small mb-3"><?php echo htmlspecialchars($res['description']); ?></p>
                                    <div class="d-flex justify-content-between text-muted small">
                                        <span><i class="far fa-clock me-1"></i> <?php echo $res['delivery_time']; ?></span>
                                        <span><i class="fas fa-motorcycle me-1"></i> ₱<?php echo number_format($res['delivery_fee'], 2); ?></span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
