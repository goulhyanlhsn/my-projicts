<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>XLAZ Admin Login</title>

<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box}

body{
  margin:0;
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  background:#0b0b0b;
  font-family:'Tajawal',sans-serif;
  color:#fff;
}

/* Phone container */
.login-wrap{
  width:100%;
  max-width:390px;
  padding:18px;
}

/* Card */
.box{
  background:#151515;
  padding:30px 26px;
  border-radius:26px;
  box-shadow:0 0 60px rgba(255,122,0,.25);
}

/* Title */
h2{
  text-align:center;
  color:#ff7a00;
  margin-bottom:30px;
  letter-spacing:1px;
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

/* Small phones */
@media(max-width:480px){
  h2{font-size:24px}
  input{font-size:18px}
  button{font-size:19px}
}
</style>
</head>

<body>

<div class="login-wrap">
  <div class="box">
    <h2>XLAZ ADMIN</h2>

    <form action="login_action.php" method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button>LOGIN</button>
    </form>
  </div>
</div>

</body>
</html>
