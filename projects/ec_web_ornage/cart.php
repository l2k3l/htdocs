<?php
session_start();
include "db.php";

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Add to Cart action (from index.php)
if (isset($_GET['action']) && $_GET['action'] == "add" && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
    header("Location: cart.php");
    exit();
}

// Handle Remove item
if (isset($_GET['action']) && $_GET['action'] == "remove" && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

// Handle Update quantities
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $id => $qty) {
        $id = intval($id);
        $qty = intval($qty);
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
    header("Location: cart.php");
    exit();
}

// Fetch product details for cart items
$cart_items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = implode(",", array_keys($_SESSION['cart']));
    $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    while ($row = $result->fetch_assoc()) {
        $row['quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['quantity'] * $row['price'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
</head>
<body>
<h2>Your Cart</h2>
<a href="index.php">⬅ Back to Shop</a> | 
<a href="checkout.php">Checkout</a>
<hr>

<?php if (empty($cart_items)): ?>
    <p>Your cart is empty.</p>
<?php else: ?>
    <form method="post" action="cart.php">
        <table border="1" cellpadding="10">
            <tr>
                <th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th>
            </tr>
            <?php foreach($cart_items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']); ?></td>
                <td>$<?= number_format($item['price'],2); ?></td>
                <td>
                    <input type="number" name="quantity[<?= $item['id']; ?>]" value="<?= $item['quantity']; ?>" min="0">
                </td>
                <td>$<?= number_format($item['subtotal'],2); ?></td>
                <td><a href="cart.php?action=remove&id=<?= $item['id']; ?>">Remove</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <br>
        <input type="submit" name="update_cart" value="Update Cart">
    </form>
    <h3>Total: $<?= number_format($total,2); ?></h3>
<?php endif; ?>
</body>
</html>
