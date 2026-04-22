<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>خدمات - Ra7 ti</title>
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

<body class="services-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.php" class="logo d-flex align-items-center me-1">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.png" alt=""> -->
        <h1 class="sitename ">RA7 TI</h1>
      </a>

      <nav id="navmenu" class="navmenu mx-5 " >
        <ul class="mx-5">
          <li><a href="index.php" class="active mx-2">رئيسية<br></a></li>
          <li><a href="about.html" class="mx-2">معلومات عنا</a></li>
          <li><a href="services.html"class="mx-2">خدمات</a></li>
          <li><a href="pricing.php"class="mx-2">سائق المتاح</a></li>
          
          <li><a href="contact.html"class="mx-2">اتصال</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="get-a-quote.php">تسجيل سائق</a>

    </div>
    <style>

img{
  border-radius: 50%;

}

.gradient-custom {
/* fallback for old browsers */
background: #f6d365;

/* Chrome 10-25, Safari 5.1-6 */
background: -webkit-linear-gradient(to right bottom, rgba(246, 211, 101, 1), rgba(253, 160, 133, 1));

/* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
background: linear-gradient(to right bottom, rgba(246, 211, 101, 1), rgba(253, 160, 133, 1))
}
  </style>
  </header>


  <div class="page-title" data-aos="fade" style="background-image: url(assets/img/page-title-bg.jpg);">
      <div class="container position-relative">
        <h1>بطاقة سائق</h1>
        <p>معلومات عن سائق. </p>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">رئيسية</a></li>
            <li class="current">بطاقة سائق</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->
  
  <main class="main" style="margin-top: 100px;">
    
    <section class="vh-100" style="background-color: #f4f5f7; margin-top: -8%;" >
      <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
          <div class="col col-lg-9 mb-4 mb-lg-0 ">
            <?php
            $drivers = [
                1 => [
                    "name" => "Yassine Wardighi",
                    "status" => "متصل",
                    "img" => "assets/img/testimonials/yasin.png",
                    "bio" => "نبذة عن ياسين ورديغي...",
                    "email" => "yassine@example.com",
                    "phone" => "0638839408",
                    "Type de camion" => "شاحنات النقل الخفيف",
                    "Evaluation" => "ممتاز",
                    "recent_project" => "7",
                    "most_viewed_project" => "4"
                ],
                2 => [
                    "name" => "Zakaria Tawfik",
                    "status" => "متصل",
                    "img" => "assets/img/testimonials/ziko.jpeg",
                    "bio" => "نبذة عن زكريا توفيق...",
                    "email" => "zakaria@example.com",
                    "phone" => "07847749483",
                    "Type de camion" => "شاحنات النقل الخفيف",
                    "Evaluation" => "متوسط",
                    "recent_project" => "6",
                    "most_viewed_project" => "1"
                ],
                3 => [
                    "name" => "Fadil Farisi",
                    "status" => "متصل",
                    "img" => "assets/img/testimonials/fadil.jpeg",
                    "bio" => "نبذة عن فضيل فارسي...",
                    "email" => "fadil@example.com",
                    "phone" => "0773663820",
                    "Type de camion" => "شاحنات النقل الخفيف",
                    "Evaluation" => "ممتاز",
                    "recent_project" => "11",
                    "most_viewed_project" => "9"
                ],
                4 => [
                    "name" => "Lhsen Goulhyan",
                    "status" => "متصل",
                    "img" => "assets/img/testimonials/testimonials-6.jpeg",
                    "bio" => "نبذة عن لحسن غوليان...",
                    "email" => "goulhyanlhsn@gmail.com",
                    "phone" => "0617431098",
                    "Type de camion" => "شاحنات النقل الخفيف",
                    "Evaluation" => "ممتاز",
                    "recent_project" => "15",
                    "most_viewed_project" => "6"
                ],
                5 => [
                    "name" => "Med Amine",
                    "status" => "متصل",
                    "img" => "assets/img/testimonials/amine.jpeg",
                    "bio" => "نبذة عن أمين...",
                    "email" => "amine@example.com",
                    "phone" => "0638436490",
                    "Type de camion" => "شاحنات النقل  الثقيل",
                    "Evaluation" => "ممتاز",
                    "recent_project" => "20",
                    "most_viewed_project" => "11"
                ],
                6 => [
                    "name" => "Adam bo3id",
                    "status" => "متصل",
                    "img" => "assets/img/testimonials/adam.jpeg",
                    "bio" => "نبذة عن آدم بعيد...",
                    "email" => "adam@example.com",
                    "phone" => "073553738",
                    "Type de camion" => "شاحنات النقل  الثقيل",
                    "Evaluation" => "متوسط",
                    "recent_project" => "10",
                    "most_viewed_project" => "3"
                ],
                7 => [
                    "name" => "Khalid khanati",
                    "status" => "متصل",
                    "img" => "assets/img/testimonials/khalid.jpeg",
                    "bio" => "نبذة عن خالد خاناتي...",
                    "email" => "khalid@example.com",
                    "phone" => "07635532829",
                    "Type de camion" => "شاحنات النقل  الثقيل",
                    "Evaluation" => "ممتاز",
                    "recent_project" => "5",
                    "most_viewed_project" => "8"
                ],
                8 => [
                    "name" => "Abdlah oumissa",
                    "status" => "متصل",
                    "img" => "assets/img/testimonials/omissa.jpg",
                    "bio" => "نبذة عن عبد الله أوميسة...",
                    "email" => "abdlah@example.com",
                    "phone" => "0774693037",
                    "Type de camion" => "شاحنات النقل المتوسط",
                    "Evaluation" => "متوسط",
                    "recent_project" => "4",
                    "most_viewed_project" => "13"
                ],
            ];
            if (isset($_GET['id']) && array_key_exists($_GET['id'], $drivers)) {
              $driver = $drivers[$_GET['id']];
              echo '
              <div class="card mb-3" style="border-radius: .5rem;">
                <div class="row g-0">
                  <div class="col-md-4 gradient-custom text-center text-white"
                    style="border-top-left-radius: .5rem; border-bottom-left-radius: .5rem;">
                    <img src="' . $driver["img"] . '" alt="' . $driver["name"] . '" class="img-fluid my-5" style="width: 80px;" />
                    <h5>' . $driver["name"] . '</h5>
                    <p class="text-success">' . $driver["status"] . '</p>
                    <i class="far fa-edit mb-5"></i>
                  </div>
                  <div class="col-md-8">
                    <div class="card-body p-4">
                      <h6>المعلومات</h6>
                      <hr class="mt-0 mb-4">
                      <div class="row pt-1">
                        <div class="col-6 mb-3">
                          <h6>البريد الإلكتروني</h6>
                          <p class="text-muted">' . $driver["email"] . '</p>
                        </div>
                        <div class="col-6 mb-3">
                          <h6 class=px-5>الهاتف</h6>
                          <p class="text-muted px-4">' . $driver["phone"] . '</p>
                        </div>
                         <div class="col-6 mb-3">
                          <h6>نوع شاحنة </h6>
                          <p class="text-muted">' . $driver["Type de camion"] . '</p>
                        </div>
                        <div class="col-6 mb-3">
                          <h6 class=px-5>تقييم سائق</h6>
                          <p class="text-muted px-4" style="margin-right: 13%;"> ' . $driver["Evaluation"] . '</p>
                        </div>
                      </div>
                      <h6>العمل</h6>
                      <hr class="mt-0 mb-4">
                      <div class="row pt-1">
                        <div class="col-6 mb-3">
                          <h6>رحلات</h6>
                          <p class="text-muted" style="margin-right: 6%;">' . $driver["recent_project"] . '</p>
                        </div>
                        <div class="col-6 mb-3">
                          <h6>طلبات اليومية </h6>
                          <p class="text-muted" style="margin-right: 6%;">' . $driver["most_viewed_project"] . '</p>
                        </div>
                        
                      </div>
                      <div class="d-flex justify-content-start">
                        <a href="#!"><i class="fab fa-facebook-f fa-lg me-3"></i></a>
                        <a href="#!"><i class="fab fa-twitter fa-lg me-3"></i></a>
                        <a href="#!"><i class="fab fa-instagram fa-lg" style="margin-right: 97%;"></i></a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>';
            } else {
              echo '
              <div class="alert alert-danger" role="alert">
                عذرًا، لم يتم العثور على السائق
              </div>';
            }
            ?>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Bootstrap JS -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
 <footer id="footer" class="footer">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-5 col-md-12 footer-about">
          <a href="index.php" class="logo d-flex align-items-center">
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
            <li><a href="about.html">معلومات عنا</a></li>
            <li><a href="services.html">الخدمات</a></li>
            <li><a href="contact.html">اتصال</a></li>
            
            </ul>
        </div>

        <div class="col-lg-2 col-6 footer-links">
          <h4>خدماتنا</h4>
          <ul>
            <li><a href="#">نقل البضائع</a></li>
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
