<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!is_logged_in() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../index.php');
}

$user_id = $_SESSION['user_id'];
$address = trim($_POST['address']);
$payment_method = $_POST['payment_method'];
$cart = get_cart();

if (empty($cart) || empty($address)) {
    redirect('../cart.php');
}

try {
    $pdo->beginTransaction();

    // Calculate total
    $total = 0;
    $delivery_fee = 0;
    $items_to_save = [];

    foreach ($cart as $item_id => $qty) {
        $item = get_menu_item($pdo, $item_id);
        if ($item) {
            $subtotal = $item['price'] * $qty;
            $total += $subtotal;
            if ($delivery_fee == 0) $delivery_fee = $item['delivery_fee'];
            $items_to_save[] = [
                'id' => $item_id,
                'qty' => $qty,
                'price' => $item['price']
            ];
        }
    }

    $grand_total = $total + $delivery_fee;

    // Insert order
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, address, payment_method, status) VALUES (?, ?, ?, ?, 'Pending')");
    $stmt->execute([$user_id, $grand_total, $address, $payment_method]);
    $order_id = $pdo->lastInsertId();

    // Insert order items
    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($items_to_save as $item) {
        $stmt->execute([$order_id, $item['id'], $item['qty'], $item['price']]);
    }

    $pdo->commit();
    clear_cart();

    redirect('../orders.php?success=1');

} catch (Exception $e) {
    $pdo->rollBack();
    die("Error placing order: " . $e->getMessage());
}
?>
