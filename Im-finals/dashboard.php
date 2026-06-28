<?php
require_once __DIR__ . '/config.php';
requireLogin();

$pageTitle = 'Dashboard';
include __DIR__ . '/includes/header.php';

$conn = getDbConnection();
$totalProducts = $conn->query('SELECT COUNT(*) AS total FROM products')->fetch_assoc()['total'];
$lowStock = $conn->query('SELECT COUNT(*) AS total FROM products WHERE stock_quantity < 10')->fetch_assoc()['total'];
$totalCustomers = $conn->query('SELECT COUNT(*) AS total FROM customers')->fetch_assoc()['total'];
$totalSales = $conn->query('SELECT COUNT(*) AS total FROM sales')->fetch_assoc()['total'];
?>

<div class="hero">
    <h2>Welcome, <?= e($_SESSION['user']['full_name']) ?>!</h2>
    <p>Use this system to manage appointments, customers, and barbershop services for THUGLIFE Barbershop efficiently.</p>
</div>

<div class="grid">
    <div class="stat-box">
        <h3>Total Products</h3>
        <p><?= (int)$totalProducts ?></p>
    </div>
    <div class="stat-box">
        <h3>Low Stock Items</h3>
        <p><?= (int)$lowStock ?></p>
    </div>
    <div class="stat-box">
        <h3>Customers</h3>
        <p><?= (int)$totalCustomers ?></p>
    </div>
    <div class="stat-box">
        <h3>Sales Records</h3>
        <p><?= (int)$totalSales ?></p>
    </div>
</div>

<div class="card">
    <h3>Quick Actions</h3>
    <a class="button" href="products.php">Manage Products</a>
    <a class="button secondary" href="customers.php">Manage Customers</a>
    <a class="button" href="sales.php">View Sales</a>
    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
        <a class="button secondary" href="users.php">Manage Users</a>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
