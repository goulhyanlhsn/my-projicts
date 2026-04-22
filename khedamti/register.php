<?php
// عرض الأخطاء أثناء التطوير
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'db.php';

// تحميل الصورة
$imagePath = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    $imageName = time() . '_' . $_FILES['image']['name'];
    $destination = 'uploads/' . $imageName;

    // تأكد أن مجلد uploads موجود
    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    move_uploaded_file($_FILES['image']['tmp_name'], $destination);
    $imagePath = $destination;
}

// قراءة is_online و rating
$is_online = isset($_POST['is_online']) ? 1 : 0;
$rating = isset($_POST['rating']) ? max(0, min(5, (int)$_POST['rating'])) : 0;

// التقاط القيم من الفورم بأمان
$name = $_POST['name'] ?? null;
$profession = $_POST['profession'] ?? null;
$phone = $_POST['phone'] ?? null;
$email = $_POST['email'] ?? null;
$city = $_POST['city'] ?? null;
$description = $_POST['description'] ?? null;

// ✅ إذا كانت الحرفة "أخرى" استبدلها بالقيمة الجديدة
if ($profession === 'other' && isset($_POST['other_profession'])) {
    $profession = $_POST['other_profession'];
}

// التحقق أن القيم الأساسية ليست فارغة
if ($name && $profession && $phone && $email && $city) {
    $sql = "INSERT INTO artisans (name, profession, phone, email, city, image, description, is_online, rating) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $name,
        $profession,
        $phone,
        $email,
        $city,
        $imagePath,
        $description,
        $is_online,
        $rating
    ]);

    // ✅ توجيه إلى صفحة النجاح
    header("Location: success.html");
    exit;
} else {
    // ❌ إذا كانت هناك معلومات ناقصة
    echo "يرجى ملء جميع الحقول المطلوبة.";
}

