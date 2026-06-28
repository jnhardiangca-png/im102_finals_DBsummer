<?php
require_once __DIR__ . '/../config.php';

$message = flash('message');
$error = flash('error');
$pageTitle = $pageTitle ?? 'THUGLIFE Barbershop';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header class="topbar">
        <div>
            <h1>THUGLIFE Barbershop</h1>
            <p>Barbershop appointment and customer management system</p>
        </div>
        <nav>
            <?php if (!empty($_SESSION['user'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="products.php">Products</a>
                <a href="customers.php">Customers</a>
                <a href="sales.php">Sales</a>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <a href="users.php">Users</a>
                <?php endif; ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="index.php">Home</a>
                <a href="register.php">Register</a>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <?php if ($message): ?>
        <div class="alert success"><?= e($message) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <main>
