<?php
// إعداد الاتصال بقاعدة البيانات
$host = 'localhost';
$dbname = 'users_db';
$username = 'root';
$password = '';

try {
    // الاتصال بقاعدة البيانات
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // الحصول على البيانات من النموذج
    $userName = $_POST['username'];
    $userPassword = $_POST['password'];
    $userPasswordw = $_POST['password1'];
    ;

    // إدخال البيانات إلى قاعدة البيانات
    $stmt = $conn->prepare("INSERT INTO users (username, password, password1 ) VALUES (:username, :password, :password1 )");
    $stmt->execute([
        'username' => $userName,
        'password' => $userPassword,
        'password1' => $ $userPasswordw,
       
    ]);

    echo "تم إدخال البيانات بنجاح!";
} catch (PDOException $e) {
    echo "خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage();
}
?>

