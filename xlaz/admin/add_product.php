<?php include 'auth.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إضافة منتج — XLAZ</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
*{
  box-sizing:border-box;
}

body{
  margin:0;
  background:#0b0b0b;
  font-family:'Tajawal', sans-serif;
  color:#fff;
}

/* Centered container */
.page{
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:20px;
}

/* Phone style box */
.box{
  width:100%;
  max-width:420px;
  background:#151515;
  padding:28px;
  border-radius:20px;
  box-shadow:0 0 40px rgba(255,122,0,.15);
}

h2{
  color:#ff7a00;
  text-align:center;
  margin-bottom:25px;
  font-size:26px;
}

/* Inputs */
input, select{
  width:100%;
  padding:16px;
  margin:12px 0;
  background:#1f1f1f;
  border:none;
  color:#fff;
  border-radius:14px;
  font-size:16px;
}

/* File input */
input[type=file]{
  background:#111;
  padding:14px;
  border:2px dashed #ff7a00;
  cursor:pointer;
}

/* Button */
button{
  width:100%;
  padding:18px;
  background:linear-gradient(45deg,#ff7a00,#ffae00);
  border:none;
  border-radius:18px;
  font-size:18px;
  font-weight:bold;
  cursor:pointer;
  margin-top:15px;
  color:#000;
}

/* Better on small phones */
@media (max-width:480px){
  .box{
    padding:22px;
  }
  h2{
    font-size:24px;
  }
  input, select{
    font-size:17px;
  }
  button{
    font-size:19px;
  }
}


.back-btn{
  display:inline-block;
  margin-bottom:15px;
  color:#ff7a00;
  text-decoration:none;
  font-size:16px;
}
.back-btn:hover{
  color:#fff;
}

</style>
</head>

<body>

<div class="page">
  <div class="box">
    <a href="dashboard.php" class="back-btn">← رجوع</a>

    <h2>➕ إضافة منتج</h2>

    <form action="add_product_action.php" method="POST" enctype="multipart/form-data">

      <input type="text" name="name" placeholder="اسم المنتج" required>

      <input type="number" step="0.01" name="price" placeholder="السعر (DH)" required>

      <select name="category" required>
        <option value="">-- نوع المسمن --</option>
        <option value="msmen">مسمن</option>
        <option value="harsha">حرشة</option>
        <option value="mkhammar">مخامر</option>
      </select>

      <input type="file" name="image" required>

      <button type="submit" name="add">حفظ المنتج</button>

    </form>
  </div>
</div>

</body>
</html>
