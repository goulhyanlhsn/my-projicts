<?php
include_once 'db.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = (int) $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM artisans WHERE id = ?");
$stmt->execute([$id]);
$artisan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$artisan) {
    echo "الحرفي غير موجود.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تعديل الحرفي</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
  <h3 class="mb-4 text-primary">تعديل معلومات الحرفي</h3>
  <form method="POST" action="update_artisan.php">
    <input type="hidden" name="id" value="<?= $artisan['id'] ?>">

    <div class="mb-3">
      <label class="form-label">الاسم</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($artisan['name']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">المهنة</label>
      <input type="text" name="profession" class="form-control" value="<?= htmlspecialchars($artisan['profession']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">الهاتف</label>
      <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($artisan['phone']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">المدينة</label>
      <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($artisan['city']) ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">البريد</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($artisan['email']) ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">الوصف</label>
      <textarea name="description" class="form-control"><?= htmlspecialchars($artisan['description']) ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">الرابط الصورة</label>
      <input type="text" name="image" class="form-control" value="<?= htmlspecialchars($artisan['image']) ?>">
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-success">حفظ التعديلات</button>
      <a href="dashboard.php" class="btn btn-secondary">إلغاء</a>
    </div>
  </form>
</div>

</body>
</html>
