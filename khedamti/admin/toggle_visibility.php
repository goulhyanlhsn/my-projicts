<?php
// الاتصال بقاعدة البيانات
include_once 'db.php';

// التحقق من وجود ID
if (isset($_POST['id'])) {
    $id = (int) $_POST['id'];

    // إذا كانت خانة is_visible مفعّلة، نجعلها 1، وإلا 0
    $is_visible = isset($_POST['is_visible']) ? 1 : 0;

    // تحضير وتنفيذ التحديث
    $stmt = $pdo->prepare("UPDATE artisans SET is_visible = ? WHERE id = ?");
    $stmt->execute([$is_visible, $id]);
}

// العودة إلى صفحة لوحة التحكم
header("Location: dashboard.php");
exit;
