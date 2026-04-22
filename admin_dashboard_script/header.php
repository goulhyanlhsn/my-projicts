<?php include 'config.php';
if(!isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF'])!='login.php'){
    header('Location: login.php'); exit;
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>لوحة التحكم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">لوحة التحكم</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="orders.php">الطلبات</a></li>
                <li class="nav-item"><a class="nav-link" href="customers.php">العملاء</a></li>
            </ul>
            <span class="navbar-text text-white me-3">مرحبًا <?php echo $_SESSION['username'] ?? ''; ?></span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">تسجيل الخروج</a>
        </div>
    </div>
</nav>
<div class="container my-4">
