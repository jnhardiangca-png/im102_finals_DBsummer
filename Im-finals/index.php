<?php
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user'])) {
    redirectTo('dashboard.php');
}

$pageTitle = 'THUGLIFE Barbershop';
include __DIR__ . '/includes/header.php';
?>

<div class="hero">
    <h1>Welcome to THUGLIFE Barbershop</h1>
    <p>Manage appointments, customers, and barbershop services in one simple dashboard.</p>
    <div class="actions">
        <a class="button" href="register.php">Register</a>
        <a class="button secondary" href="login.php">Login</a>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
