<?php
require_once __DIR__ . '/config.php';
requireLogin();

$conn = getDbConnection();
$pageTitle = 'Edit Product';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock_quantity'] ?? 0);

    $stmt = $conn->prepare('UPDATE products SET product_name = ?, category = ?, price = ?, stock_quantity = ? WHERE id = ?');
    $stmt->bind_param('ssdii', $name, $category, $price, $stock, $id);
    $stmt->execute();
    flash('message', 'Product updated.');
    redirectTo('products.php');
}

include __DIR__ . '/includes/header.php';
?>

<h2>Edit Product</h2>
<div class="card">
    <form method="post">
        <input type="hidden" name="id" value="<?= (int)($product['id'] ?? 0) ?>">
        <label>Product Name</label>
        <input type="text" name="name" value="<?= e($product['product_name'] ?? '') ?>" required>
        <label>Category</label>
        <input type="text" name="category" value="<?= e($product['category'] ?? '') ?>" required>
        <label>Price</label>
        <input type="number" step="0.01" name="price" value="<?= e($product['price'] ?? 0) ?>" required>
        <label>Stock Quantity</label>
        <input type="number" name="stock_quantity" value="<?= e($product['stock_quantity'] ?? 0) ?>" required>
        <button type="submit">Update Product</button>
    </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
