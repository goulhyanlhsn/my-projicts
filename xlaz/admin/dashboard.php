<?php
include 'auth.php';
include 'db.php';

// جلب آخر 10 أوردرات
$orders = mysqli_query($conn, " SELECT * FROM orders ORDER BY id DESC LIMIT 10 ");

// جلب العناصر المرتبطة بكل أوردر
$orderItems = [];
$itemsResult = mysqli_query($conn, "SELECT * FROM order_items");
while ($item = mysqli_fetch_assoc($itemsResult)) {
  $orderItems[$item['order_id']][] = $item;
}

// عدد كل الأوردرات
$res = mysqli_query($conn,"SELECT COUNT(*) as total FROM orders");
$row = mysqli_fetch_assoc($res);
$total_orders = $row['total'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم — XLAZ</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;800&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#0b0b0b;
  --card:#1c1c1c;
  --accent:#ff7a00;
  --text:#fff;
  --muted:#a0a0a0;
  --hover:#2c2c2c;
}

*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Tajawal',sans-serif;background:var(--bg);color:var(--text);}

/* animation */
@keyframes fadeUp{ from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
@keyframes cardIn{ to{ opacity:1; transform:translateY(0); } }
@keyframes rowFade{ to{ opacity:1; transform:translateY(0); } }

/* sidebar */
.sidebar{
  position:fixed; right:0; top:0;
  width:240px; height:100vh;
  background:#111; padding:25px;
  animation:fadeUp .6s ease;
  box-shadow: -3px 0 10px rgba(0,0,0,.5);
  transition:0.3s;
  z-index:100;
}
.sidebar h2{ color:var(--accent); text-align:center; margin-bottom:40px; }
.sidebar a{
  display:block; color:#fff; text-decoration:none;
  padding:12px; margin:10px 0; border-radius:10px;
  transition:.3s;
}
.sidebar a:hover{ background:var(--accent); color:#000; }

/* main */
.main{ margin-right:260px; padding:30px; animation:fadeUp .8s ease; }
.topbar{ display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; }
.topbar span{ color:var(--muted) }

/* cards */
.cards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:20px;
}
.card{
  background:var(--card); padding:25px; border-radius:18px;
  transition:.3s; opacity:0; transform:translateY(-20px);
  animation:cardIn 0.8s forwards;
}
.card:hover{ transform:translateY(-5px) scale(1.02); box-shadow:0 10px 30px rgba(0,0,0,.7); }
.card h3{ margin:0; font-size:30px; color:var(--accent); }
.card p{ margin-top:10px; color:var(--muted); }

/* table */
.table-box{ margin-top:40px; background:var(--card); padding:25px; border-radius:18px; animation:fadeUp 1.2s ease; box-shadow:0 5px 20px rgba(0,0,0,.5); overflow-x:auto; }
table{ width:100%; border-collapse:collapse; min-width:600px; }
th,td{ padding:14px; text-align:center; }
th{ color:var(--accent); }
tr{ border-bottom:1px solid #222; opacity:0; transform:translateY(20px); animation:rowFade 0.6s forwards; }
tr:hover{ background:var(--hover); transform:scale(1.01); transition:.3s; }

/* buttons */
.btn{ padding:6px 12px; border:none; border-radius:8px; cursor:pointer; font-family:'Tajawal'; }
.add{background:#2ecc71;color:#000}
.edit{background:#f1c40f;color:#000}
.delete{background:#e74c3c;color:#fff}
.delete:active{ transform:scale(0.95); box-shadow:0 0 10px rgba(231,76,60,.7); }

/* sidebar toggle button */
.sidebar-toggle{
  position:fixed; top:20px; right:20px;
  background:var(--accent); color:#000;
  padding:10px 15px; border-radius:8px; cursor:pointer;
  z-index:101;
  display:none;
}

/* responsive */
@media(max-width:768px){
  .sidebar{ right:-260px; }
  .sidebar.active{ right:0; }
  .sidebar-toggle{ display:block; }
  .main{ margin:0; padding:20px; }
  .cards{ grid-template-columns:1fr; gap:15px; }
  .table-box{ padding:15px; }
  .topbar{ flex-direction:column; align-items:flex-start; gap:10px;    padding-right: 29%; }
}
</style>
</head>
<body>

<!-- زر فتح السايدبار -->
<div class="sidebar-toggle" onclick="toggleSidebar()">☰</div>

<div class="sidebar">
  <h2>XLAZ</h2>
  <a href="dashboard.php">🏠 لوحة التحكم</a>
  <a href="products.php">📦 المنتجات</a>
  <a href="logout.php">🚪 تسجيل الخروج</a>
</div>

<div class="main">
  <div class="topbar">
    <h1>لوحة التحكم</h1>
    <span>مرحباً بك، Admin 👋</span>
  </div>

 

  <div class="table-box">
    <h3>آخر الطلبات</h3>
    <table>
      <thead>
        <tr>
          <th>id</th>
          <th>الاسم</th>
          <th>الهاتف</th>
          <th>العنوان</th>
          <th>المنتجات</th>
          <th>المجموع</th>
          <th>إجراءات</th>
        </tr>
      </thead>
      <tbody>
        <?php while($o = mysqli_fetch_assoc($orders)){ 
          $items = $orderItems[$o['id']] ?? [];
          $totalAmount = 0;
          $itemsHtml = '';
          if (!empty($items)) {
            $itemsList = [];
            foreach ($items as $item) {
              $totalAmount += $item['total'];
              $itemsList[] = "{$item['product_name']} x{$item['quantity']} ({$item['total']} DH)";
            }
            $itemsHtml = implode('<br>', $itemsList);
          }
        ?>
        <tr style="animation-delay:<?= $o['id']*0.1 ?>s;">
          <td>#<?= $o['id'] ?></td>
          <td><?= htmlspecialchars($o['name']) ?></td>
          <td><?= htmlspecialchars($o['phone']) ?></td>
          <td><?= htmlspecialchars($o['address']) ?></td>
          <td style="font-size:13px;"><?= $itemsHtml ?: '-' ?></td>
          <td><?= number_format($totalAmount, 2) ?> DH</td>
          <td>
            <a href="delete_order.php?id=<?= $o['id'] ?>" class="btn delete" onclick="return confirm('حذف هذا الطلب؟')">حذف</a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
    <br>
  </div>
</div>

<script>
function toggleSidebar(){
  document.querySelector('.sidebar').classList.toggle('active');
}
</script>

</body>
</html>
