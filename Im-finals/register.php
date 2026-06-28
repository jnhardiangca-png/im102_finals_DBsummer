<?php
require_once __DIR__ . '/config.php';

$pageTitle = 'Register';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || $username === '' || $email === '' || $password === '' || $confirmPassword === '') {
        flash('message', 'All fields are required.');
    } elseif ($password !== $confirmPassword) {
        flash('message', 'Passwords do not match.');
    } else {
        $conn = getDbConnection();
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            flash('message', 'Username or email already exists.');
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare('INSERT INTO users (full_name, username, email, password_hash, role) VALUES (?, ?, ?, ?, "staff")');
            $insert->bind_param('ssss', $fullName, $username, $email, $passwordHash);
            $insert->execute();
            flash('message', 'Registration successful. Please login.');
            redirectTo('login.php');
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<h2>Create an Account</h2>
<form method="post" class="card">
    <label>Full Name</label>
    <input type="text" name="full_name" required>

    <label>Username</label>
    <input type="text" name="username" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Confirm Password</label>
    <input type="password" name="confirm_password" required>

    <button type="submit">Register</button>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>
