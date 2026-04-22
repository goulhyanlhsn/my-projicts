<?php
include 'auth.php';
include 'db.php';
$res = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>المنتجات — XLAZ</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
body{
  background:#0b0b0b;
  font-family:'Tajawal';
  color:#fff;
  margin:0;
}
.container{padding:20px}

/* buttons */
a.btn{
  background:#2ecc71;
  color:#000;
  padding:10px 15px;
  border-radius:10px;
  text-decoration:none;
}
a.btn1{
  background:#f08e00;
  color:#000;
  padding:10px 15px;
  border-radius:10px;
  text-decoration:none;
}

/* desktop table */
table{
  width:100%;
  margin-top:20px;
  border-collapse:collapse;
}
th,td{
  padding:14px;
  text-align:center;
}
th{color:#ff7a00}
tr{border-bottom:1px solid #222}
img{width:60px;border-radius:8px}

.btn{
  padding:6px 12px;
  margin:2px;
  border-radius:6px;
  text-decoration:none;
  font-size:12px;
}
.edit{background:#f39c12;color:#000}
.delete{background:#e74c3c;color:#fff}

/* ===== MOBILE CARDS ===== */
.mobile-products{
  display:none;
  margin-top:20px;
}
.product-card{
  background:#1c1c1c;
  border-radius:15px;
  padding:15px;
  margin-bottom:15px;
  display:flex;
  gap:15px;
  align-items:center;
  box-shadow:0 5px 15px rgba(0,0,0,.5);
}
.product-card img{
  width:80px;
  height:80px;
  object-fit:cover;
  border-radius:10px;
}
.product-info{
  flex:1;
}
.product-info h4{
  margin:0 0 5px;
}
.product-info p{
  margin:4px 0;
  color:#aaa;
  font-size:14px;
}
.product-actions{
  display:flex;
  gap:10px;
  margin-top:8px;
}

/* Responsive */
@media(max-width:768px){
  table{display:none;}
  .mobile-products{display:block;}
}
</style>
</head>

<body>

<div class="container">
  <h2>📦 المنتجات</h2>
  <a class="btn" href="add_product.php">➕ إضافة منتج</a>
  <a class="btn1" href="dashboard.php">⬅ رجوع</a>

  <!-- DESKTOP TABLE -->
  <table>
    <tr>
      <th>ID</th>
      <th>الصورة</th>
      <th>الاسم</th>
      <th>السعر</th>
      <th>التاريخ</th>
      <th>التحكم</th>
    </tr>

    <?php while($p = mysqli_fetch_assoc($res)): ?>
    <tr>
      <td><?= $p['id'] ?></td>
      <td><?php if($p['image']): ?><img src="../uploads/<?= $p['image'] ?>"><?php endif; ?></td>
      <td><?= $p['name'] ?></td>
      <td><?= $p['price'] ?> DH</td>
      <td><?= $p['created_at'] ?></td>
      <td>
        <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn edit">تعديل</a>
        <a href="delete_product.php?id=<?= $p['id'] ?>" class="btn delete">حذف</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>

  <!-- MOBILE VIEW -->
  <div class="mobile-products">
  <?php 
  mysqli_data_seek($res,0);
  while($p = mysqli_fetch_assoc($res)): ?>
    <div class="product-card">
      <?php if($p['image']): ?>
        <img src="../uploads/<?= $p['image'] ?>">
      <?php endif; ?>

      <div class="product-info">
        <h4><?= $p['name'] ?></h4>
        <p>💰 <?= $p['price'] ?> DH</p>
        <p>📅 <?= $p['created_at'] ?></p>

        <div class="product-actions">
          <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn edit">✏ تعديل</a>
          <a href="delete_product.php?id=<?= $p['id'] ?>" class="btn delete">🗑 حذف</a>
        </div>
      </div>
    </div>
  <?php endwhile; ?>
  </div>

</div>

</body>
</html>
