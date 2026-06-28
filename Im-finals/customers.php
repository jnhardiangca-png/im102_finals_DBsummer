<?php
require_once __DIR__ . '/config.php';
requireLogin();

$isAdmin = !empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
$conn = getDbConnection();
$pageTitle = 'Customers';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_customer'])) {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name !== '' && $phone !== '') {
        $stmt = $conn->prepare('INSERT INTO customers (customer_name, phone_number, address) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $name, $phone, $address);
        $stmt->execute();
        flash('message', 'Customer added.');
        redirectTo('customers.php');
    }
}

if (isset($_GET['delete'])) {
    if (!$isAdmin) {
        flash('message', 'Only admin can delete customers.');
        redirectTo('customers.php');
    }

    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare('DELETE FROM customers WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash('message', 'Customer deleted.');
    redirectTo('customers.php');
}

$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $stmt = $conn->prepare('SELECT * FROM customers WHERE customer_name LIKE ? OR phone_number LIKE ? ORDER BY id DESC');
    $like = '%' . $search . '%';
    $stmt->bind_param('ss', $like, $like);
} else {
    $stmt = $conn->prepare('SELECT * FROM customers ORDER BY id DESC');
}
$stmt->execute();
$customers = $stmt->get_result();

include __DIR__ . '/includes/header.php';
?>

<h2>Customers</h2>
<div class="card">
    <form method="get">
        <input type="text" name="search" placeholder="Search customer or phone" value="<?= e($search) ?>">
        <button type="submit">Search</button>
    </form>
</div>

<div class="card">
    <h3>Add Customer</h3>
    <form method="post">
        <input type="hidden" name="save_customer" value="1">
        <label>Customer Name</label>
        <input type="text" name="name" required>
        <label>Phone Number</label>
        <input type="text" name="phone" required>
        <label>Address</label>
        <textarea name="address"></textarea>
        <button type="submit">Save Customer</button>
    </form>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($customer = $customers->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$customer['id'] ?></td>
                    <td><?= e($customer['customer_name']) ?></td>
                    <td><?= e($customer['phone_number']) ?></td>
                    <td><?= e($customer['address']) ?></td>
                    <td>
                        <?php if ($isAdmin): ?>
                            <a href="customer_edit.php?id=<?= (int)$customer['id'] ?>">Edit</a>
                            <a href="customers.php?delete=<?= (int)$customer['id'] ?>" onclick="return confirm('Delete this customer?')">Delete</a>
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
