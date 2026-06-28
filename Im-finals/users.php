<?php
require_once __DIR__ . '/config.php';
requireLogin();
requireAdmin();

$conn = getDbConnection();
$pageTitle = 'Users';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_user'])) {
    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = trim($_POST['role'] ?? 'staff');
    $password = trim($_POST['password'] ?? '');

    if ($fullName !== '' && $username !== '' && $email !== '') {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (full_name, username, email, password_hash, role) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssss', $fullName, $username, $email, $passwordHash, $role);
        $stmt->execute();
        flash('message', 'User added.');
        redirectTo('users.php');
    }
}

if (isset($_GET['promote'])) {
    $id = (int)$_GET['promote'];
    $stmt = $conn->prepare('UPDATE users SET role = "admin" WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash('message', 'User promoted to admin.');
    redirectTo('users.php');
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash('message', 'User deleted.');
    redirectTo('users.php');
}

$users = $conn->query('SELECT id, full_name, username, email, role FROM users ORDER BY id DESC');
include __DIR__ . '/includes/header.php';
?>

<h2>Users</h2>
<div class="card">
    <h3>Create User</h3>
    <form method="post">
        <input type="hidden" name="save_user" value="1">
        <label>Full Name</label>
        <input type="text" name="full_name" required>
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Role</label>
        <select name="role">
            <option value="staff">Staff</option>
            <option value="admin">Admin</option>
        </select>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Save User</button>
    </form>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user = $users->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$user['id'] ?></td>
                    <td><?= e($user['full_name']) ?></td>
                    <td><?= e($user['username']) ?></td>
                    <td><?= e($user['email']) ?></td>
                    <td><?= e($user['role']) ?></td>
                    <td>
                        <?php if ($user['role'] !== 'admin'): ?>
                            <a href="users.php?promote=<?= (int)$user['id'] ?>">Promote</a>
                        <?php endif; ?>
                        <a href="users.php?delete=<?= (int)$user['id'] ?>" onclick="return confirm('Delete this user?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
