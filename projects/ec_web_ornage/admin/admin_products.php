<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

include "../db.php";
$result = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Products Management</title>
</head>
<body>
<h2>Products List</h2>
<a href="admin_add_product.php">➕ Add New Product</a>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th><th>Name</th><th>Price</th><th>Actions</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= $row['name']; ?></td>
        <td>$<?= $row['price']; ?></td>
        <td>
            <a href="admin_edit_product.php?id=<?= $row['id']; ?>">Edit</a> | 
            <a href="admin_delete_product.php?id=<?= $row['id']; ?>">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
