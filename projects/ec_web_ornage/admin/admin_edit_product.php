<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
include "../db.php";

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $desc  = $_POST['description'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    $sql = "UPDATE products SET name=?, description=?, price=?, image=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdsi", $name, $desc, $price, $image, $id);

    if ($stmt->execute()) {
        header("Location: admin_products.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Product</title></head>
<body>
<h2>Edit Product</h2>
<form method="POST">
    <input type="text" name="name" value="<?= $product['name']; ?>" required><br>
    <textarea name="description"><?= $product['description']; ?></textarea><br>
    <input type="number" step="0.01" name="price" value="<?= $product['price']; ?>" required><br>
    <input type="text" name="image" value="<?= $product['image']; ?>" required><br>
    <button type="submit">Update</button>
</form>
</body>
</html>
