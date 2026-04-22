<?php
// الاتصال بقاعدة البيانات
include_once 'db.php';

// التحقق من وجود ID
if (isset($_POST['id'])) {
    $id = (int) $_POST['id'];

    // إذا كانت خانة is_online مفعّلة، نجعلها 1، وإلا 0
    $is_online = isset($_POST['is_online']) ? 1 : 0;

    // تنفيذ التحديث
    $stmt = $pdo->prepare("UPDATE artisans SET is_online = ? WHERE id = ?");
    $stmt->execute([$is_online, $id]);
}

// الرجوع للوحة التحكم
header("Location: dashboard.php");
exit;
