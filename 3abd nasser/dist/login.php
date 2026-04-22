<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>الكوتش — مرحبا</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>




<body>
  
<header class="top-header">

  <div class="header-box">

      <!-- اللوجو -->
      <img src="logo dembel.png" alt="Logo" class="logo">

      <!-- القائمة -->
      <nav class="navbar">
        <ul>
            <li><a href="index.php">رئيسية</a></li>

            <li class="dropdown">
                <a href="#">البرامج ▼</a>
                <ul class="dropdown-menu">
                    <li><a href="program1.php">برنامج الضخامة</a></li>
                    <li><a href="program2.php">برنامج التنشيف</a></li>
                    <li><a href="program3.php">برنامج زيادة الوزن</a></li>
                </ul>
            </li>

            <li class="dropdown">
                <a href="#">التدريب ▼</a>
                <ul class="dropdown-menu">
                    <li><a href="train1.php">تدريب منزلي</a></li>
                    <li><a href="train2.php">تدريب في الجيم</a></li>
                    <li><a href="train3.php">HIIT تدريب</a></li>
                </ul>
            </li>

            <li><a href="#">معلومات عنا</a></li>
        </ul>
      </nav>

      <!-- أزرار اليمين -->
      <div class="right-buttons">
           <a href="login.php#contact1" class="login-btn">تسجيل الدخول</a>


          <a href="https://wa.me/0699269157" class="subscribe-whatsapp">
            <span>اشترك</span>
            <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="whatsapp"/>
          </a>
      </div>

  </div>

</header>












<!-- HERO SECTION -->
<section class="hero">
  <img src="photo login.jpeg" class="hero-img" alt="hero">
  
  <div class="hero-content">
    <h1>ابدأ رحلتك نحو جسم أحسن</h1>
    <p>برامج تدريب، تغذية، متابعة شخصية، وخدمة 24/7 مع الكوتش.</p>

    <div class="btns">
      <a href="index.php" class="login-btn"> رجع إلى الصفحة الرئيسية</a>

      <a href="index.php#contact" class="btn ghost">تواصل معنا</a>
    </div>
  </div>
</section>




<section id="contact1" class="contact-section">

<div class="container">
    <div class="form-box">

        <h2>سجل معلوماتك</h2>
        <p class="desc">باش نعرفو ليك البرنامج لي مناسبك</p>

<form id="infoForm">

    <label>الاسم الكامل</label>
    <input id="name" type="text" placeholder="اكتب اسمك الكامل" required>

    <label>البريد الإلكتروني</label>
    <input id="email" type="email" placeholder="example@email.com" required>

    <label>الوزن الحالي (كغ)</label>
    <input id="weight" type="number" placeholder="مثال: 72" required>

    <label>الطول (سم)</label>
    <input id="height" type="number" placeholder="مثال: 175" required>

        <label>العمر  </label>
    <input id="height" type="number" placeholder="مثال: 23ans " required>

    <label>هدفك</label>
    <select id="goal" required>
        <option value="">اختار هدفك</option>
        <option>زيادة الوزن</option>
        <option>نقصان الوزن</option>
        <option>الضخامة العضلية</option>
        <option>اللياقة والصحة</option>
    </select>

    <button type="button" id="sendBtn" class="btn primary">سجل الآن</button>

</form>

    </div>
    <script>
document.getElementById("sendBtn").addEventListener("click", function () {

    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let weight = document.getElementById("weight").value.trim();
    let height = document.getElementById("height").value.trim();
    let goal = document.getElementById("goal").value.trim();

    // رقم الواتساب ديالك
    let phone = "212699269157"; // <-- بدلو لرقمك

    // إنشاء نص الرسالة
    let message =
        "🔥 تسجيل جديد:\n\n" +
        "👤 الاسم الكامل: " + name + "\n" +
        "📧 البريد الإلكتروني: " + email + "\n" +
        "⚖️ الوزن الحالي: " + weight + " كغ\n" +
        "📏 الطول: " + height + " سم\n" +
        "🎯 الهدف: " + goal;

    // إرسال إلى واتساب
    let url = "https://wa.me/" + phone + "?text=" + encodeURIComponent(message);

    window.open(url, "_blank");
});
</script>

</div>

</body>
</html>



<footer class="footer">
  <div class="container">
<img src="logo dembel.png" class="footer-logo" alt="">
<div class="footer-about">
      <p>
        Reload Fitness، نقدم خطط تدريب دقيقة و أنظمة غذائية عملية تساعدك 
        على الوصول لأهدافك بطريقة مضمونة. نرافقك خطوة بخطوة عبر فريق متخصص.
      </p>

     
    </div>
 <!-- قسم 4 -->
    <div class="footer-col">
      <h3>شركة</h3>
      <ul>
        <li><a href="#">معلومات عنا</a></li>
        <li><a href="#">خدماتنا</a></li>
        <li><a href="#">مدونة</a></li>
        <li><a href="#">اتصل بنا</a></li>
      </ul>
    </div>

    <!-- النص و اللوجو -->
    

    <!-- قسم 1 -->
    <div class="footer-col">
      <h3>اتصل بنا</h3>
      <p>Rabat - Sale</p>
      <p>📞 +212 6 ********</p>
      <p>📧 FitnessReload@gmail.com</p>
    </div>

    <!-- قسم 2 -->
    <div class="footer-col">
      <h3>البرامج</h3>
      <ul>
        <li><a href="#">فقدان الوزن</a></li>
        <li><a href="#">بناء العضلات</a></li>
        <li><a href="#">تدريب منزلي</a></li>
        <li><a href="#">خطة الصالة الرياضية</a></li>
        <li><a href="#">خٌططنا</a></li>
      </ul>
    </div>

    <!-- قسم 3 -->
    <div class="footer-col">
      <h3>موارد</h3>
      <ul>
        <li><a href="#">أدوات اللياقة البدنية</a></li>
        <li><a href="#">فيديوهات التمرين</a></li>
        <li><a href="#">التغذية</a></li>
        <li><a href="#">قصص النجاح</a></li>
      </ul>
    </div>

   

    <!-- السوشل ميديا -->
    <div class="social">
      <a href="#"><img src="logo fecbook footer.jpg" /></a>
      <a href="#"><img src="logo wattsspp footer.jpg" /></a>
      <a href="#"><img src="logo instgram footer.jpg" /></a>
    </div>

  </div>
</footer>












<style>
  


/*================= VARIABLES =================*/
:root {
  --accent: #f8b400;
  --text: #333;
  --light-border: #e9e9e9;
  --shadow: rgba(0, 0, 0, 0.1);
}

body {
  margin: 0;
  font-family: "Cairo", sans-serif;
  background: #fff;
}








/*================= HEADER =================*/
.top-header {
  width: 100%;
  background: #fff;
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  padding: 10px 0;
  position: sticky;
  top: 0;
  z-index: 999;
}

.header-box {
  width: 90%;
  margin: auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.logo {
  width: 55px;
}









/*================= NAVBAR =================*/
.navbar ul {
  list-style: none;
  display: flex;
  gap: 60px;
  align-items: center;
}


.navbar a {
  text-decoration: none;
  font-weight: 700;
  font-size: 18px;
  color: var(--text);
  padding: 8px 14px;
  border-radius: 10px;
  transition: 0.25s ease-in-out;
}

.navbar a:hover {
  background: #fff;
  border: 1px solid var(--light-border);
  box-shadow: 0 4px 12px var(--shadow);
  color: var(--accent);
}





/*================= DROPDOWN =================*/
.dropdown {
  position: relative;
}

.dropdown-menu {
  display: none;
  position: absolute;
  background: #ffffff;
  list-style: none;
  padding: 10px 0;
  margin: 0;
  border-radius: 10px;
  min-width: 200px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.18);
  z-index: 999;
  overflow: hidden; /* باش يكون التحول ناعم */
  transition: 0.25s ease-in-out;
}


/* العناصر */
.dropdown-menu li a {
  padding: 12px 20px;
  display: block;
  text-decoration: none;
  font-weight: 600;
  color: #333;
  transition: 0.2s ease-in-out;
  background: linear-gradient(to left, #ffffff, #ffffff);
}


.dropdown-menu li a:hover {
  background: #f5f5f5;
}

.dropdown:hover .dropdown-menu {
  display: block;
}





.dropdown-menu {
  display: none !important;
}

.dropdown:hover > .dropdown-menu {
  display: block !important;
}

/* إخفاء القوائم الكبيرة لي كيطّلعو بوحدهم */
.mega-menu, 
.dropdown .grid,
.dropdown-menu .grid {
  display: none !important;
}







/*================= RIGHT BUTTONS =================*/
.right-buttons {
  display: flex;
  align-items: center;
  gap: 15px;
}



.login-btn {
  background: #F4A300;        /* اللون اللّيموني */
  color: #fff;                /* الكتابة بيضاء */
  padding: 10px 24px;         /* نفس حجم الأزرار */
  border-radius: 30px;        /* شكل دائري */
  font-weight: 700;
  border: none;               /* بلا بوردر */
  cursor: pointer;
  transition: 0.3s ease;
  text-decoration: none;      /* باش مايبانش الخط */
  display: inline-block;
}

.login-btn:hover {
  background: #d98e00;        /* شوية أغمق فالهوفر */
  transform: translateY(-2px);
}




.subscribe-whatsapp {
  display: flex;
  align-items: center;
  gap: 8px;
  background: #25D366;
  padding: 10px 18px;
  border-radius: 50px;
  color: white;
  font-weight: 700;
  text-decoration: none;
}

.subscribe-whatsapp img {
  width: 22px;
}











/*================= HERO =================*/
.hero {
  position: relative;
  width: 100%;
  height: 430px;
  overflow: hidden;
}

.hero-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: brightness(70%);
}

.hero-content {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  text-align: center;
  color: #fff;
}

.hero-content h1 {
  font-size: 40px;
  font-weight: 900;
  margin-bottom: 15px;
}

.hero-content p {
  font-size: 20px;
  margin-bottom: 25px;
}










/* HERO BUTTONS */
.btn {
  padding: 10px 18px;
  border-radius: 10px;
  border: 2px solid var(--accent);
  text-decoration: none;
  font-weight: 700;
  margin: 0 6px;
  display: inline-block;
  transition: 0.25s ease;
}

.btn.primary {
  background: var(--accent);
  color: #fff;
}

.btn.primary:hover {
  background: #d98c00;
  transform: translateY(-4px);
  box-shadow: 0 6px 16px rgba(255,150,0,0.4);
}

.btn.ghost {
  background: #fff;
  color: var(--accent);
}

.btn.ghost:hover {
  background: var(--accent);
  color: #fff;
  transform: translateY(-4px);
  box-shadow: 0 6px 16px rgba(255,150,0,0.4);
}











/*================= FORM SECTION =================*/
.container {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px 20px;
}

.form-box {
  background: white;
  padding: 35px;
  width: 380px;
  border-radius: 18px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.07);
  text-align: right;
}

.form-box h2 {
  color: var(--accent);
  font-size: 28px;
  font-weight: 800;
}

.desc {
  margin-bottom: 25px;
  font-size: 14px;
  color: #777;
}

label {
  font-weight: 700;
  margin-bottom: 6px;
  display: block;
}

input, select {
  width: 100%;
  padding: 12px;
  border-radius: 10px;
  border: 2px solid #ddd;
  margin-bottom: 18px;
  font-size: 15px;
  outline: none;
  transition: 0.3s;
}

input:focus, select:focus {
  border-color: var(--accent);
  box-shadow: 0 0 8px rgba(255,150,0,0.2);
}

.form-box .btn.primary {
  width: 100%;
  padding: 14px;
  font-size: 18px;
  font-weight: 800;
  border-radius: 10px;
  border: none;
}















footer.footer {
  background: #111;
  color: #eee;
  padding: 60px 40px;
  direction: rtl;
  font-family: "Cairo", sans-serif;
}

.footer .container {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 40px;
}

.footer-col h3 {
  color: #ff9900;
  margin-bottom: 20px;
  font-size: 22px;
}

.footer-col ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.footer-col ul li {
  margin-bottom: 10px;
}

.footer-col ul li a {
  color: #ddd;
  text-decoration: none;
  transition: 0.3s;
}

.footer-col ul li a:hover {
  color: #ff9900;
}

.footer-about {
  grid-column: span 4;
  margin-top: 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.footer-about p {
  width: 70%;
  line-height: 1.8;
  color: #ccc;
}

.footer-logo {
  width: 130px;
}

.social {
  margin-top: 30px;
  grid-column: span 4;
  display: flex;
  gap: 25px;
  justify-content: center;
}

.social img {
  width: 35px;
  cursor: pointer;
  transition: 0.3s;
}

.social img:hover {
  transform: scale(1.1);
}



footer {
    background: #0f0f0f;
    color: #fff;
    padding: 40px 0 !important;   /* نقص الحجم هنا */
}

footer .footer-container {
    max-width: 1200px;
    margin: auto;
    padding: 0 20px;
}

footer h3 {
    font-size: 20px;              /* نقص حجم العنوان */
    margin-bottom: 15px;          /* نقص المسافة */
}

footer ul li {
    font-size: 15px;              /* نقص حجم الكتابة */
    margin-bottom: 8px;           /* نقص المسافات بين العناصر */
}

footer .footer-logo {
    width: 70px;                  /* نقص حجم اللوغو */
}

footer .footer-text {
    font-size: 14px;              /* نص صغير */
    line-height: 1.6;
    max-width: 450px;
}

footer .social-icons img {
    width: 26px;                  /* صغّر الأيقونات */
    margin-left: 8px;
}

footer {
    padding: 40px 0 !important;   /* كان كبير بزاف – نقصناه */
}

footer .footer-content {
    max-width: 1200px;
    margin: auto;
    padding: 20px 0;
}

footer .columns {
    display: flex;
    justify-content: space-between;
    gap: 40px;
}

footer .column {
    flex: 1;
}

/* تصغير المسافة بين السطور */
footer p, 
footer a, 
footer li {
    margin: 4px 0 !important; 
    font-size: 15px; /* صغّرنا الخط شوية */
}

/* تصغير المسافة فوق النص الرئيسي */
footer .footer-description {
    margin-bottom: 20px !important;
}

/* تصغير المسافة أسفل الفوتر */
.footer-bottom {
    text-align: center;
    padding: 10px 0 !important; /* نقص */
    font-size: 14px;
}



















</style>