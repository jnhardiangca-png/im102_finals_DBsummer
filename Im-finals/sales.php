<?php
require_once __DIR__ . '/config.php';
requireLogin();

$isAdmin = !empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
$conn = getDbConnection();
$pageTitle = 'Sales';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_sale'])) {
    $customerId = (int)($_POST['customer_id'] ?? 0);
    $productId = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);
    $saleDate = trim($_POST['sale_date'] ?? date('Y-m-d'));

    $product = $conn->query('SELECT price, stock_quantity FROM products WHERE id=' . $productId)->fetch_assoc();
    if ($product && $quantity > 0 && $product['stock_quantity'] >= $quantity) {
        $totalAmount = $product['price'] * $quantity;
        $stmt = $conn->prepare('INSERT INTO sales (customer_id, product_id, quantity, total_amount, sale_date) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('iiids', $customerId, $productId, $quantity, $totalAmount, $saleDate);
        $stmt->execute();

        $update = $conn->prepare('UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?');
        $update->bind_param('ii', $quantity, $productId);
        $update->execute();

        flash('message', 'Sale recorded.');
        redirectTo('sales.php');
    } else {
        flash('message', 'Invalid sale data or insufficient stock.');
    }
}

if (isset($_GET['delete'])) {
    if (!$isAdmin) {
        flash('message', 'Only admin can delete sales records.');
        redirectTo('sales.php');
    }

    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare('DELETE FROM sales WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash('message', 'Sale deleted.');
    redirectTo('sales.php');
}

$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $stmt = $conn->prepare('SELECT s.*, c.customer_name, p.product_name FROM sales s JOIN customers c ON c.id = s.customer_id JOIN products p ON p.id = s.product_id WHERE c.customer_name LIKE ? OR p.product_name LIKE ? ORDER BY s.id DESC');
    $like = '%' . $search . '%';
    $stmt->bind_param('ss', $like, $like);
} else {
    $stmt = $conn->prepare('SELECT s.*, c.customer_name, p.product_name FROM sales s JOIN customers c ON c.id = s.customer_id JOIN products p ON p.id = s.product_id ORDER BY s.id DESC');
}
$stmt->execute();
$sales = $stmt->get_result();

$customers = $conn->query('SELECT id, customer_name FROM customers ORDER BY customer_name');
$products = $conn->query('SELECT id, product_name, price, stock_quantity FROM products ORDER BY product_name');

include __DIR__ . '/includes/header.php';
?>

<h2>Sales</h2>
<div class="card">
    <form method="get">
        <input type="text" name="search" placeholder="Search customer or product" value="<?= e($search) ?>">
        <button type="submit">Search</button>
    </form>
</div>

<div class="card">
    <h3>Record a Sale</h3>
    <form method="post">
        <input type="hidden" name="save_sale" value="1">
        <label>Customer</label>
        <select name="customer_id">
            <?php while ($customer = $customers->fetch_assoc()): ?>
                <option value="<?= (int)$customer['id'] ?>"><?= e($customer['customer_name']) ?></option>
            <?php endwhile; ?>
        </select>
        <label>Product</label>
        <select name="product_id">
            <?php while ($product = $products->fetch_assoc()): ?>
                <option value="<?= (int)$product['id'] ?>"><?= e($product['product_name']) ?> (Stock: <?= (int)$product['stock_quantity'] ?>)</option>
            <?php endwhile; ?>
        </select>
        <label>Quantity</label>
        <input type="number" name="quantity" required>
        <label>Sale Date</label>
        <input type="date" name="sale_date" value="<?= date('Y-m-d') ?>">
        <button type="submit">Save Sale</button>
    </form>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($sale = $sales->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$sale['id'] ?></td>
                    <td><?= e($sale['customer_name']) ?></td>
                    <td><?= e($sale['product_name']) ?></td>
                    <td><?= (int)$sale['quantity'] ?></td>
                    <td><?= e($sale['total_amount']) ?></td>
                    <td><?= e($sale['sale_date']) ?></td>
                    <td>
                        <?php if ($isAdmin): ?>
                            <a href="sales.php?delete=<?= (int)$sale['id'] ?>" onclick="return confirm('Delete this sale?')">Delete</a>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
