<?php
include_once 'db.php';

if (isset($_POST['id'])) {
    $stmt = $pdo->prepare("UPDATE artisans SET name = ?, profession = ?, phone = ?, city = ?, email = ?, description = ?, image = ? WHERE id = ?");
    $stmt->execute([
        $_POST['name'],
        $_POST['profession'],
        $_POST['phone'],
        $_POST['city'],
        $_POST['email'],
        $_POST['description'],
        $_POST['image'],
        (int)$_POST['id']
    ]);
}

header("Location: dashboard.php");
exit;
