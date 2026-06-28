<?php
session_status() === PHP_SESSION_ACTIVE ?: session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'im102_final_db');

function getDbConnection()
{
    static $conn = null;

    if ($conn === null) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $conn->set_charset('utf8mb4');
    }

    return $conn;
}

function redirectTo($path)
{
    header('Location: ' . $path);
    exit;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function flash($key, $message = null)
{
    if ($message === null) {
        $value = $_SESSION[$key] ?? '';
        unset($_SESSION[$key]);
        return $value;
    }

    $_SESSION[$key] = $message;
}

function requireLogin()
{
    if (empty($_SESSION['user'])) {
        redirectTo('login.php');
    }
}

function requireAdmin()
{
    if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        redirectTo('dashboard.php');
    }
}
