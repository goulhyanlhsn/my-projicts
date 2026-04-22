

<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>تسجيل سائق- Ra7 ti</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/r.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Logis
  * Template URL: https://bootstrapmade.com/logis-bootstrap-logistics-website-template/
  * Updated: Jun 06 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="about-page">

<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.php" class="logo d-flex align-items-center me-1">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.png" alt=""> -->
        <h1 class="sitename">RA7 TI</h1>
      </a>

      <nav id="navmenu" class="navmenu mx-5 ">
        <ul class="mx-5">
          <li><a href="index.php" class="active mx-2">رئيسية<br></a></li>
          <li><a href="about.html" class="mx-2">معلومات عنا</a></li>
          <li><a href="services.html" class="mx-2">خدمات</a></li>
          <li><a href="pricing.html" class="mx-2">سائق المتاح</a></li>
          <li><a href="contact.html" class="mx-2">اتصال</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="get-a-quote.php">تسجيل سائق</a>

    </div>
  </header>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title position-relative" data-aos="fade" style="background-image: url(assets/img/page-title-bg.jpg);">
      <div class="container position-relative">
        <h1>تسجيل سائق</h1>
        <p>مرحباً بك أيها السائق! سعداء بانضمامك إلينا نتمنى لك تجربة قيادة آمنة وممتعة.</p>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">رئيسية</a></li>
            <li class="current">تسجيل سائق</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Get A Quote Section -->
    <section id="get-a-quote" class="get-a-quote section">

      <div class="container">

        <div class="row g-0" data-aos="fade-up" data-aos-delay="100">

          <div class="col-lg-5 quote-bg" style="background-image: url(assets/img/quote-bg.jpg);"></div>

          <div class="col-lg-7" data-aos="fade-up" data-aos-delay="200">
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="php-email-form">
              <h3 >تسجيل سائق</h3>

              <div class="form-group">
                <label for="identity_card">بطاقة الهوية</label>
                <input type="text" name="identity_card" class="form-control" id="identity_card" required>
              </div>

              <div class="form-group">
                <label for="driver_license">رخصة القيادة</label>
                <input type="text" name="driver_license" class="form-control" id="driver_license" required>
              </div>

              <div class="form-group">
                <label for="insurance_certificate">شهادة التأمين</label>
                <input type="text" name="insurance_certificate" class="form-control" id="insurance_certificate" required>
              </div>

              <div class="form-group">
                <label for="car_ownership">إثبات ملكية السيارة</label>
                <input type="text" name="car_ownership" class="form-control" id="car_ownership" required>
              </div>

              <div class="form-group">
                <label for="driver_name">اسم السائق</label>
                <input type="text" name="driver_name" class="form-control" id="driver_name" required>
              </div>

              <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" id="email" required>
              </div>

              <div class="form-group">
                <label for="phone">رقم الهاتف</label>
                <input type="text" name="phone" class="form-control" id="phone" required>
              </div>

              <div class="form-group">
                <div class="loading">جارٍ التحميل</div>
                <div class="error-message"></div>
                <div class="sent-message">تم إرسال طلبك بنجاح. شكرًا لك!</div>

                <button type="submit" style="margin-right: 43%;margin-top: 4%;">إرسال</button>
              </div>

            </form>
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
              // البيانات المدخلة من المستخدم
              $identity_card = $_POST['identity_card'];
              $driver_license = $_POST['driver_license'];
              $insurance_certificate = $_POST['insurance_certificate'];
              $car_ownership = $_POST['car_ownership'];
              $driver_name = $_POST['driver_name'];
              $email = $_POST['email'];
              $phone = $_POST['phone'];

              // تأكيد صحة البريد الإلكتروني
              if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo "<p class='text-danger'>البريد الإلكتروني غير صالح</p>";
                exit;
              }

              // اتصال بقاعدة البيانات وإدراج البيانات
              $servername = "localhost";
              $username = "root";
              $password = "";
              $dbname = "honda";

              try {
                $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $sql = "INSERT INTO sign_in (identity_card, driver_license, insurance_certificate, car_ownership, driver_name, email, phone)
                VALUES ('$identity_card', '$driver_license', '$insurance_certificate', '$car_ownership', '$driver_name', '$email', '$phone')";

                $conn->exec($sql);
                echo "<p class='text-success'>تم إدخال بيانات السائق بنجاح</p>";
              } catch (PDOException $e) {
                echo "<p class='text-danger'>خطأ في الإدخال: " . $e->getMessage() . "</p>";
              }

              $conn = null;
            }
            ?>
          </div>
        </div>
      </div>
    </section><!-- /Get A Quote Section -->
  </main>

  <footer id="footer" class="footer">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-5 col-md-12 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="sitename">Ra7 ti</span>
          </a>
          <p>في شركتنا، نحرص على جمع ملاحظات وتقييمات العملاء بطرق متنوعة لضمان تحسين مستمر لجودة خدماتنا. نؤمن بأن رأي العميل هو البوصلة التي توجهنا نحو الأفضل، ولهذا نولي اهتمامًا كبيرًا لتجميع وتحليل تقييماتهم.</p>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-6 footer-links">
          <h4>روابط مفيدة</h4>
          <ul>
            <li><a href="#">الصفحة الرئيسية</a></li>
            <li><a href="#">معلومات عنا</a></li>
            <li><a href="#">الخدمات</a></li>
            <li><a href="#">شروط الخدمة</a></li>
            <li><a href="#">سياسة الخصوصية</a></li>
            </ul>
        </div>

        <div class="col-lg-2 col-6 footer-links">
          <h4>خدماتنا</h4>
          <ul>
            <li><a href="#">النقل البري</a></li>
            <li><a href="#">التخزين</a></li>
            <li><a href="#">المرونة والسرعة</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
          <h4>اتصل بنا</h4>
          <p>Rabat-Sale</p>
          <p>353J+G3H، شارع تاغزوت، سلا</p>
       
          <p class="mt-4"><strong>Phone:</strong> <span>+212 617431098</span></p>
          <p><strong>Email:</strong> <span>Goulhyanlhsn@gmail.com</span></p>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Logis</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>