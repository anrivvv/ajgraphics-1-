<?php
session_start();
if ($_SESSION['username'] !== 'admin') {
    header('Location: home.php');
    exit;
}

include_once "db.inc.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? null;
    $status = $_POST['status'] ?? null;

    $valid_statuses = ['pending', 'shipped', 'completed', 'cancelled'];

    if (!$order_id || !in_array($status, $valid_statuses)) {
        $_SESSION['error'] = "Invalid order ID or status.";
        header('Location: manage_orders.php');
        exit;
    }

    try {
        $sql = "UPDATE orders SET status = :status WHERE id = :order_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':status' => $status, ':order_id' => $order_id]);

        $_SESSION['success'] = "Order status updated successfully.";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Failed to update order status: " . $e->getMessage();
    }
} else {
    $_SESSION['error'] = "Invalid request method.";
}

header('Location: manage_orders.php');
exit;
?>
