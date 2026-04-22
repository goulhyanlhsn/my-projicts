 <!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>كوتش — ديما معك</title>

  <!-- Cairo font -->
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="css.css">
<body>


    

<header class="site-header" aria-label="الرأس">
  <a class="logo" href="#">
    <img src="logo dembel.png" alt="لوغو"/>
    <span class="brand-name"></span>
  </a>

  <!-- Hamburger Menu Icon -->
  <div class="hamburger" onclick="toggleMobileMenu()" aria-label="فتح القائمة">
    <span></span>
    <span></span>
    <span></span>
  </div>

  <nav class="main-nav" aria-label="التنقل">
    <a href="index.php">رئيسية</a>
<li class="dropdown" role="menu">
  <a href="#" class="nav-link">البرامج</a>
  <ul class="dropdown-menu" role="menu">
    <li><a href="program1.php">برنامج زيادة الوزن</a></li>
    <li><a href="program2.php">برنامج خسارة الدهون</a></li>
    <li><a href="program3.php">برنامج اللياقة العامة</a></li>
  </ul>
</li>

<li class="dropdown" role="menu">
  <a href="#" class="nav-link">التدريب</a>
  <ul class="dropdown-menu" role="menu">
    <li><a href="train1.php">تدريب منزلي</a></li>
    <li><a href="train2.php">تدريب في الجيم</a></li>
    <li><a href="train3.php">تدريب HIIT</a></li>
  </ul>
</li>

<li><a href="#about-section">معلومات عنا</a></li>

  </nav>

  <div class="auth-buttons">
 <a href="login.php#contact1" class="login-btn">تسجيل الدخول</a>
  
</div>

   


    <a href="https://wa.me/0699269157" class="subscribe-whatsapp">
      <span>اشترك</span>
      <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="whatsapp"/>
    </a>
  </div>
</header>

<!-- Mobile Navigation Menu -->
<nav class="mobile-nav" id="mobileNav" aria-label="التنقل المحمول">
  <button class="mobile-close" onclick="toggleMobileMenu()" aria-label="إغلاق القائمة">&times;</button>
  <a href="index.php" onclick="toggleMobileMenu()">رئيسية</a>
  <a href="program1.php" onclick="toggleMobileMenu()">البرامج</a>
  <a href="train1.php" onclick="toggleMobileMenu()">التدريب</a>
  <a href="#about-section" onclick="toggleMobileMenu()">معلومات عنا</a>
  <a href="login.php#contact1" class="login-btn" onclick="toggleMobileMenu()">تسجيل الدخول</a>
  <a href="https://wa.me/0699269157" class="subscribe-whatsapp" onclick="toggleMobileMenu()">
    <span>اشترك</span>
    <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="whatsapp"/>
  </a>
</nav>

<!-- Mobile Menu Toggle Script -->
<script>
function toggleMobileMenu() {
  const hamburger = document.querySelector('.hamburger');
  const mobileNav = document.getElementById('mobileNav');
  hamburger.classList.toggle('active');
  mobileNav.classList.toggle('active');
}
</script>

















  <!-- HERO -->
  <section class="hero-section" role="banner" aria-label="الهيرو">
 

    <div class="hero-inner container">
      <div class="hero-text">
        <h1>كوتش <span class="accent">ديما معك</span></h1>
        <p>برامج غذائية وتدريبات مصممة خصيصاً ليك — النتيجة الآن أقرب مما تتصور.</p>

        <div class="hero-buttons">
    <a href="login.php#contact1" class="btn primary">ابدأ التغيير</a>
    <a href="#services" class="btn ghost">شاهد خدماتنا</a>
</div>


      

  
        <!-- صورة جانبية اختيارية. اذا ما بغيتش، خليها لكن بردل الصورة الأساسية تظهر كاملة -->
 
      </div>
    </div>
  </section>



















  <!-- STATS -->
  <section class="container">
    <div class="stats">
      <div class="stat">
        <h3>96% رضا العملاء</h3>
        <p class="muted">عملائنا مع النتائج ديالهم مبسوطين</p>
      </div>
      <div class="stat">
        <h3>+800 عضو</h3>
        <p class="muted">مجتمع نشيط ومتحمس</p>
      </div>
      <div class="stat">
        <h3>دعم دائم</h3>
        <p class="muted">مدربون متواجدون لمساعدتك</p>
      </div>
    </div>
  </section>












   
  <h2 class="title">شاهد بنفسك ما يمكن تحقيقه معنا</h2>
    <p class="subtitle">قصص نجاح من عملائنا</p>

    <div class="before-after-container">

        <div class="box">
            <span class="label after">بعد</span>
            <img src="photo ayoub2.png" alt="بعد">
        </div>

        <div class="testimonial">
            <h3>أيوب</h3>
            <p>
                خسارة 36 كيلوغراماً و 23% دهون.<br>
                شكراً بزاف للكوتش ديالي.
            </p>
        </div>

        <div class="box">
            <span class="label before">قبل</span>
            <img src="photo ayoub1.png" alt="قبل">
        </div>

    </div>
</section>













  <!-- SERVICES -->
  <section id="services" class="container">
    <h2 class="center">خدماتنا</h2>
    <p class="center muted">برامج تدريبية، خطط تغذية، ومتابعة شخصية</p>

    <div class="services-grid" aria-label="قائمة الخدمات">
      <article class="service-card">
        <img src="tof services1.jpg" alt="تمارين بناء العضلات">
        <div class="body">
          <h4>5 تمارين أساسية لبناء العضلات</h4>
          <div class="actions">
            <a class="btn ghost no-decoration" href="train2.php">تدريب القوة</a>
            <a class="btn primary no-decoration" href="login.php">ابدأ الآن</a>
          </div>
        </div>
      </article>

      <article class="service-card">
        <img src="tof services2.jpg" alt="نظام غذائي">
        <div class="body">
          <h4>الدليل الشامل لنظام غذائي متوازن</h4>
          <div class="actions">
            <a class="btn ghost no-decoration" href="program2.php">تغذية</a>
            <a class="btn primary no-decoration" href="login.php">سجل الآن</a>
          </div>
        </div>
      </article>

      <article class="service-card">
        <img src="tof services3.jpg" alt="تمارين منزلية">
        <div class="body">
          <h4>تمارين منزلية للأشخاص المشغولين</h4>
          <div class="actions">
            <a class="btn ghost no-decoration" href="train1.php">تمارين منزلية</a>
            <a class="btn primary no-decoration" href="login.php">ابدأ رحلتك</a>
          </div>
        </div>
      </article>
    </div>
  </section>










  
<section class="hero">
    <div class="image-box">
        <img src="tof8.jpg" alt="Healthy Food">
    </div>

    <div class="content">
        <h1>ما هو هدفك هذا العام؟</h1>
        <p>مهما كان هدفك أو مستواك، الكوتش سيساعدك على تحقيق أهدافك بشكل أسهل وأسرع. ابدأ اليوم مع الكوتش.</p>
          <a class="btn primary no-decoration" href="login.php"> ابدأ التغيير</a>
    </div>
</section>




<section class="about" id="about-section" aria-labelledby="about-heading">

<div class="wrap">
    <h1 class="title">معلومات عنا</h1>
    <p class="subtitle">في هذا الجزء، يمكنك الوصول بسهولة إلى جميع خدماتنا. ألقي نظرة عليهم واختر ما تريده.</p>

    <section class="about" aria-labelledby="about-heading">
      <div class="text">
        <div class="eyebrow" id="about-heading">تعرف على عبد المنصر</div>
        <p class="lead">مدرب معتمد وخبير في التغذية، بأكثر من 10 سنوات خبرة. يساعد الناس على تحقيق أهدافهم الصحية والرياضية عبر:</p>

        <ul class="list">
          <li>خطط تدريب شخصية</li>
          <li>نصائح غذائية دقيقة</li>
          <li>متابعة مستمرة ودعم تحفيزي</li>
          <li>رافِق عبد المنصر لاكتشاف أفضل نسخة من نفسك.</li>
        </ul>
      </div>

      <div class="media" aria-hidden="true">
        <div class="card">
          <!-- ضع اسم ملف الصورة هنا -->
          <img src="ff1.png" alt="مدرب يبرز عضلاته">
          <div class="play" role="button" aria-label="تشغيل الفيديو">
            <div class="circle">
              <div class="triangle"></div>
            </div>
        

          </div>
        </div>
      </div>
    </section>
  













<section id="contact">
  <div class="container">
    <h2 class="title">تواصل معنا</h2>
    <p class="subtitle">نحن هنا لمساعدتك — اترك لنا رسالة وسنرد عبر الواتساب</p>

    <div class="contact-grid">

      <!-- معلومات المتجر -->
      <div class="contact-card info-card">
        <h3>معلومات المتجر</h3>
        <ul>
          <li><strong>العنوان:</strong> Avenue molay rachid - salé ,83</li>
          <li><strong>الهاتف:</strong> 0716796057</li>
          <li><strong>ساعات العمل:</strong> 00:00 — 11:00</li>
          <li><strong>إنستغرام:</strong> @dajaj_hamoud</li>
        </ul>
      </div>

      <!-- فورم الرسالة -->
      <div class="contact-card form-card">
        <input id="name" type="text" placeholder="اسمك">
        <input id="phone" type="text" placeholder="هاتفك">
        <textarea id="message" placeholder="رسالتك..."></textarea>

        <button onclick="sendToWhatsApp()">أرسل الرسالة</button>
      </div>

    </div>
  </div>
</section>

<script>
function sendToWhatsApp(){
  const name = document.getElementById('name').value.trim();
  const phone = document.getElementById('phone').value.trim();
  const message = document.getElementById('message').value.trim();

  if(!name || !phone || !message){
    alert("المرجو ملء جميع الخانات");
    return;
  }

  const text = 
`✉️ رسالة جديدة من الموقع
👤 الاسم: ${name}
📞 الهاتف: ${phone}
💬 الرسالة: ${message}`;

  const phoneNumber = "212699269157";
  const url = "https://wa.me/" + phoneNumber + "?text=" + encodeURIComponent(text);

  window.open(url, "_blank");
}
</script>

  </div>
</section>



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


</body>
</html>




  <style>
    :root{
      --accent:#f4a007;
      --accent-dark:#f08f00;
      --muted:#777;
      --bg:#fff7f3;
      --card-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }

    *{box-sizing:border-box;margin:0;padding:0}
    html,body{height:100%}
    body{
      font-family: "Cairo", sans-serif;
      background:var(--bg);
      color:#222;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      direction:rtl;
      line-height:1.6;
      
    }

    /* HEADER */
    header{
      position:sticky; top:0; z-index:40;
      background:#fff;
      box-shadow: 0 4px 14px rgba(0,0,0,0.06);
      padding:14px 24px;
      display:flex; align-items:center; justify-content:space-between;
    }
    .logo { display:flex; align-items:center; gap:12px; text-decoration:none; color:var(--accent); font-weight:800; font-size:20px }
    .logo img{width:81px;height:48px;border-radius:8px;object-fit:cover}
    
    nav{display:flex;gap:18px;align-items:center}
    nav a{color:#333;text-decoration:none;font-weight:620}
    
nav a.nav-link::before {
     content: "▼";

  margin-left: 6px;
  color: #333;
  font-size: 16px;
  font-weight: 700;
}
nav ul, nav li {
  list-style: none !important;
  padding: 0;
  margin: 0;
}

.auth-buttons {
    display: flex;
    align-items: center;
    gap: 20px;
}

/* زر تسجيل الدخول */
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







  nav {
    display: flex;
    align-items: center;
    justify-content: center; /* يخلي الروابط وسط */
    gap: 90px;               /* هنا المسافة لي بغيتي */
}
/* كادر أنيق على الروابط العليا */
nav a {
  padding: 8px 14px;
  border-radius: 10px;
  transition: 0.25s ease-in-out;
}

/* تأثير الكادر عند المرور بالفأرة */
nav a:hover {
  background: #fff;                    /* خلفية بيضاء */
  border: 1px solid #e9e9e9;           /* إطار رقيق */
  box-shadow: 0 4px 12px rgba(0,0,0,0.10); /* ظل خفيف */
  color: #ff8c00;                      /* برتقالي ديالك */
}

.hero-buttons {
    margin-top: 20px;
    display: flex;
    justify-content: center;    /* وسط أفقياً */
    gap: 20px;                  /* مسافة بين البوتونات */
}

.btn {
    padding: 10px 22px;
    border-radius: 12px;
    border: 2px solid var(--accent);
    text-decoration: none;
    font-weight: 700;
    transition: 0.25s ease;   /* حركة سلسة */
    display: inline-block;
}

.btn.primary {
    background: var(--accent);
    color: #fff;
}

.btn.primary:hover {
    background: #e69400;      /* لون أغمق شوي */
    transform: translateY(-4px);  /* يطلع فوق قليلاً */
    box-shadow: 0 6px 16px rgba(255, 153, 0, 0.4);
}

.btn.ghost {
    background: #fff;
    color: var(--accent);
}

.btn.ghost:hover {
    background: var(--accent);
    color: #fff;
    transform: translateY(-4px);
    box-shadow: 0 6px 16px rgba(255, 153, 0, 0.4);
}






    

    /* HERO - full cover */
    
    .hero-section{
      position:relative;
      width:100%;
      min-height:78vh;
      display:flex;
      align-items:center;
      justify-content:center;
      overflow:hidden;
    }






    /* use background image on a pseudo-element so content overlays easily */
    .hero-section::before{
      content:"";
      position:absolute; inset:0;
      background-image: url("ff1.png");
      background-size:cover;
   
    filter: none;


      z-index:0;
      transform:translateZ(0);
    }








    /* gradient overlay for readability */
.hero-overlay {
    background-color: transparent !important;
}








    

    .hero-inner{
      position:relative;
      z-index:2;
      width:100%;
      max-width:1200px;
      padding:40px;
      display:flex;
      gap:40px;
      align-items:center;
      justify-content:space-between;
    }

    .hero-text{
      flex:1 1 480px;
      color:#fff;
      text-align:center;
     
    }
    .hero-text h1{
      font-size:55px;
      color:#fff;
      margin-bottom:12px;
      font-weight:900;
      line-height:1.09;
    }
    .hero-text h1 .accent{color:var(--accent)}
    .hero-text p{font-size:22px;color:rgba(255,255,255,0.95);margin-bottom:22px}
    .hero-ctas{display:flex;gap:12px;flex-wrap:wrap}

  
  
    

    /* SECTIONS */
    section{padding:60px 20px}
    .container{max-width:1100px;margin:0 auto}



    /* stats */
    .stats{background:#fff;border-radius:16px;padding:28px;box-shadow:var(--card-shadow);display:flex;gap:14px;justify-content:space-between;align-items:center}
    .stat{flex:1;text-align:center}
    .stat h3{color:var(--accent);font-size:20px;margin-bottom:6px}
    .stat p{color:var(--muted)}



    /* services grid */
    .services-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:22px}
    .service-card{background:#fff;border-radius:14px;overflow:hidden;box-shadow:var(--card-shadow);position:relative}
    .service-card img{width:100%;height:220px;object-fit:cover;display:block}
    .service-card .body{padding:18px;text-align:right}
    .service-card h4{margin-bottom:12px}
    .service-card .actions{display:flex;justify-content:space-between;gap:8px;align-items:center}



    /* about */
    .about-grid{display:flex;gap:26px;align-items:center;flex-wrap:wrap}
    .about-text{flex:1;min-width:320px}
    .about-media{width:420px;min-width:280px;border-radius:14px;overflow:hidden;box-shadow:var(--card-shadow)}



    /* contact */
    .contact-grid{display:flex;gap:20px;flex-wrap:wrap}
    .card{background:#fff;border-radius:14px;padding:20px;box-shadow:var(--card-shadow);}

    /* responsive */
    @media (max-width:1000px){
      .services-grid{grid-template-columns:repeat(2,1fr)}
      .hero-inner{flex-direction:column-reverse;align-items:stretch}
      .hero-card{width:100%;max-width:none}
      .hero-text{text-align:center}
      nav.main-nav{display:none} /* Hide nav on tablets and below */
      .hamburger{display:flex} /* Show hamburger menu */
      .auth-buttons{display:none} /* Hide auth buttons on mobile */
      .subscribe-whatsapp{display:none} /* Hide whatsapp button on header */
    }

    /* Mobile Navigation (Hamburger Menu) */
    .hamburger {
      display: none;
      flex-direction: column;
      justify-content: center;
      gap: 5px;
      cursor: pointer;
      padding: 8px 12px;
      z-index: 1001;
      background: #f4a007;
      border-radius: 8px;
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
    }

    .hamburger span {
      width: 25px;
      height: 3px;
      background: #fff;
      border-radius: 3px;
      transition: 0.3s;
    }

    .hamburger.active span:nth-child(1) {transform: rotate(45deg) translate(5px, 5px);}
    .hamburger.active span:nth-child(2) {opacity: 0;}
    .hamburger.active span:nth-child(3) {transform: rotate(-45deg) translate(7px, -6px);}

    .mobile-nav {
      display: none;
      position: fixed;
      top: 0;
      right: -100%;
      width: 85%;
      max-width: 320px;
      height: 100vh;
      background: #fff;
      z-index: 1000;
      flex-direction: column;
      align-items: flex-start;
      justify-content: flex-start;
      gap: 0;
      padding: 60px 20px 20px;
      box-shadow: -5px 0 25px rgba(0,0,0,0.2);
      transition: 0.4s ease;
      overflow-y: auto;
    }

    .mobile-nav.active {
      right: 0;
      display: flex;
    }

    .mobile-nav a {
      font-size: 18px;
      color: #333;
      text-decoration: none;
      font-weight: 600;
      padding: 15px 20px;
      border-radius: 8px;
      transition: 0.3s;
      width: 100%;
      text-align: right;
      border-bottom: 1px solid #eee;
    }

    .mobile-nav a:hover {
      background: #f4a007;
      color: #fff;
      padding-right: 25px;
    }

    .mobile-nav .login-btn {
      background: #F4A300;
      color: #fff !important;
      display: block;
      text-align: center;
      margin-top: 15px;
    }

    .mobile-nav .subscribe-whatsapp {
      background: #25D366;
      color: #fff !important;
      padding: 15px 20px;
      border-radius: 25px;
      display: flex;
      gap: 10px;
      align-items: center;
      justify-content: center;
      width: 100%;
      margin-top: 15px;
      text-align: center;
    }

    .mobile-nav .subscribe-whatsapp img {
      width: 24px;
      filter: brightness(0) invert(1);
    }

    /* Close button for mobile menu */
    .mobile-close {
      position: absolute;
      top: 15px;
      left: 15px;
      font-size: 36px;
      cursor: pointer;
      color: #333;
      background: none;
      border: none;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      transition: 0.3s;
    }

    .mobile-close:hover {
      background: #f5f5f5;
      color: #f4a007;
    }

    /* Overlay when mobile menu is open */
    .mobile-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100vh;
      background: rgba(0,0,0,0.5);
      z-index: 999;
      opacity: 0;
      transition: 0.4s ease;
    }

    .mobile-overlay.active {
      display: block;
      opacity: 1;
    }
    @media (max-width:640px){
      header{padding:12px}
      .hero-section{min-height:60vh}
      .hero-text h1{font-size:36px}
      .hero-text p{font-size:16px}
      .services-grid{grid-template-columns:1fr}
      .stats{flex-direction:column;gap:12px}
      .about-grid{flex-direction:column-reverse}
      .hero-buttons{flex-direction:column;align-items:center}
      .hero-buttons .btn{width:100%;max-width:250px;text-align:center}
    }

    /* Additional Mobile Responsive Styles */
    @media (max-width:768px) {
      /* Hero Section Mobile */
      .hero-section::before {
        background-position: center center;
      }
      
      .hero-text h1 {
        font-size: 32px;
        line-height: 1.3;
      }
      
      .hero-text p {
        font-size: 16px;
      }
      
      /* Stats Section Mobile */
      .stats {
        flex-direction: column;
        gap: 20px;
        padding: 20px;
      }
      
      .stat {
        width: 100%;
        padding: 15px;
        border-bottom: 1px solid #eee;
      }
      
      .stat:last-child {
        border-bottom: none;
      }
      
      /* Services Grid Mobile */
      .services-grid {
        grid-template-columns: 1fr;
        gap: 15px;
      }
      
      .service-card {
        margin-bottom: 10px;
      }
      
      .service-card img {
        height: 180px;
      }
      
      /* Hero Banner Section Mobile */
      .hero {
        flex-direction: column;
      }
      
      .hero .image-box {
        width: 100%;
      }
      
      .hero .image-box img {
        width: 100%;
        height: 250px;
      }
      
      .hero .content {
        padding: 30px 20px;
        text-align: center;
      }
      
      .hero .content h1 {
        font-size: 28px;
      }
      
      .hero .content p {
        font-size: 16px;
      }
      
      /* About Section Mobile */
      .wrap .about {
        flex-direction: column;
        gap: 30px;
      }
      
      .wrap .text {
        padding: 0;
        text-align: center;
      }
      
      .wrap .eyebrow {
        font-size: 28px;
      }
      
      .wrap .lead {
        font-size: 16px;
      }
      
      .wrap .list {
        text-align: right;
        padding-right: 20px;
      }
      
      .wrap .media {
        width: 100%;
      }
      
      .wrap .card {
        max-width: 100%;
      }
      
      /* Before/After Section Mobile */
      .before-after-container {
        flex-direction: column;
        gap: 20px;
      }
      
      .box {
        width: 100%;
        max-width: 350px;
        margin: 0 auto;
      }
      
      .testimonial {
        width: 100%;
        max-width: 350px;
        margin: 0 auto;
      }
      
      /* Contact Section Mobile */
      .contact-grid {
        grid-template-columns: 1fr;
      }
      
      .contact-card {
        padding: 20px;
      }
      
      .info-card ul li {
        font-size: 14px;
      }
      
      /* Footer Mobile */
      .footer .container {
        grid-template-columns: 1fr;
        gap: 30px;
      }
      
      .footer-col {
        text-align: center;
      }
      
      .footer-about {
        flex-direction: column;
        grid-column: span 1;
        gap: 20px;
      }
      
      .footer-about p {
        width: 100%;
        text-align: center;
      }
      
      .footer-logo {
        margin: 0 auto;
      }
      
      .social {
        grid-column: span 1;
      }
      
      /* Title sizes mobile */
      .title {
        font-size: 24px;
      }
      
      .subtitle {
        font-size: 14px;
        padding: 0 10px;
      }
    }

    /* Extra small devices */
    @media (max-width:480px) {
      .hero-text h1 {
        font-size: 28px;
      }
      
      .hero-buttons {
        gap: 10px;
      }
      
      .btn {
        padding: 12px 20px;
        font-size: 14px;
      }
      
      .service-card .body {
        padding: 15px;
      }
      
      .service-card h4 {
        font-size: 16px;
      }
      
      .testimonial {
        padding: 20px;
      }
      
      .testimonial h3 {
        font-size: 18px;
      }
      
      .testimonial p {
        font-size: 14px;
      }
      
      .label {
        font-size: 14px;
        padding: 5px 15px;
      }
    }

    /* Mobile Navigation (Hamburger Menu) */
    .hamburger {
      display: none;
      flex-direction: column;
      gap: 5px;
      cursor: pointer;
      padding: 10px;
      z-index: 100;
    }

    .hamburger span {
      width: 28px;
      height: 3px;
      background: #333;
      border-radius: 3px;
      transition: 0.3s;
    }

    .hamburger.active span:nth-child(1) {transform: rotate(45deg) translate(5px, 5px);}
    .hamburger.active span:nth-child(2) {opacity: 0;}
    .hamburger.active span:nth-child(3) {transform: rotate(-45deg) translate(7px, -6px);}

    .mobile-nav {
      display: none;
      position: fixed;
      top: 0;
      right: -100%;
      width: 100%;
      height: 100vh;
      background: #fff;
      z-index: 99;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 20px;
      padding: 20px;
      box-shadow: -5px 0 20px rgba(0,0,0,0.1);
      transition: 0.4s ease;
    }

    .mobile-nav.active {
      right: 0;
      display: flex;
    }

    .mobile-nav a {
      font-size: 22px;
      color: #333;
      text-decoration: none;
      font-weight: 600;
      padding: 15px 25px;
      border-radius: 10px;
      transition: 0.3s;
      width: 80%;
      text-align: center;
    }

    .mobile-nav a:hover {
      background: #f4a007;
      color: #fff;
    }

    .mobile-nav .login-btn {
      background: #F4A300;
      color: #fff !important;
      display: inline-block;
    }

    .mobile-nav .subscribe-whatsapp {
      background: #25D366;
      color: #fff !important;
      padding: 12px 30px;
      border-radius: 25px;
      display: inline-flex;
      gap: 10px;
      align-items: center;
    }

    .mobile-nav .subscribe-whatsapp img {
      width: 24px;
      filter: brightness(0) invert(1);
    }

    /* Close button for mobile menu */
    .mobile-close {
      position: absolute;
      top: 20px;
      left: 20px;
      font-size: 32px;
      cursor: pointer;
      color: #333;
      background: none;
      border: none;
    }

    /* small helpers */
    .muted{color:var(--muted)}
    .center{text-align:center}
    a.no-decoration{text-decoration:none;color:inherit}


















    
body {  
    padding: 0px;
    margin: 0;
    font-family: "Cairo", sans-serif;
    background: #fff;
}

.hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fafafa;
    padding: 0;
}

.image-box img {
    width: 550px;
    height: 100%;
    object-fit: cover;
}

.content {
    flex: 1;
    padding: 50px 60px;
}

h1 {
    font-size: 48px;
    color: #f4a007;
    margin-bottom: 20px;
    font-weight: 800;
}

p {
    font-size: 20px;
    color: #444;
    margin-bottom: 35px;
}

.cta {
    background: #f4a007;
    border: none;
    padding: 14px 40px;
    font-size: 20px;
    border-radius: 12px;
    cursor: pointer;
    color: white;
    transition: 0.2s;
}

.cta:hover {
    opacity: 0.85;
}




















.dropdown {
  position: relative;
}

/* الصندوق اللي كيطّيح */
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

/* تأثير الألوان عند المرور */
.dropdown-menu li a:hover {
  color: #fff;
  background: linear-gradient(90deg, #ff8800, #ff5500);
  padding-left: 25px; /* دفع خفيف شهي */
}

/* باش يبان عند المرور */
.dropdown:hover .dropdown-menu {
  display: block;
  transform: translateY(5px);
}



    






/* Titles */
.title {
    font-size: 32px;
    font-weight: bold;
    margin-top: 20px;
    text-align: center;
}

.subtitle {
    color: #888;
    margin-bottom: 40px;
      text-align: center;

}

/* Before / After Layout */
.before-after-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
    flex-wrap: wrap;
}

/* Before / After Boxes */
.box {
    width: 300px;
    position: relative;
}

.box img {
    width: 100%;
    border-radius: 20px;
    object-fit: cover;
}

/* Yellow Labels */
.label {
    position: absolute;
    top: -15px;
    left: 50%;
    transform: translateX(-50%);
    background: #ffb300;
    padding: 6px 20px;
    border-radius: 20px;
    color: white;
    font-size: 16px;
}

.after {
    background: #ffb300;
}

.before {
    background: #ffb300;
}
/* Testimonial */
.testimonial {
    background: #ffb300;
    padding: 30px;
    border-radius: 15px;
    width: 320px;
    color: white;
    text-align: right;
}

.testimonial h3 {
    font-size: 22px;
    margin-bottom: 10px;
}

.testimonial p {
    font-size: 18px;
    line-height: 28px;
}

/* Responsive */
@media(max-width: 900px) {
    .stats-container {
        flex-direction: column;
        gap: 20px;
    }

    .before-after-container {
        flex-direction: column;
    }

    .testimonial {
        width: 100%;
        text-align: center;
    }

    .box {
        width: 85%;
    }
}










/* ma3lomat 3ana*/

 :root{
      --accent: #f6a623; /* برتقالي */
      --text: #111;
      --muted: #8a8a8a;
      --maxw: 1200px;
      --radius: 36px;
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      font-family:"Cairo", system-ui, -apple-system, "Segoe UI", Roboto, Arial;
      color:var(--text);
      background:#fff;
    }

    .wrap{
      max-width:var(--maxw);
      margin:0 auto;
    }

    /* header */
    .title {
      text-align:center;
      font-weight:800;
      font-size:22px;
      margin:6px 0 6px;
      letter-spacing:1px;
    }
    .subtitle{
      text-align:center;
      color:var(--muted);
      max-width:900px;
      margin:0 auto 48px;
      font-size:18px;
      line-height:1.6;
    }

    /* two-column */
    .about {
      display:flex;
      gap:48px;
      align-items:center;
      justify-content:space-between;
      direction:rtl;
    }

    /* left text column */
    .text {
      flex:1 1 48%;
      min-width:280px;
      padding-inline:20px;
    }

    .eyebrow{
      color:var(--accent);
      font-size:42px;
      font-weight:800;
      margin-bottom:18px;
    }

    .lead{
      font-size:20px;
      font-weight:600;
      margin-bottom:22px;
      color:var(--text);
    }

    .list {
      list-style: disc;
      padding-inline-start:30px; /* for RTL shows on left */
      margin:0;
      font-size:20px;
      line-height:2;
    }
    .list li{ margin-bottom:6px; }

    /* right media column */
    .media {
      flex:0 0 50%;
      min-width:320px;
      display:flex;
      justify-content:center;
      align-items:center;
    }

    .card {
      width:100%;
      max-width:680px;
      border-radius:var(--radius);
      overflow:hidden;
      position:relative;
      box-shadow: 0 20px 50px rgba(10,10,10,0.12);
    }
    .card img{
      display:block;
      width:100%;
      height:100%;
      object-fit:cover;
      vertical-align:middle;
    }





    







    /* big circular play button */
    .play {
      position:absolute;
      inset:0;
      display:flex;
      align-items:center;
      justify-content:center;
      pointer-events:none; /* لو بغيت تضيف حدث خليه auto */
    }
    .play .circle{
      width:120px;
      height:120px;
      border-radius:50%;
      background:rgba(255,255,255,0.95);
      display:flex;
      align-items:center;
      justify-content:center;
      box-shadow: 0 10px 30px rgba(0,0,0,0.18);
      pointer-events:auto;
      cursor:pointer;
    }
    .play .triangle{
      width:0;
      height:0;
      border-left:32px solid #111;
      border-top:20px solid transparent;
      border-bottom:20px solid transparent;
      margin-left:6px; /* slight optical shift for RTL */
    }

    /* rounded corners like image */
    .card::after{
      content:"";
      position:absolute;
      inset:0;
      border-radius:var(--radius);
      pointer-events:none;
    }

    /* responsive */
    @media (max-width:1000px){
      .title{ font-size:48px; }
      .eyebrow{ font-size:34px; text-align:center; }
      .about{ flex-direction:column; gap:28px; }
      .text{ order:2; text-align:center; }
      .media{ order:1; }
      .card{ max-width:520px; }
    }

    @media (max-width:430px){
      .title{ font-size:34px; }
      .subtitle{ font-size:15px; }
      .eyebrow{ font-size:26px; }
      .play .circle{ width:88px; height:88px; }
      .play .triangle{ border-left-width:22px; border-top-width:14px; border-bottom-width:14px; }
    }













#contact {
  background: #fdeee6;
  padding: 60px 0;
  direction: rtl;
}

.container {
  width: 90%;
  margin: auto;
  max-width: 1100px;
}

.title {
  text-align: center;
  font-size: 22px;
  font-weight: 800;
  margin-bottom: 10px;
  color: #222;
}

.subtitle {
  text-align: center;
  color: #666;
  margin-bottom: 50px;
}

.contact-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 30px;
}

.contact-card {
  background: #fff;
  padding: 25px;
  border-radius: 18px;
  box-shadow: 0px 4px 14px rgba(0,0,0,0.1);
}

.info-card h3 {
  margin-bottom: 20px;
  font-size: 20px;
}

.info-card ul {
  list-style: none;
  padding: 0;
}

.info-card li {
  margin-bottom: 12px;
  font-size: 15px;
  color: #333;
}

.form-card input,
.form-card textarea {
  width: 100%;
  padding: 12px;
  border-radius: 12px;
  border: 1px solid #ddd;
  margin-bottom: 12px;
  font-size: 15px;
}

.form-card textarea {
  min-height: 120px;
  resize: none;
}

.form-card button {
  background: #ff9800;
  color: #fff;
  padding: 12px 18px;
  border: none;
  border-radius: 12px;
  cursor: pointer;
  font-size: 16px;
  font-weight: bold;
  transition: 0.3s;
}

.form-card button:hover {
  background: #e68900;
}

/* Responsive */
@media(max-width: 850px){
  .contact-grid {
    grid-template-columns: 1fr;
  }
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




</head>



















 

  