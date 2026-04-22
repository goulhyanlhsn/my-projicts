<?php
require 'db.php';

$username = 'admin';
$password = password_hash('123456', PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
$stmt->execute([$username, $password]);

echo "✅ تم إنشاء حساب المشرف بنجاح!";
