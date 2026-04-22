<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Assainir et valider les entrées
    $identity_card = htmlspecialchars($_POST['identity_card']);
    $driver_license = htmlspecialchars($_POST['driver_license']);
    $insurance_certificate = htmlspecialchars($_POST['insurance_certificate']);
    $car_ownership = htmlspecialchars($_POST['car_ownership']);
    $driver_name = htmlspecialchars($_POST['driver_name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars($_POST['phone']);

    // Vérifier si l'email est valide
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "تنسيق البريد الإلكتروني غير صالح";
        exit;
    }

    // Paramètres de connexion à la base de données
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "honda";

    try {
        // Créer une connexion
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        // Définir le mode d'erreur PDO à exception
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Préparer et lier
        $stmt = $conn->prepare("INSERT INTO sign_in (identity_card, driver_license, insurance_certificate, car_ownership, driver_name, email, phone) VALUES (:identity_card, :driver_license, :insurance_certificate, :car_ownership, :driver_name, :email, :phone)");
        $stmt->bindParam(':identity_card', $identity_card);
        $stmt->bindParam(':driver_license', $driver_license);
        $stmt->bindParam(':insurance_certificate', $insurance_certificate);
        $stmt->bindParam(':car_ownership', $car_ownership);
        $stmt->bindParam(':driver_name', $driver_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);

        // Exécuter la déclaration
        $stmt->execute();
        echo "تم إنشاء سجل جديد بنجاح";
    } catch(PDOException $e) {
        echo "خطأ: " . $e->getMessage();
    }

    $conn = null;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>تسجيل سائق</title>
</head>
<body>
    <div class="container">
        <h2 class="text-center mt-4">تسجيل سائق</h2>
        <form action="" method="post">
            <div class="form-group">
                <label for="identity_card">بطاقة الهوية</label>
                <input type="text" class="form-control" id="identity_card" name="identity_card" required>
            </div>
            <div class="form-group">
                <label for="driver_license">رخصة القيادة</label>
                <input type="text" class="form-control" id="driver_license" name="driver_license" required>
            </div>
            <div class="form-group">
                <label for="insurance_certificate">شهادة تأمين</label>
                <input type="text" class="form-control" id="insurance_certificate" name="insurance_certificate" required>
            </div>
            <div class="form-group">
                <label for="car_ownership">إثبات ملكية السيارة</label>
                <input type="text" class="form-control" id="car_ownership" name="car_ownership" required>
            </div>
            <div class="form-group">
                <label for="driver_name">اسم السائق</label>
                <input type="text" class="form-control" id="driver_name" name="driver_name" required>
            </div>
            <div class="form-group">
                <label for="email">بريد إلكتروني</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone">هاتف</label>
                <input type="text" class="form-control" id="phone" name="phone" required>
            </div>
            <button type="submit" class="btn btn-primary">ادخل الان</button>
        </form>
    </div>
</body>
</html>
