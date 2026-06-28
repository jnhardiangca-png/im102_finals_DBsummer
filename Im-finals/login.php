<?php
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user'])) {
    redirectTo('dashboard.php');
}

$pageTitle = 'Login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        flash('message', 'Please enter your username and password.');
    } else {
        $conn = getDbConnection();
        $stmt = $conn->prepare('SELECT id, full_name, username, password_hash, role FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'full_name' => $user['full_name'],
                'username' => $user['username'],
                'role' => $user['role']
            ];
            redirectTo('dashboard.php');
        } else {
            flash('message', 'Invalid username or password.');
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<h2>Login</h2>
<form method="post" class="card">
    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>
