<?php
session_start();
header('Content-Type: application/json');

if (!isset($_POST['item_id']) || !isset($_POST['quantity'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$itemId = $_POST['item_id'];
$newQuantity = (int)$_POST['quantity'];

if (!isset($_SESSION['cart_items']['items'][$itemId])) {
    echo json_encode(['success' => false, 'message' => 'Item not found in cart']);
    exit;
}

// Update quantity
$_SESSION['cart_items']['items'][$itemId]['qty'] = $newQuantity;

// Recalculate cart count and subtotal
$subtotal = 0;
foreach ($_SESSION['cart_items']['items'] as $item) {
    $subtotal += $item['price'] * $item['qty'];
}

echo json_encode([
    'success' => true,
    'item' => $_SESSION['cart_items']['items'][$itemId],
    'subtotal' => $subtotal
]);
?>