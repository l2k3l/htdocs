<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

include "../db.php";

$order_id = $_GET['id'];

// Fetch order info
$sql = "SELECT orders.id, users.username, orders.total, orders.created_at 
        FROM orders 
        JOIN users ON orders.user_id = users.id
        WHERE orders.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

// Fetch order items
$sql = "SELECT products.name, products.price, order_items.quantity 
        FROM order_items 
        JOIN products ON order_items.product_id = products.id
        WHERE order_items.order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
</head>
<body>
<h2>Order #<?= $order['id']; ?> Details</h2>
<p><strong>Customer:</strong> <?= $order['username']; ?></p>
<p><strong>Date:</strong> <?= $order['created_at']; ?></p>
<p><strong>Total:</strong> $<?= $order['total']; ?></p>
<hr>

<h3>Items</h3>
<table border="1" cellpadding="10">
    <tr>
        <th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th>
    </tr>
    <?php while ($item = $items->fetch_assoc()): ?>
    <tr>
        <td><?= $item['name']; ?></td>
        <td>$<?= $item['price']; ?></td>
        <td><?= $item['quantity']; ?></td>
        <td>$<?= $item['price'] * $item['quantity']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>
<hr>
<a href="admin_orders.php">⬅ Back to Orders</a>
</body>
</html>
