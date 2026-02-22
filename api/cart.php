<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

switch ($action) {
    case 'add':
        $id = (int)$_POST['id'];
        $name = $_POST['name'];
        $price = (float)$_POST['price'];
        $image = $_POST['image'];

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = [
                'name' => $name,
                'price' => $price,
                'image' => $image,
                'quantity' => 1
            ];
        }
        echo json_encode(['status' => 'success', 'cart_count' => getCartCount()]);
        break;

    case 'remove':
        $id = (int)$_POST['id'];
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        echo json_encode(['status' => 'success', 'cart_count' => getCartCount(), 'total' => getCartTotal()]);
        break;

    case 'update':
        $id = (int)$_POST['id'];
        $quantity = (int)$_POST['quantity'];
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$id]);
        } else if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] = $quantity;
        }
        echo json_encode(['status' => 'success', 'cart_count' => getCartCount(), 'total' => getCartTotal()]);
        break;

    case 'get':
        echo json_encode([
            'items' => array_values($_SESSION['cart']),
            'total' => getCartTotal(),
            'cart_count' => getCartCount()
        ]);
        break;

    case 'clear':
        $_SESSION['cart'] = [];
        echo json_encode(['status' => 'success']);
        break;
}
?>
