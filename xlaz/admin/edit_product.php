<?php
include 'auth.php';
include 'db.php';

$id = (int)$_GET['id'];
$res = mysqli_query($conn,"SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($res);

if(!$product){
  header("Location: products.php");
  exit;
}

if($_SERVER['REQUEST_METHOD']==='POST'){
  $name  = mysqli_real_escape_string($conn,$_POST['name']);
  $price = (float)$_POST['price'];

  $image = $product['image'];
  if(!empty($_FILES['image']['name'])){
    $image = time().'_'.$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/".$image);
  }

  mysqli_query($conn,"UPDATE products 
    SET name='$name', price='$price', image='$image'
    WHERE id=$id");

  header("Location: products.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>تعديل منتج — XLAZ</title>

<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box}

body{
  margin:0;
  font-family:'Tajawal',sans-serif;
  background:#0b0b0b;
  color:#fff;
}

/* Center page */
.page{
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:15px;
}

/* Phone card */
.card{
  width:100%;
  max-width:390px;
  background:#151515;
  padding:26px;
  border-radius:26px;
  box-shadow:0 0 60px rgba(255,122,0,.25);
}

/* Title */
.card h2{
  text-align:center;
  color:#ff7a00;
  margin-bottom:25px;
  font-size:26px;
}

/* Inputs */
input{
  width:100%;
  padding:18px;
  margin:14px 0;
  background:#1f1f1f;
  border:none;
  border-radius:18px;
  color:#fff;
  font-size:17px;
}

/* File */
input[type=file]{
  background:#111;
  border:2px dashed #ff7a00;
}

/* Button */
button{
  width:100%;
  padding:20px;
  margin-top:20px;
  background:linear-gradient(135deg,#ff7a00,#ffb347);
  border:none;
  border-radius:22px;
  font-size:18px;
  font-weight:bold;
  color:#000;
  cursor:pointer;
}

/* Image preview */
.preview{
  text-align:center;
  margin:10px 0;
}
.preview img{
  max-width:120px;
  border-radius:14px;
}

/* Back */
.back{
  display:block;
  text-align:center;
  margin-top:18px;
  color:#ff7a00;
  text-decoration:none;
  font-size:16px;
}
.back:hover{color:#fff}

/* Mobile boost */
@media(max-width:480px){
  .card{padding:22px}
  input{font-size:18px}
  button{font-size:19px}
}
</style>
</head>

<body>

<div class="page">
  <div class="card">

    <h2>✏️ تعديل منتج</h2>

    <form method="POST" enctype="multipart/form-data">
      <input type="text" name="name" placeholder="اسم المنتج"
             value="<?= htmlspecialchars($product['name']) ?>" required>

      <input type="number" step="0.01" name="price" placeholder="السعر (DH)"
             value="<?= $product['price'] ?>" required>

      <?php if($product['image']): ?>
      <div class="preview">
        <p>الصورة الحالية</p>
        <img src="../uploads/<?= $product['image'] ?>">
            </div>
      <?php endif; ?>

      <input type="file" name="image">

      <button>💾 حفظ التعديل</button>
    </form>

    <a href="products.php" class="back">← الرجوع</a>

  </div>
</div>

</body>
</html>
