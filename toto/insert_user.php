<?php
// إعداد الاتصال بقاعدة البيانات
$host = 'localhost';
$dbname = 'users1_db';
$username = 'root';
$password = '';

try {
    // الاتصال بقاعدة البيانات
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // الحصول على البيانات من النموذج
    $userName = $_POST['username'];
    $userPassword = $_POST['password'];
    $userEmail = $_POST['email'];
    $userPhone = $_POST['phone'];

    // إدخال البيانات إلى قاعدة البيانات
    $stmt = $conn->prepare("INSERT INTO users (username, password, email, phone) VALUES (:username, :password, :email, :phone)");
    $stmt->execute([
        'username' => $userName,
        'password' => $userPassword,
        'email' => $userEmail,
        'phone' => $userPhone
    ]);

    echo "تم إدخال البيانات بنجاح!";
} catch (PDOException $e) {
    echo "خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage();
}
?>
