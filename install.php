<?php
session_start();

if (isset($_POST['install'])) {
    $host = $_POST['host'];
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    $dbname = $_POST['dbname'];

    try {
        $pdo = new PDO("mysql:host=$host", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Create database if not exists
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$dbname` "); // Some hosts might not allow this, but let's try.

        // Actually, on many shared hosts like InfinityFree, the DB is already created.
        // So we just try to use it.
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Run schema
        $sql = file_get_contents('database.sql');
        $pdo->exec($sql);

        // Seed initial data
        // 1. Categories
        $pdo->exec("INSERT IGNORE INTO categories (id, name, image) VALUES
            (1, 'Filipino', 'https://images.unsplash.com/photo-1523905330026-6a7bd9efda21?auto=format&fit=crop&w=300&q=80'),
            (2, 'Fast Food', 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=300&q=80'),
            (3, 'Desserts', 'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=300&q=80'),
            (4, 'Beverages', 'https://images.unsplash.com/photo-1544145945-f904253d0c7e?auto=format&fit=crop&w=300&q=80'),
            (5, 'Street Food', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=300&q=80')");

        // 2. Restaurants
        $pdo->exec("INSERT IGNORE INTO restaurants (id, name, description, image, rating, delivery_time, delivery_fee, category_id) VALUES
            (1, 'Lola Maria\'s Kitchen', 'Authentic Filipino home-cooked meals.', 'https://images.unsplash.com/photo-1523905330026-6a7bd9efda21?auto=format&fit=crop&w=800&q=80', 4.8, '25-35 min', 49.00, 1),
            (2, 'Bayan Burger', 'Juicy local burgers and fries.', 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=800&q=80', 4.5, '15-25 min', 29.00, 2),
            (3, 'Sweet Surprises', 'The best cakes and pastries in town.', 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=800&q=80', 4.7, '30-40 min', 59.00, 3)");

        // 3. Menu Items
        $pdo->exec("INSERT IGNORE INTO menu_items (restaurant_id, name, description, price, image) VALUES
            (1, 'Adobo Overload', 'Chicken and pork adobo with egg.', 185.00, 'https://images.unsplash.com/photo-1523905330026-6a7bd9efda21?auto=format&fit=crop&w=400&q=80'),
            (1, 'Sinigang na Baboy', 'Sour soup with pork and vegetables.', 220.00, 'https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=400&q=80'),
            (2, 'Classic Pinoy Burger', 'Quarter pounder with local sauce.', 120.00, 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=400&q=80'),
            (2, 'Cheesy Fries', 'Crispy fries with overflowing cheese.', 75.00, 'https://images.unsplash.com/photo-1518013046770-41848696667d?auto=format&fit=crop&w=400&q=80'),
            (3, 'Ube Halaya Cake', 'Signature purple yam cake.', 450.00, 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=400&q=80')");

        // Create admin account (default: admin / admin123)
        $hashed_pass = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("INSERT IGNORE INTO users (username, password, email, role) VALUES
            ('admin', '$hashed_pass', 'admin@bayanbites.com', 'admin')");

        // Write config.php
        $config_content = "<?php
define('DB_HOST', '$host');
define('DB_USER', '$user');
define('DB_PASS', '$pass');
define('DB_NAME', '$dbname');

try {
    \$pdo = new PDO(\"mysql:host=\" . DB_HOST . \";dbname=\" . DB_NAME, DB_USER, DB_PASS);
    \$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException \$e) {
    die(\"Connection failed: \" . \$e->getMessage());
}
?>";
        file_put_contents('includes/config.php', $config_content);

        $success = "Installation successful! <a href='index.php'>Go to Home</a> or <a href='login.php'>Login</a>. Default admin: admin / admin123";

    } catch (PDOException $e) {
        $error = "Connection failed: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install - Bayan Bites</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .install-container { max-width: 500px; margin: 100px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .btn-primary { background-color: #ff4757; border-color: #ff4757; }
        .btn-primary:hover { background-color: #e84118; border-color: #e84118; }
    </style>
</head>
<body>
    <div class="container">
        <div class="install-container">
            <h2 class="text-center mb-4">Bayan Bites Installation</h2>

            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php elseif (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Database Host</label>
                    <input type="text" name="host" class="form-control" value="localhost" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Database User</label>
                    <input type="text" name="user" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Database Password</label>
                    <input type="password" name="pass" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Database Name</label>
                    <input type="text" name="dbname" class="form-control" required>
                </div>
                <button type="submit" name="install" class="btn btn-primary w-100">Install Now</button>
            </form>
        </div>
    </div>
</body>
</html>
