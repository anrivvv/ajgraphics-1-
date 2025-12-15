<?php
session_start();
header('Content-Type: application/json');

// Check if request is valid
if (!isset($_POST['item_id']) || !is_numeric($_POST['item_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

// Initialize cart if not exists
if (!isset($_SESSION['cart_items']) || !isset($_SESSION['cart_items']['items'])) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    exit;
}

$itemId = (int)$_POST['item_id'];

// Check if item exists in cart
if (!isset($_SESSION['cart_items']['items'][$itemId])) {
    echo json_encode(['success' => false, 'message' => 'Item not found in cart']);
    exit;
}

// Remove the item
unset($_SESSION['cart_items']['items'][$itemId]);

// Update cart count
$_SESSION['cart_items']['count'] = count($_SESSION['cart_items']['items']);

// Calculate new subtotal
$subtotal = 0;
foreach ($_SESSION['cart_items']['items'] as $item) {
    if (isset($item['price']) && isset($item['qty'])) {
        $subtotal += $item['price'] * $item['qty'];
    }
}

// Return success response
echo json_encode([
    'success' => true,
    'cart_count' => $_SESSION['cart_items']['count'],
    'subtotal' => $subtotal
]);
exit;
?>