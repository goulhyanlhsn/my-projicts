<?php
$host = "localhost";
$dbname = "users_db";
$username = "root";
$password = "";

// الاتصال بقاعدة البيانات
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "فشل الاتصال بقاعدة البيانات: " . $e->getMessage();
}
?>
