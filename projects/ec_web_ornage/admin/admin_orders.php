<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

include "../db.php";

// Fetch all orders with user info
$sql = "SELECT orders.id, users.username, orders.total, orders.created_at 
        FROM orders 
        JOIN users ON orders.user_id = users.id
        ORDER BY orders.created_at DESC";
$orders = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Orders</title>
</head>
<body>
<h2>All Orders</h2>
<a href="admin_index.php">⬅ Back to Dashboard</a> | 
<a href="admin_products.php">Manage Products</a> | 
<a href="admin_orders.php">Orders</a> | 
<a href="../logout.php">Logout</a>
<hr>

<?php if ($orders->num_rows > 0): ?>
    <table border="1" cellpadding="10">
        <tr>
            <th>Order ID</th><th>Customer</th><th>Total</th><th>Date</th><th>Details</th>
        </tr>
        <?php while ($order = $orders->fetch_assoc()): ?>
        <tr>
            <td><?= $order['id']; ?></td>
            <td><?= $order['username']; ?></td>
            <td>$<?= $order['total']; ?></td>
            <td><?= $order['created_at']; ?></td>
            <td><a href="admin_order_details.php?id=<?= $order['id']; ?>">View</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p>No orders yet.</p>
<?php endif; ?>
</body>
</html>
