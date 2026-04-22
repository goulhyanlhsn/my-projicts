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
    text-align: center;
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
      <a href="contact.html" class="mx-4 text-dark font-weight-bold">اتصل بنا</a>
    </nav>


    <!-- زر جديد على اليسار -->
    <button class="btn btn-primary ml-3" type="button" >تسجيل</button>
  </div>
</header>

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
    <h1 class="mb-3">من هم الحرفيون؟</h1>
          <p style="text-align: center;">      الحرفيون هم أُناسٌ مبدعون ومجتهدون، يضعون مهاراتهم وخبراتهم في خدمة المجتمع. يعملون بجد وإخلاص لتقديم خدمات يدوية دقيقة، ويُسهمون في تحسين حياة الآخرين من خلال أعمالهم المتقنة. سواء كانوا نجّارين، سبّاكين، كهربائيين، أو غيرهم، فإنهم يشكلون العمود الفقري للعديد من جوانب حياتنا اليومية.</p>
    </div>
  </section>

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
              <div class="position-relative">
                <img
                  src="uploads/<?= htmlspecialchars($artisan['image']) ?>"
                  alt="<?= htmlspecialchars($artisan['name']) ?>"
                  class="rounded-circle mb-3"
                  style="width:120px;height:120px;object-fit:cover;"
                />
                <?php if ($artisan['is_online']): ?>
                  <span class="badge badge-success position-absolute">متصل</span>
                <?php else: ?>
                  <span class="badge badge-secondary position-absolute">غير متصل</span>
                <?php endif; ?>
              </div>
              <h5><?= htmlspecialchars($artisan['name']) ?></h5>
              <p class="text-muted">
                <i class="fa-solid fa-wrench me-1"></i>
                <?= htmlspecialchars($artisan['profession']) ?>
              </p>
              <div class="mb-2 text-warning">
                <?php
                // مثال: تقييم الحرفي من 0 إلى 5
                $rating = (int)$artisan['rating'];
                for ($i = 1; $i <= 5; $i++) {
                  if ($i <= $rating) {
                    echo '<i class="fa fa-star"></i>';
                  } else {
                    echo '<i class="fa fa-star-o"></i>';
                  }
                }
                ?>
              </div>
              <a href="tel:<?= htmlspecialchars($artisan['phone']) ?>" class="btn btn-primary btn-sm">احجز الآن</a>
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









<footer class="text-white pt-5 pb-3" style="width: 100%; background: linear-gradient(to right, #003366, #0055cc); margin: 0;" dir="rtl">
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
