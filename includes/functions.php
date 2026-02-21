<?php
// Session management
function init_session() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
}

// Authentication
function is_logged_in() {
    init_session();
    return isset($_SESSION['user_id']);
}

function is_admin() {
    init_session();
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

// Cart operations
function get_cart() {
    init_session();
    return isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
}

function add_to_cart($product_id, $quantity = 1) {
    init_session();
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

function update_cart($product_id, $quantity) {
    init_session();
    if ($quantity <= 0) {
        unset($_SESSION['cart'][$product_id]);
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

function clear_cart() {
    init_session();
    unset($_SESSION['cart']);
}

function get_cart_count() {
    $cart = get_cart();
    $count = 0;
    foreach ($cart as $qty) {
        $count += $qty;
    }
    return $count;
}

// Data helpers
function get_categories($pdo) {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_restaurants($pdo, $category_id = null, $search = null) {
    $sql = "SELECT * FROM restaurants WHERE 1=1";
    $params = [];

    if ($category_id) {
        $sql .= " AND category_id = ?";
        $params[] = $category_id;
    }

    if ($search) {
        $sql .= " AND (name LIKE ? OR description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_menu_items($pdo, $restaurant_id) {
    $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE restaurant_id = ?");
    $stmt->execute([$restaurant_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_menu_item($pdo, $id) {
    $stmt = $pdo->prepare("SELECT m.*, r.delivery_fee FROM menu_items m JOIN restaurants r ON m.restaurant_id = r.id WHERE m.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
