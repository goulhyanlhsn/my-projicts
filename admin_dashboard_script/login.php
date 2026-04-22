<?php 
include 'config.php';
if(isset($_SESSION['user_id'])){ header('Location: index.php'); exit; }

$error='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT id,password FROM users WHERE username=?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if($user && hash('sha256',$password)==$user['password']){
        $_SESSION['user_id']=$user['id'];
        $_SESSION['username']=$username;
        header('Location: index.php'); exit;
    } else {
        $error='بيانات الدخول غير صحيحة';
    }
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الدخول</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height:100vh;background:#f8f9fa;">
    <div class="card shadow-sm" style="min-width:320px;">
        <div class="card-body">
            <h4 class="card-title mb-3 text-center">لوحة التحكم - دخول</h4>
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">اسم المستخدم</label>
                    <input type="text" class="form-control" name="username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">كلمة المرور</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">دخول</button>
            </form>
        </div>
    </div>
</body>
</html>
