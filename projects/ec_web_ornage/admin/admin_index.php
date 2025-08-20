<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
<h2>Welcome, Admin <?php echo $_SESSION['username']; ?> 👋</h2>
<a href="admin_products.php">Manage Products</a> 
<a href="admin_orders.php">View Orders</a>| 
<a href="../logout.php">Logout</a>
</body>
</html>
