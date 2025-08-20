<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (empty($_SESSION['cart'])) {
    echo "Your cart is empty. <a href='index.php'>Shop now</a>";
    exit();
}

$user_id = $_SESSION['user_id'];
$total = 0;

// Get product details
$ids = implode(",", array_keys($_SESSION['cart']));
$result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");

while ($row = $result->fetch_assoc()) {
    $total += $row['price'] * $_SESSION['cart'][$row['id']];
}

// Insert order
$sql = "INSERT INTO orders (user_id, total) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("id", $user_id, $total);
$stmt->execute();
$order_id = $stmt->insert_id;

// Insert order items
foreach ($_SESSION['cart'] as $id => $qty) {
    $sql = "INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $order_id, $id, $qty);
    $stmt->execute();
}

// Clear cart
$_SESSION['cart'] = [];

echo "<h2>✅ Order placed successfully!</h2>";
echo "<a href='index.php'>Continue Shopping</a>";
?>
