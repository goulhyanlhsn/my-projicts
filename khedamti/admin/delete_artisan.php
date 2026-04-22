<?php
include_once 'db.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // حذف الحرفي من القاعدة
    $stmt = $pdo->prepare("DELETE FROM artisans WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: dashboard.php");
exit;
