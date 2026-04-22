<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include_once 'db.php';
$stmt = $pdo->query("SELECT * FROM artisans ORDER BY created_at DESC");
$artisans = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>لوحة تحكم الحرفيين - خدمتي</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to bottom right, #f0f4ff, #ffffff);
      font-family: 'Cairo', sans-serif;
    }
    .dashboard-header {
      background-color: #007bff;
      color: white;
      padding: 20px;
      border-radius: 15px;
      margin-bottom: 30px;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .artisan-card {
      border: 1px solid #dee2e6;
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
      background-color: #fff;
      margin-bottom: 20px;
      transition: 0.3s;
    }
    .artisan-card:hover {
      transform: scale(1.01);
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
    .rounded-img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #007bff;
    }
    .badge-online {
      font-size: 0.75rem;
      border-radius: 10px;
      padding: 4px 10px;
    }
    .action-buttons .btn {
      margin: 5px 3px;
    }
  </style>
</head>
<body>

<div class="container py-4">
  <div class="dashboard-header">
    <h2>لوحة تحكم الحرفيين</h2>
    <p>عرض وإدارة جميع الحرفيين</p>
  </div>

  <div class="row">
    <?php foreach ($artisans as $artisan): ?>
    <div class="col-md-6 col-lg-4">
      <div class="artisan-card">
        <div class="d-flex align-items-center mb-3">
          <img src="<?= htmlspecialchars($artisan['image']) ?>" class="rounded-img me-3">
          <div>
            <h5 class="mb-1"><?= htmlspecialchars($artisan['name']) ?></h5>
            <p class="text-muted mb-0"><?= htmlspecialchars($artisan['profession']) ?> - <?= htmlspecialchars($artisan['city']) ?></p>
          </div>
        </div>
        <p><i class="fa fa-phone"></i> <?= htmlspecialchars($artisan['phone']) ?></p>
        <p><i class="fa fa-envelope"></i> <?= htmlspecialchars($artisan['email']) ?></p>
        <p style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><i class="fa fa-comment"></i> <?= htmlspecialchars($artisan['description']) ?></p>
        <p>
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <i class="fa<?= $i <= (int)$artisan['rating'] ? 's' : 'r' ?> fa-star text-warning"></i>
          <?php endfor; ?>
        </p>

        <div class="d-flex justify-content-between align-items-center">
          <!-- حالة الاتصال -->
          <form method="POST" action="toggle_online.php" class="d-inline">
            <input type="hidden" name="id" value="<?= $artisan['id'] ?>">
            <label class="form-check-label me-2">متصل؟</label>
            <input type="checkbox" name="is_online" onchange="this.form.submit()" <?= $artisan['is_online'] ? 'checked' : '' ?>>
          </form>

          <!-- الظهور -->
          <form method="POST" action="toggle_visibility.php" class="d-inline">
            <input type="hidden" name="id" value="<?= $artisan['id'] ?>">
            <label class="form-check-label me-2">يظهر؟</label>
            <input type="checkbox" name="is_visible" onchange="this.form.submit()" <?= $artisan['is_visible'] ? 'checked' : '' ?>>
          </form>
        </div>

        <div class="action-buttons mt-3 text-center">
          <a href="edit_artisan.php?id=<?= $artisan['id'] ?>" class="btn btn-sm btn-warning">
            <i class="fa fa-edit"></i> تعديل
          </a>
          <a href="delete_artisan.php?id=<?= $artisan['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل تريد فعلاً حذف هذا الحرفي؟');">
            <i class="fa fa-trash"></i> حذف
          </a>
        </div>

        <div class="text-end text-muted mt-2" style="font-size: 0.85rem;">
          <i class="fa fa-calendar-alt"></i> <?= htmlspecialchars($artisan['created_at']) ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
