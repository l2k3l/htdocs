<?php
session_start();
include "db.php"; // make sure your DB connection is correct

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Add to Cart action
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
    header("Location: index.php"); // refresh page to remove GET params
    exit();
}

// Fetch products from database
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Commerce Website</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        header { background: #333; color: white; padding: 10px; }
        nav a { color: white; margin: 0 10px; text-decoration: none; }
        .product { border:1px solid #ccc; padding:10px; margin:10px; display:inline-block; width:200px; vertical-align:top; }
        .product h3 { margin: 0; }
        .product p { margin:5px 0; }
        .product a { display:inline-block; margin-top:5px; padding:5px 10px; background:#28a745; color:white; text-decoration:none; }
        .product a:hover { background:#218838; }
    </style>
</head>
<body>

<header>
    <h1>My E-Commerce Website</h1>
    <nav>
        <a href="index.php">Home</a>
        <?php if (isset($_SESSION['username'])): ?>
            <span>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
        <a href="cart.php">Cart 🛒 (<?php echo array_sum($_SESSION['cart']); ?>)</a>
    </nav>
</header>

<div class="content">
    <h2>Products</h2>
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="product">
            <h3><?= htmlspecialchars($row['name']); ?></h3>
            <p><?= htmlspecialchars($row['description']); ?></p>
            <p><strong>$<?= number_format($row['price'],2); ?></strong></p>
            <a href="index.php?action=add&id=<?= $row['id']; ?>">Add to Cart</a>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>
