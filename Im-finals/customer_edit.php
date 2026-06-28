<?php
require_once __DIR__ . '/config.php';
requireLogin();

if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    redirectTo('customers.php');
}

$conn = getDbConnection();
$pageTitle = 'Edit Customer';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare('SELECT * FROM customers WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $customer = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    $stmt = $conn->prepare('UPDATE customers SET customer_name = ?, phone_number = ?, address = ? WHERE id = ?');
    $stmt->bind_param('sssi', $name, $phone, $address, $id);
    $stmt->execute();
    flash('message', 'Customer updated.');
    redirectTo('customers.php');
}

include __DIR__ . '/includes/header.php';
?>

<h2>Edit Customer</h2>
<div class="card">
    <form method="post">
        <input type="hidden" name="id" value="<?= (int)($customer['id'] ?? 0) ?>">
        <label>Customer Name</label>
        <input type="text" name="name" value="<?= e($customer['customer_name'] ?? '') ?>" required>
        <label>Phone Number</label>
        <input type="text" name="phone" value="<?= e($customer['phone_number'] ?? '') ?>" required>
        <label>Address</label>
        <textarea name="address"><?= e($customer['address'] ?? '') ?></textarea>
        <button type="submit">Update Customer</button>
    </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
