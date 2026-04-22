<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>خدمتي</title>
   <link rel="icon" type="image/png" href="/images/maintenance.svg">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <!-- AOS Library -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  <!-- Custom Styles -->
<style>
   
  body {
    font-family: 'Cairo', sans-serif;
    background-color: #f5f7fa;
    color: #333;
    margin: 0;
    padding: 20px 0;
    direction: rtl;
  }

  h1, h2, h3, h4, h5, h6, p, a, button {
    font-family: 'Cairo', sans-serif;
  }

  h2.section-title {
    font-weight: 900;
    font-size: 2.5rem;
    margin-bottom: 40px;
    text-align: center;
    color: #007bff;
  }

  .hero-section {
    background: linear-gradient(to left, #1565c0, #00c9ff);
    color: #fff;
    padding: 100px 0;
  }

  .hero-section h1 {
    font-size: 3rem;
    font-weight: 900;
  }

  .hero-section p {
    font-size: 1.2rem;
    margin: 20px 0;
  }

  .hero-buttons a {
    margin-left: 15px;
    padding: 12px 25px;
    border-radius: 8px;
    font-weight: 700;
    transition: all 0.3s ease-in-out;
  }

  .btn-primary {
    background-color: #ff6d00;
    border: none;
    color: #fff;
  }

  .btn-primary:hover {
    background-color: #e65100;
  }

  .btn-outline-light {
    border: 2px solid #fff;
    color: #fff;
  }

  .btn-outline-light:hover {
    background-color: #fff;
    color: #1565c0;
  }

  /* ... باقي التنسيقات تبقى كما هي، بدون تكرار font-family ... */



    .hero-section p {
      font-size: 1.2rem;
      margin: 20px 0;
    }

    .hero-buttons a {
      margin-left: 15px;
      padding: 12px 25px;
      border-radius: 8px;
      font-weight: 700;
      transition: all 0.3s ease-in-out;
    }

    .btn-primary {
      background-color: #ff6d00;
      border: none;
      color: #fff;
    }

        body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #fff;
      margin: 0;
      padding: 20px 0;
      direction: rtl;
    }

    h2.section-title {
      text-align: center;
      font-weight: bold;
      margin-bottom: 30px;
      color: #007bff; /* لون الموقع الأساسي */
      font-size: 2rem;
    }

    /* صندوق الحرفي */
    #craftsmen-carousel .service-box {
      max-width: 220px;
      margin: 0 auto;
      padding: 12px 10px;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
      text-align: center;
      position: relative;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    #craftsmen-carousel .service-box:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 30px rgba(0, 123, 255, 0.25);
    }

    /* الصورة في الوسط */
    #craftsmen-carousel .service-box img {
      width: 90px;
      height: 90px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid #007bff;
      margin: 0 auto 12px auto;
      display: block;
      position: relative;
      left: 0 !important;
      top: 0 !important;
    }

    /* شارة الحالة */
    #craftsmen-carousel .badge {
      font-size: 0.7rem;
      top: 8px !important;
      left: 8px !important;
      padding: 3px 8px;
      border-radius: 20px;
      position: absolute;
      background-color: #28a745; /* افتراضي متصل أخضر */
      color: white;
    }

    /* شارة غير متصل */
    #craftsmen-carousel .badge.badge-secondary {
      background-color: #6c757d !important; /* رمادي */
    }

    /* اسم الحرفي */
    #craftsmen-carousel h5 {
      font-size: 1.05rem;
      margin-bottom: 6px;
      color: #333;
    }

    /* التخصص */
    #craftsmen-carousel p {
      font-size: 0.85rem;
      color: #555;
      margin-bottom: 6px;
    }

    /* النجوم */
    #craftsmen-carousel .text-warning i.fa-star,
    #craftsmen-carousel .text-warning i.fa-star-half-o,
    #craftsmen-carousel .text-warning i.fa-star-o {
      color: #fbbc04; /* لون النجوم */
      margin: 0 1px;
    }

    /* زر الحجز */
    #craftsmen-carousel .btn-primary {
      padding: 5px 15px;
      font-size: 0.85rem;
      border-radius: 20px;
      margin-top: 8px;
      display: inline-block;
    }

    /* تقليل الفراغ بين البطاقات */
    #craftsmen-carousel .owl-stage {
      display: flex !important;
      gap: 10px;
    }

    #craftsmen-carousel .owl-item {
      margin: 0 !important;
    }

    #craftsmen-carousel .item {
      margin: 0 !important;
    }

    /* فلتر البحث */
    .search-filter {
      max-width: 350px;
      margin: 0 auto 40px auto;
    }

    .search-filter input {
      width: 100%;
      padding: 10px 15px;
      font-size: 1rem;
      border-radius: 50px;
      border: 1px solid #ddd;
      outline: none;
      transition: border-color 0.3s ease;
      text-align: right;
    }

    .search-filter input:focus {
      border-color: #007bff;
    }

    /* زر تسجيل دخول الحرفيين */
    .login-craftsman {
      text-align: center;
      margin-top: 50px;
      font-size: 1rem;
    }

    .login-craftsman a {
      display: inline-block;
      padding: 6px 20px;
      border-radius: 30px;
      border: 1.5px solid #007bff;
      color: #007bff;
      text-decoration: none;
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    .login-craftsman a:hover {
      background-color: #007bff;
      color: white;
    }

    .btn-primary:hover {
      background-color: #e65100;
    }

    .btn-outline-light {
      border: 2px solid #fff;
      color: #fff;
    }

    .btn-outline-light:hover {
      background-color: #fff;
      color: #1565c0;
    }

    .service-box, .client-box {
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0,0,0,0.05);
      transition: 0.3s ease-in-out;
    }

    .service-box:hover {
      transform: translateY(-5px);
    }

    .client-box {
      text-align: center;
    }

    .client-box img {
      border-radius: 50%;
      width: 80px;
      height: 80px;
      object-fit: cover;
    }

  

    .contact-section input,
    .contact-section textarea {
      margin-bottom: 15px;
      border-radius: 6px;
      border: 1px solid #ccc;
      padding: 10px;
      width: 100%;
    }


    .service-box {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  cursor: default;
  }

  .service-box:hover {
    transform: translateY(-8px);
  box-shadow: 0 10px 25px rgba(0, 123, 255, 0.2);
  cursor: pointer;
  }

  .section-title {
  font-family: 'Tajawal', sans-serif;
  }

  /* تحسين الخطوط والهوامش */
  h5 {
  font-family: 'Tajawal', sans-serif;
  }

  p {
  font-family: 'Cairo', sans-serif;
  }


  .transition-hover {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  cursor: default;
  }

  .transition-hover:hover {
  transform: translateY(-8px);
  box-shadow: 0 10px 25px rgba(0, 123, 255, 0.2);
  cursor: pointer;
  }

  .section-title {
  font-family: 'Tajawal', sans-serif;
  }

  /* تحسين الخطوط والهوامش */
  h5 {
  font-family: 'Tajawal', sans-serif;
  }

  p {
  font-family: 'Cairo', sans-serif;
  }

</style>
  
</head>

<body>

  <!-- الهيدر -->
<header class="bg-white shadow-sm py-3">
  <div class="container d-flex justify-content-between align-items-center">
    <a href="/" class="navbar-brand font-weight-bold text-primary" style="font-size: 1.5rem;">
      <i class="fa-solid fa-house-toolbox ml-2"></i> خدمتي
    </a>
    <nav>
      <!-- زيادة المسافات الأفقية بين الروابط بإعطاء margin أكبر -->
      <a href="/" class="mx-4 text-dark font-weight-bold">رئيسية</a>
      <a href="/about.html" class="mx-4 text-dark font-weight-bold">الخدمات</a>
      <a href="/artisans.php" class="mx-4 text-dark font-weight-bold">الحرفيون</a>
      <a href="/contact.html" class="mx-4 text-dark font-weight-bold">اتصل بنا</a>
    </nav>


    <!-- زر


  الحرفيون هم أُناسٌ مبدعون ومجتهدون، يضعون مهاراتهم وخبراتهم في خدمة المجتمع. يعملون بجد وإخلاص لتقديم خدمات يدوية دقيقة، ويُسهمون في تحسين حياة الآخرين من خلال أعمالهم المتقنة. سواء كانوا نجّارين، سبّاكين، كهربائيين، أو غيرهم، فإنهم يشكلون العمود الفقري للعديد من جوانب حياتنا اليومي .
  جديد على اليسار -->
    <button href="/register.html" class="btn btn-primary ml-3" type="button">تسجيل</button>
  </div>
</header>


<section class="hero-section text-right" style="background: linear-gradient(135deg, #1e3c72, #2a5298); color: white; padding: 60px 0;">
  <div class="container">
    <div class="row align-items-center">
      <!-- القسم الأيسر: بديل الصورة -->
      <!-- القسم الأيسر: بديل الصورة -->
  <div class="col-md-6 order-md-2" data-aos="fade-left" style="background: rgba(255 255 255 / 0.1); padding: 30px; border-radius: 15px;">
  
  <!-- صورة خدمتي -->
  <div style="margin-bottom: 25px; border-radius: 15px; overflow: hidden; box-shadow: 0 8px 15px rgba(0,0,0,0.3);">
    <img src="images/khedamt.png" alt="خدماتي" style="width: 100%; border-radius: 15px;">
  </div>

  <!-- 3 نقاط قوة مختصرة -->
  <ul style="list-style: none; padding: 0; font-size: 1.1rem;">
    <li>✔️ فنيون محترفون ومرخصون</li>
    <li>✔️ استجابة سريعة وفعالة</li>
    <li>✔️ ضمان جودة العمل</li>
  </ul>
  </div>



      <!-- القسم الأيمن: العنوان والأزرار -->
      <div class="col-md-6 order-md-1" data-aos="fade-right">
       <h1 style="font-weight: 700; font-size: 2.5rem; margin-bottom: 1rem; color: #ffffff;">
        <span style="color: #fbbc04;">نخدمو بالنية، </span> ونخليو دارك فـأبهى صورة
      </h1>

  <p style="font-size: 1.1rem; color: #c9c9c9; max-width: 550px; line-height: 1.7;">
  خدمات صيانة منزلية سريعة وموثوقة، يقدّمها فنيّون محترفون بكفاءة عالية وبروح المسؤولية، لأن راحتك فوق كل اعتبار.
  </p>


        <div class="hero-buttons mb-4">
          <a href="/register.html" class="btn btn-primary" style="padding: 12px 30px; font-size: 1.1rem; margin-right: 15px;">
            <i class="fa fa-user-plus"></i> تسجيل الحرفيين
          </a>
          <a href="#dav" class="btn btn-outline-light" style="padding: 12px 30px; font-size: 1.1rem;">
            <i class="fa fa-search"></i> البحث عن الحرفيين
          </a>
        </div>

  
      </div>
    </div>
  </div>
</section>


 <section class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title text-primary mb-5" data-aos="fade-up" style="font-weight: 700; font-size: 2.2rem;">لماذا تختارنا؟</h2>
    <div class="row text-center">
      <div class="col-md-4 mb-4" data-aos="zoom-in">
        <div class="p-4 bg-white rounded-lg shadow-lg h-100 transition-hover">
          <div class="mb-3 text-primary">
            <i class="fa-solid fa-award fa-3x"></i>
          </div>
          <h5 class="text-primary font-weight-bold mb-3">جودة معتمدة</h5>
          <p class="text-muted" style="font-size: 0.95rem;">نعتمد على أفضل الأدوات والمواد لضمان الجودة في كل خدمة نقدمها لك.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="150">
        <div class="p-4 bg-white rounded-lg shadow-lg h-100 transition-hover">
          <div class="mb-3 text-success">
            <i class="fa-solid fa-clock fa-3x"></i>
          </div>
          <h5 class="text-success font-weight-bold mb-3">سرعة الاستجابة</h5>
          <p class="text-muted" style="font-size: 0.95rem;">فريقنا جاهز للتنقل وتلبية طلبك في أسرع وقت ممكن على مدار الساعة.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="300">
        <div class="p-4 bg-white rounded-lg shadow-lg h-100 transition-hover">
          <div class="mb-3 text-warning">
            <i class="fa-solid fa-thumbs-up fa-3x"></i>
          </div>
          <h5 class="text-warning font-weight-bold mb-3">رضا العملاء</h5>
          <p class="text-muted" style="font-size: 0.95rem;">تقييماتنا العالية هي دليل على رضا عملائنا وثقتهم بخدماتنا.</p>
        </div>
      </div>
    </div>
  </div>
</section>


    <!--  الحرفيين -->

 
<?php
include_once 'db.php';
?>
<section class="py-5 bg-white">
  <div class="container" id="dav">
    <h2 class="section-title" data-aos="fade-up">الحرفيون المتصلون الآن</h2>

   

    <!-- سلايدر الحرفيين -->
    <div class="position-relative" data-aos="fade-up" data-aos-delay="200">
      <div class="owl-carousel owl-theme" id="craftsmen-carousel">
      <?php foreach ($artisans as $artisan): ?>
  <div class="item">
    <div class="service-box text-center">

      <!-- صورة + شارة متصل -->
      <div class="position-relative d-inline-block">
        
       <img
          src="<?= htmlspecialchars($artisan['image']) ?>"
          alt="<?= htmlspecialchars($artisan['name']) ?>"
          class="rounded-circle mb-3"
          style="width:120px;height:120px;object-fit:cover;"
        >

        <span class="badge position-absolute <?= $artisan['is_online'] ? 'badge-success' : 'badge-secondary' ?>"
              style="top:6px;left:6px;font-size:.75rem">
          <?= $artisan['is_online'] ? 'متصل' : 'غير متصل' ?>
        </span>
      </div>

      <!-- الاسم والمهنة -->
      <h5 class="mt-2"><?= htmlspecialchars($artisan['name']) ?></h5>
      <p class="text-muted mb-1">
        <i class="fa-solid fa-wrench ms-1"></i>
        <?= htmlspecialchars($artisan['profession']) ?>
      </p>

      <!-- التقييم بالنجوم -->
      <div class="text-warning mb-2" style="letter-spacing:.1rem">
        <?php
        $rating = max(0, min(5, (int)$artisan['rating']));
        for ($i = 1; $i <= 5; $i++) {
          echo $i <= $rating
               ? '<i class="fa fa-star"></i>'
               : '<i class="fa fa-star-o"></i>';
        }
        ?>
      </div>

      <!-- زر الاتصال -->
      <a href="tel:<?= htmlspecialchars($artisan['phone']) ?>"
         class="btn btn-primary btn-sm">
        احجز الآن
      </a>
    </div>
  </div>
  <?php endforeach; ?>

      </div>
    </div>

    <!-- زر تسجيل دخول الحرفيين -->
    <div class="login-craftsman" data-aos="zoom-in">
      <p>
        هل أنت حرفي؟ 
        <a href="#" class="btn btn-outline-primary btn-sm">سجّل دخولك هنا</a>
      </p>
    </div>
  </div>
</section>

<!-- لا تنسى تضمين السكربتات كما في كودك -->

  <!-- jQuery -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>

  <!-- Owl Carousel JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

  <script>
    $(document).ready(function () {
      $("#craftsmen-carousel").owlCarousel({
        loop: false,
        margin: 10,
        nav: true,
        dots: false,
        responsive: {
          0: { items: 1 },
          576: { items: 2 },
          768: { items: 3 },
          992: { items: 4 },
          1200: { items: 5 },
        },
        navText: [
          '<i class="fa fa-chevron-right"style="background-color: #ff6d00;border-radius: 19px;width: 30px;height: 25px;padding: 4px 0;margin: 1;"></i>',
          '<i class="fa fa-chevron-left"style="background-color: #ff6d00;border-radius: 19px;width: 30px;height: 25px;padding: 4px 0;margin: 1;"></i>',
        ],
        rtl: true, // لأن اللغة عربية
      });
    });
  </script>

<!-- end -->
  
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title text-primary mb-5" data-aos="fade-up" style="font-weight: 700; font-size: 2.2rem;">خدماتنا</h2>
    <div class="row">
      <div class="col-md-4 mb-4" data-aos="zoom-in">
        <div class="service-box text-center p-4 bg-white rounded-lg shadow-lg h-100 transition-hover">
          <div class="mb-3 text-primary">
            <i class="fa-solid fa-plug-circle-bolt fa-3x"></i>
          </div>
          <h5 class="text-primary font-weight-bold mb-3">الخدمات الكهربائية</h5>
          <p class="text-muted" style="font-size: 0.95rem;">نقدم صيانة وتركيب وتحديث الأنظمة الكهربائية للمنازل والمكاتب بكفاءة عالية.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="150">
        <div class="service-box text-center p-4 bg-white rounded-lg shadow-lg h-100 transition-hover">
          <div class="mb-3 text-success">
            <i class="fa-solid fa-screwdriver-wrench fa-3x"></i>
          </div>
          <h5 class="text-success font-weight-bold mb-3">أعمال السباكة</h5>
          <p class="text-muted" style="font-size: 0.95rem;">تشخيص التسريبات، صيانة المواسير، وتركيب الأدوات الصحية باحترافية كاملة.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="300">
        <div class="service-box text-center p-4 bg-white rounded-lg shadow-lg h-100 transition-hover">
          <div class="mb-3 text-warning">
            <i class="fa-solid fa-paint-roller fa-3x"></i>
          </div>
          <h5 class="text-warning font-weight-bold mb-3">الدهانات والتجديد</h5>
          <p class="text-muted" style="font-size: 0.95rem;">خدمة دهان داخلية وخارجية وتشطيبات جمالية تضيف لمسة فنية على المساحات.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="zoom-in">
        <div class="service-box text-center p-4 bg-white rounded-lg shadow-lg h-100 transition-hover">
          <div class="mb-3 text-danger">
            <i class="fa-solid fa-hammer fa-3x"></i>
          </div>
          <h5 class="text-danger font-weight-bold mb-3">النجارة العامة</h5>
          <p class="text-muted" style="font-size: 0.95rem;">تركيب الأبواب والنوافذ، وتصليح الأثاث الخشبي وصناعة خزائن مخصصة.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="150">
        <div class="service-box text-center p-4 bg-white rounded-lg shadow-lg h-100 transition-hover">
          <div class="mb-3 text-info">
            <i class="fa-solid fa-broom fa-3x"></i>
          </div>
          <h5 class="text-info font-weight-bold mb-3">تنظيف احترافي</h5>
          <p class="text-muted" style="font-size: 0.95rem;">تنظيف شامل للبيوت والمكاتب باستخدام معدات متطورة وآمنة.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="300">
        <div class="service-box text-center p-4 bg-white rounded-lg shadow-lg h-100 transition-hover">
          <div class="mb-3 text-secondary">
            <i class="fa-solid fa-shield-halved fa-3x"></i>
          </div>
          <h5 class="text-secondary font-weight-bold mb-3">الحماية والأمان</h5>
          <p class="text-muted" style="font-size: 0.95rem;">تركيب كاميرات مراقبة، أنظمة إنذار، وقفل ذكي لحماية ممتلكاتك.</p>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- يتبع باقي الصفحة -->

  

  <section class="py-5">
    <div class="container">
      <h2 class="section-title" data-aos="fade-up">آراء العملاء</h2>
      <div class="row">
        <div class="col-md-6 col-lg-3 mb-4" data-aos="flip-left">
          <div class="client-box p-4">
            <img src="images/client-1.jpg" alt="">
            <h6 class="mt-3">أبو تريكة</h6>
            <p>خدمة رائعة واحترافية عالية. شكراً لفريق شركة انكور التطويرية!</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4" data-aos="flip-left" data-aos-delay="200">
          <div class="client-box p-4">
            <img src="images/client-2.jpg" alt="">
            <h6 class="mt-3">سيد قشطة</h6>
            <p>سريعون في الحضور والتعامل ممتاز. أنصح بالتجربة.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4" data-aos="flip-left" data-aos-delay="400">
          <div class="client-box p-4">
            <img src="images/client-1.jpg" alt="">
            <h6 class="mt-3">كريستيانو</h6>
            <p>الأسعار ممتازة مقارنة بجودة الخدمة المقدمة. كل التوفيق!</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4" data-aos="flip-left" data-aos-delay="600">
          <div class="client-box p-4">
            <img src="images/client-2.jpg" alt="">
            <h6 class="mt-3">عيد سعيد</h6>
            <p>فريق متعاون جداً وأنصح الجميع بالتعامل معهم.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

 


  <!-- قسم الأسئلة الشائعة + AI -->
<section class="py-5 bg-white">
  <div class="container">
    <h2 class="section-title" data-aos="fade-up">الأسئلة الشائعة</h2>
    <div class="accordion" id="faqAccordion" data-aos="fade-up">
      <div class="card mb-3">
        <div class="card-header" id="q1">
          <h5 class="mb-0">
            <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#a1" aria-expanded="true" aria-controls="a1">
              كيف يمكنني حجز خدمة صيانة؟
            </button>
          </h5>
        </div>
        <div id="a1" class="collapse show" aria-labelledby="q1" data-parent="#faqAccordion">
          <div class="card-body">
            يمكنك الدخول إلى صفحة الخدمات واختيار الخدمة المطلوبة، ثم تعبئة النموذج وسيتم التواصل معك مباشرة.
          </div>
        </div>
      </div>
      <div class="card mb-3">
        <div class="card-header" id="q2">
          <h5 class="mb-0">
            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#a2" aria-expanded="false" aria-controls="a2">
              هل أستطيع تقييم الحرفي بعد انتهاء الخدمة؟
            </button>
          </h5>
        </div>
        <div id="a2" class="collapse" aria-labelledby="q2" data-parent="#faqAccordion">
          <div class="card-body">
            نعم، بعد انتهاء الخدمة ستصلك رسالة لتقييم الحرفي ومشاركة تجربتك.
          </div>
        </div>
      </div>
      <div class="card mb-3">
        <div class="card-header" id="q3">
          <h5 class="mb-0">
            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#a3" aria-expanded="false" aria-controls="a3">
              ما وسائل الدفع المتاحة؟
            </button>
          </h5>
        </div>
        <div id="a3" class="collapse" aria-labelledby="q3" data-parent="#faqAccordion">
          <div class="card-body">
            يمكنك الدفع نقدًا أو عبر التحويل البنكي أو المحافظ الرقمية المعتمدة.
          </div>
        </div>
      </div>
  </div>
</section>
   

 
<footer class="text-white pt-5 pb-3"   style="width: 100%; background: linear-gradient(to right, #003366, #0055cc); margin: 0;" dir="rtl">
  <div class="container-fluid px-0"> <!-- حذف الحشوة الجانبية هنا -->
    <div class="row text-center text-md-start px-5"> <!-- أضفت الحشوة هنا بدلًا من container-fluid -->
      
      <!-- عن خدمتي -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">عن خدمتي</h5>
        <p>
          "خدمتي" منصة تساعدك في العثور على فنيين محترفين لخدماتك المنزلية بكفاءة وسرعة. راحتك وأمانك أولويتنا.
        </p>
      </div>

      <!-- روابط مهمة -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">روابط مهمة</h5>
        <ul class="list-unstyled">
          <li><a href="#" class="text-white text-decoration-none d-block mb-2">الرئيسية</a></li>
          <li><a href="#" class="text-white text-decoration-none d-block mb-2">الخدمات</a></li>
          <li><a href="#" class="text-white text-decoration-none d-block mb-2">الحرفيون</a></li>
          <li><a href="#" class="text-white text-decoration-none d-block mb-2">اتصل بنا</a></li>
        </ul>
      </div>

      <!-- تواصل معنا -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold mb-3">تواصل معنا</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><i class="bi bi-telephone-fill me-2"></i> +212 600 000 000</li>
          <li class="mb-2"><i class="bi bi-envelope-fill me-2"></i> contact@khidmati.ma</li>
          <li class="mb-2"><i class="bi bi-geo-alt-fill me-2"></i> المغرب، الدار البيضاء</li>
        </ul>
        <!-- أيقونات التواصل -->
        <div class="mt-3">
          <a href="#" class="text-white fs-5 me-3"><i class="bi bi-facebook"></i></a>
          <a href="#" class="text-white fs-5 me-3"><i class="bi bi-instagram"></i></a>
          <a href="#" class="text-white fs-5 me-3"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>
    </div>

    <hr class="border-light" />

    <div class="text-center mt-3 px-5"> <!-- أضفت الحشوة هنا أيضًا -->
      <p class="mb-0">&copy; 2025 خدمتي - جميع الحقوق محفوظة</p>
    </div>
  </div>
</footer>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>
    AOS.init({ duration: 1000 });
    document.getElementById("year").textContent = new Date().getFullYear();
  </script>
  <!-- Owl Carousel CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"/>
  
  <!-- Owl Carousel JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#craftsmen-carousel').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        rtl: true,
        navText: ["<i class='fa fa-chevron-right'></i>", "<i class='fa fa-chevron-left'></i>"],
        responsive: {
          0: { items: 1 },
          600: { items: 2 },
          1000: { items: 3 }
        }
      });
    });


    
  </script>
  
</body>

</html>
