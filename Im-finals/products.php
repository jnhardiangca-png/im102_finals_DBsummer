<?php
require_once __DIR__ . '/config.php';
requireLogin();

$conn = getDbConnection();
$pageTitle = 'Products';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_product'])) {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock_quantity'] ?? 0);

    if ($name !== '' && $category !== '') {
        $stmt = $conn->prepare('INSERT INTO products (product_name, category, price, stock_quantity) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssdi', $name, $category, $price, $stock);
        $stmt->execute();
        flash('message', 'Product added.');
        redirectTo('products.php');
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare('DELETE FROM products WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash('message', 'Product deleted.');
    redirectTo('products.php');
}

$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $stmt = $conn->prepare('SELECT * FROM products WHERE product_name LIKE ? OR category LIKE ? ORDER BY id DESC');
    $like = '%' . $search . '%';
    $stmt->bind_param('ss', $like, $like);
} else {
    $stmt = $conn->prepare('SELECT * FROM products ORDER BY id DESC');
}
$stmt->execute();
$products = $stmt->get_result();

include __DIR__ . '/includes/header.php';
?>

<h2>Products</h2>
<div class="card">
    <form method="get" class="inline-form">
        <input type="text" name="search" placeholder="Search product or category" value="<?= e($search) ?>">
        <button type="submit">Search</button>
    </form>
</div>

<div class="card">
    <h3>Add Product</h3>
    <form method="post">
        <input type="hidden" name="save_product" value="1">
        <label>Product Name</label>
        <input type="text" name="name" required>
        <label>Category</label>
        <input type="text" name="category" required>
        <label>Price</label>
        <input type="number" step="0.01" name="price" required>
        <label>Stock Quantity</label>
        <input type="number" name="stock_quantity" required>
        <button type="submit">Save Product</button>
    </form>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($product = $products->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$product['id'] ?></td>
                    <td><?= e($product['product_name']) ?></td>
                    <td><?= e($product['category']) ?></td>
                    <td><?= e($product['price']) ?></td>
                    <td><?= (int)$product['stock_quantity'] ?></td>
                    <td>
                        <a href="product_edit.php?id=<?= (int)$product['id'] ?>">Edit</a>
                        <a href="products.php?delete=<?= (int)$product['id'] ?>" onclick="return confirm('Delete this product?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
