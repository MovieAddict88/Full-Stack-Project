<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : null;
$categories = getCategories($pdo);
$restaurants = getRestaurants($pdo, $category_id, $search);

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section bg-primary text-white py-5 mb-5">
    <div class="container text-center py-4">
        <h1 class="display-4 fw-bold mb-3">Delicious Filipino Food Delivered To You</h1>
        <p class="lead mb-4">Discover the best local restaurants and enjoy your favorite meals at home.</p>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form action="index.php" method="GET" class="input-group input-group-lg shadow">
                    <input type="text" name="search" class="form-control border-0" placeholder="Search for food or restaurants..." value="<?php echo $search; ?>">
                    <button class="btn btn-warning fw-bold px-4" type="submit">Search</button>
                </form>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <!-- Categories -->
    <div class="mb-5">
        <h3 class="fw-bold mb-4">Explore Categories</h3>
        <div class="row g-3">
            <div class="col-6 col-md-3 col-lg-2">
                <a href="index.php" class="text-decoration-none">
                    <div class="card h-100 text-center border-0 shadow-sm category-card <?php echo !$category_id ? 'bg-warning' : ''; ?>">
                        <div class="card-body py-3">
                            <i class="fas fa-th fs-2 mb-2 <?php echo !$category_id ? 'text-white' : 'text-primary'; ?>"></i>
                            <h6 class="mb-0 <?php echo !$category_id ? 'text-white fw-bold' : 'text-dark'; ?>">All</h6>
                        </div>
                    </div>
                </a>
            </div>
            <?php foreach ($categories as $category): ?>
            <div class="col-6 col-md-3 col-lg-2">
                <a href="index.php?category=<?php echo $category['id']; ?>" class="text-decoration-none">
                    <div class="card h-100 text-center border-0 shadow-sm category-card <?php echo $category_id == $category['id'] ? 'bg-warning' : ''; ?>">
                        <div class="card-body py-3">
                            <?php if ($category['image']): ?>
                                <img src="<?php echo $category['image']; ?>" alt="<?php echo $category['name']; ?>" class="mb-2 rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                            <?php else: ?>
                                <i class="fas fa-utensils fs-2 mb-2 <?php echo $category_id == $category['id'] ? 'text-white' : 'text-primary'; ?>"></i>
                            <?php endif; ?>
                            <h6 class="mb-0 <?php echo $category_id == $category['id'] ? 'text-white fw-bold' : 'text-dark'; ?>"><?php echo $category['name']; ?></h6>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Restaurants -->
    <div class="mb-5">
        <h3 class="fw-bold mb-4">
            <?php
            if ($search) {
                echo "Search results for \"" . $search . "\"";
            } elseif ($category_id) {
                $selected_cat = array_filter($categories, fn($c) => $c['id'] == $category_id);
                $selected_cat = reset($selected_cat);
                echo $selected_cat['name'] . " Restaurants";
            } else {
                echo "Featured Restaurants";
            }
            ?>
        </h3>
        <?php if (empty($restaurants)): ?>
            <div class="alert alert-info py-4 text-center">
                <i class="fas fa-info-circle fs-3 mb-3 d-block"></i>
                <h5>No restaurants found in this category.</h5>
                <a href="index.php" class="btn btn-primary mt-2">View All Restaurants</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($restaurants as $restaurant): ?>
                <div class="col-md-6 col-lg-4">
                    <a href="restaurant.php?id=<?php echo $restaurant['id']; ?>" class="text-decoration-none">
                        <div class="card h-100 border-0 shadow-sm restaurant-card">
                            <img src="<?php echo $restaurant['image'] ?: 'assets/images/placeholder-restaurant.jpg'; ?>" class="card-img-top" alt="<?php echo $restaurant['name']; ?>" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-dark mb-1"><?php echo $restaurant['name']; ?></h5>
                                <p class="card-text text-muted small mb-2"><?php echo $restaurant['description']; ?></p>
                                <div class="d-flex align-items-center text-warning mb-2">
                                    <i class="fas fa-star me-1"></i>
                                    <span class="text-dark fw-bold me-2">4.5</span>
                                    <span class="text-muted small">(100+ reviews)</span>
                                </div>
                                <div class="d-flex align-items-center text-muted small">
                                    <i class="fas fa-map-marker-alt me-1 text-danger"></i>
                                    <?php echo $restaurant['address']; ?>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
