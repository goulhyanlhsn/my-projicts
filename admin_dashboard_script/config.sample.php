<?php
// ====== CONFIGURATION ======
// 1. Rename this file to config.php after editing.
// 2. Fill in your database credentials.
// ===========================

$db_host = 'localhost';
$db_name = 'admin_dashboard';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('⚠️ Database connection failed: ' . $e->getMessage());
}

session_start();
?>
