<?php
// Core functions for BayanBites

// Start session if not started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// User Authentication
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($path) {
    header("Location: $path");
    exit;
}

// Data Sanitization
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Get all categories
function getCategories($pdo) {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get restaurants by category
function getRestaurants($pdo, $category_id = null, $search = null) {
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

    $sql .= " ORDER BY name ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get restaurant details
function getRestaurant($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM restaurants WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get menu items for a restaurant
function getMenuItems($pdo, $restaurant_id) {
    $stmt = $pdo->prepare("SELECT * FROM food_items WHERE restaurant_id = ? ORDER BY name ASC");
    $stmt->execute([$restaurant_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Cart Management
function getCartCount() {
    if (!isset($_SESSION['cart'])) return 0;
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

function getCartTotal() {
    if (!isset($_SESSION['cart'])) return 0;
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}
?>
