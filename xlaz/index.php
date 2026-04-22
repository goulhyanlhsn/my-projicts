<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>XLAZ — مسمن</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <style>
    :root {
      --bg: #ffffff;
      --accent: #fd9900;
      --muted: #6b7a7f;
      --card: #f6f6f7;
      --dark: #2f3b3d;
      --radius: 18px;
    }

    html, body {
      height: 100%;
      background: var(--bg);
      font-family: "Tajawal", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      color: var(--dark);
      -webkit-font-smoothing: antialiased;
    }

    /* Hero Section */
    .hero {
      margin: 14px 16px;
      border-radius: 20px;
      overflow: hidden;
      background: linear-gradient(90deg, #fd9900 0%, #fd9900 100%);
      min-height: 140px;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .hero img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      display: block;
    }

    .hero .ct {
      position: absolute;
      left: 47%;
      transform: translateX(-50%);
      bottom: 52px;
      background: #fd9900;
      color: var(--bg);
      padding: 6px 12px;
      border-radius: 24px;
      font-weight: 600;
      font-size: 8px;
      box-shadow: 0 6px 18px rgba(240, 120, 32, 0.08);
      cursor: pointer;
      border: none;
      text-decoration: none;
    }

    /* Social Icons */
    .social-row {
      gap: 14px;
      margin: 18px;
      display: flex;
      justify-content: center;
    }

    .social-btn {
      width: 56px;
      height: 56px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: 2px solid #e9e9e9;
      background: white;
      font-size: 20px;
      cursor: pointer;
    }

    /* Info Card */
    .info-card {
      position: relative;
      margin: 22px 16px;
      border-radius: 40px;
      padding: 36px 32px;
      background: #405357;
      color: #eaf1f2;
      overflow: visible;
      min-height: 180px;
    }

    .info-left {
      max-width: 62%;
      padding-right: 8px;
      box-sizing: border-box;
    }

    .brand-title {
      margin: 0 0 8px 0;
      font-weight: 800;
      font-size: 36px;
      letter-spacing: 2px;
      color: #fff;
    }

    .brand-title .accent {
      color: var(--accent);
    }

    .info-left .desc {
      margin: 6px 0 18px 0;
      font-size: 18px;
      line-height: 1.7;
      opacity: 0.95;
    }

    .info-left .info-ct {
      display: inline-block;
      background: var(--accent);
      color: #fff;
      padding: 10px 20px;
      border-radius: 32px;
      font-weight: 700;
      text-decoration: none;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
      margin-top: -7px;
      margin-right: 28px;
    }

    .info-img {
      position: absolute;
      right: 32px;
      top: 18px;
      width: 260px;
      height: 220px;
      pointer-events: none;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .info-img .circles {
      position: absolute;
      right: 0;
      top: 12%;
      width: 220px;
      height: 220px;
      border-radius: 50%;
      background: radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.02) 0%, rgba(255, 255, 255, 0.00) 45%, rgba(255, 255, 255, 0.03) 46%);
      box-shadow: 0 0 0 18px rgba(255, 255, 255, 0.01) inset, 0 0 0 36px rgba(255, 255, 255, 0.008) inset;
      z-index: 1;
    }

    .info-img img {
      width: 220px;
      height: auto;
      max-height: 220px;
      object-fit: contain;
      z-index: 2;
      transform: translateX(12px) rotate(4deg);
      filter: drop-shadow(0 18px 30px rgba(0, 0, 0, 0.25));
      border-radius: 20px;
    }

    /* Section Title */
    .section-title {
      text-align: center;
      margin: 40px 20px;
    }

    .section-title h4 {
      font-size: 28px;
      color: var(--accent);
      margin: 0;
    }

    .section-title p {
      color: #777;
      margin: 8px 0 0;
    }

    /* Filters */
    .filters {
      display: flex;
      gap: 12px;
      justify-content: center;
      margin-bottom: 24px;
      gap:8px;
      cursor: pointer;
    }
    .pill.active{
      background:#f7b500;
      color:#000;
    }

    /* ---------- products row (horizontal scroll on mobile) ---------- */
    .products{
      padding:12px 18px 36px;
      display:flex;
      gap:16px;
      overflow-x:auto;
      scroll-behavior:smooth;
    }
    .product{
      min-width:200px;
      background:#fff;
      border-radius:18px;
      overflow:hidden;
      box-shadow:0 12px 30px rgba(16,24,40,0.04);
    }
    .product .img{
      height:180px;
      object-fit:cover;
      background:#eee;
      display:block;
      width:100%;
    }
    .product .body{
      padding:12px;
      text-align:right;
    }
    .product .title{ font-weight:800; color:var(--accent); margin-bottom:6px; font-size:15px; }
    .product .price-row{ display:flex; justify-content:space-between; align-items:center; gap:8px; margin-top:8px; }
    .price{ font-weight:800; font-size:18px; }

    /* ---------- info footer section with illustration ---------- */
    .explain{
      margin:28px 18px;
      padding:18px;
      border-radius:18px;
      background:linear-gradient(90deg,#fff 0%, #fff 100%);
      display:flex;
      gap:18px;
      align-items:center;
      justify-content:space-between;
    }
    .explain p{ margin:0; color:var(--muted); font-size:14px; line-height:1.5; }
    .explain .illu{
      width:100px;
      height:100px;
      border-radius:100%;
      display:flex;
      align-items:center;
      justify-content:center;
      background:linear-gradient(180deg, rgba(247,181,0,0.12), rgba(247,181,0,0.06));
    }

    /* ---------- footer (big orange block in design) ---------- */
    .big-footer{
      margin-top:30px;
      background: linear-gradient(180deg,var(--accent) 0%, #fd9900 100%);
      color: #fff;
      padding:36px 18px;
      border-radius:22px 22px 0 0;
      text-align:center;
    }
    .big-footer h3{ margin-bottom:6px; font-weight:800; font-size:24px; }
    .big-footer p{ margin:4px 0; opacity:0.95; }
    .big-footer .contact-row{ margin-top:12px; display:flex; gap:12px; align-items:center; justify-content:center; flex-wrap:wrap; }

    /* ---------- Responsive for desktop: grid layout ---------- */
    @media(min-width:992px){
      .hero{ margin:24px 56px; height:260px; min-height:180px; border-radius:26px; }
      .social-row{ justify-content:flex-start; margin-left:56px; margin-right:56px; }
      .info-card{ margin:24px 56px; display:flex; align-items:center; padding:22px 28px; }
      .products{ padding:18px 56px 80px; display:grid; grid-template-columns:repeat(3, 1fr); gap:24px; overflow:visible; }
      .product{ min-width:unset; }
      .explain{ margin:28px 56px; }
      .section-title{ text-align:center; margin-top:36px; }
      /* desktop header extra nav */
      header{
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:18px 56px;
      }
      .desktop-nav a{
        color:var(--dark);
        text-decoration:none;
        font-weight:700;
      }
    }

    /* small fixes */
    .hide-scrollbar::-webkit-scrollbar{ display:none; }
    .hide-scrollbar{ -ms-overflow-style:none; scrollbar-width:none; }

    /* tiny icon style */
    .icon-circle{
      border-radius:50%;
      width:38px;
      height:38px;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      border:2px solid rgba(0,0,0,0.06);
      background:white;
      cursor: pointer;
    }

    /* --- Updated styles for the precise info-card --- */
  .info-card{
  position:relative;
  margin:22px 16px;
  border-radius:40px;          /* large radius like screenshot */
  padding:36px 32px;
  background:#405357;          /* dark teal */
  color:#eaf1f2;
  overflow:visible;            /* let the image overflow */
  min-height:180px;
  display:block;
}

/* left text column */
  .info-left{
  max-width:62%;
  padding-right:8px;           /* give a little space (RTL) */
  box-sizing:border-box;
}
.brand-title{
  margin:0 0 8px 0;
  font-weight:800;
  font-size:36px;              /* large logo text */
  letter-spacing:2px;
  color:#fff;
}
.brand-title .accent{ color:var(--accent); }

/* description text — slightly larger, comfortable line-height like image */
.info-left .desc{
  margin:6px 0 18px 0;
  font-size:18px;
  line-height:1.7;
  opacity:0.95;
}

/* ct centered under paragraph (but aligned visually in left area) */
.info-left .info-ct{
  display:inline-block;
  background:var(--accent);
  color:#fff;
  padding:10px 20px;
  border-radius:32px;
  font-weight:700;
  text-decoration:none;
  box-shadow:0 8px 20px rgba(0,0,0,0.12);
  margin-top: -7px;
  margin-right: 28px;
}

/* right side image container (absolutely positioned so it overlaps) */
.info-img{
  position:absolute;
  right:32px;                   /* distance from the card right edge */
  top:18px;                     /* move slightly down to match screenshot */
  width:260px;                  /* size of the image block */
  height:220px;
  pointer-events:none;          /* decorative */
  display:flex;
  align-items:center;
  justify-content:center;
  transform:translateY(0);
}

/* concentric circles background behind the pastry */
.info-img .circles{
  position:absolute;
  right:0;
  top:12%;
  width:220px;
  height:220px;
  border-radius:50%;
  background: radial-gradient(circle at 50% 50%,
              rgba(255,255,255,0.02) 0%,
              rgba(255,255,255,0.00) 45%,
              rgba(255,255,255,0.03) 46%);
  /* use multiple rings via box-shadow pseudo approach */
  box-shadow:
    0 0 0 18px rgba(255,255,255,0.01) inset,
    0 0 0 36px rgba(255,255,255,0.008) inset;
  z-index:1;
}

/* actual image */
.info-img img{
  width:220px;        /* pastry image size */
  height:auto;
  max-height:220px;
  object-fit:contain;
  z-index:2;
  transform: translateX(12px) rotate(4deg); /* slight rotation like screenshot */
  filter:drop-shadow(0 18px 30px rgba(0,0,0,0.25));
  border-radius:20px;
}

/* make sure text doesn't go under the image on small screens:
   we add extra padding on the right of the card content area */
@media(max-width:576px){
  .info-card{
    border-radius:20px;
    padding: 13px;
    min-height: 176px;
  
  }
  .info-left{ max-width: 74%;
    margin-right: 120px; }
  .info-img{position: absolute;
    right: 9px;
    top: 0px;
    width: 168px;
    height: 128px; }
  .info-img .circles{ width:140px; height:140px; top:8px; }
  .info-img img{     width: 206px;
    max-height: 128px;
    transform: translateX(7px) rotate(0deg);
  }
  .brand-title{ font-size:26px; }
  .info-left .desc{ font-size:12px; }
}

/* Desktop tweak: place card centered and increase size */
@media(min-width:992px){
  .info-card{
    margin:30px 56px;
    padding:38px 48px;
    border-radius:32px;
    min-height:260px;
  }
  .brand-title{ font-size:44px; }
  .info-left .desc{ font-size:19px; max-width:60%; }
  .info-img{ right:56px; top:26px; width:320px; height:260px; }
  .info-img .circles{ width:280px; height:280px; top:6px; }
  .info-img img{ width:260px; max-height:240px; transform: translateX(18px) rotate(6deg); }
}
@media(min-width:992px){
  /* Hero (desktop override) */
  .hero{
    margin: -14px 56px;
    height: 540px;      /* ارتفاع جديد */
    min-height: 157px;
    border-radius: 26px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .hero img{
    width: 100%;
    height: 540px;      /* يطابق ارتفاع الحاوية */
    object-fit: cover;
    display: block;
    transform-origin: center;
    will-change: transform;
  }

  /* تكبير وزيادة وضوح زر الـ ct على الديسكتوب */
  .hero .ct{
    position: absolute;
    left: 47%;
    transform: translateX(-50%);
    bottom: 64px;        /* رفع شوية عن الحافة */
    background: #fd9900;
    color: var(--bg);
    padding: 10px 18px;
    border-radius: 28px;
    font-weight: 700;
    font-size: 20px;
    box-shadow: 0 8px 24px rgba(240,120,32,0.09);
  }


  .info-left {
  max-width: 100%;
  padding-right: 412px;
  box-sizing: border-box;
}

  /* ---------- Explain block — professional upgrade ---------- */
.explain{
  margin:28px 18px;
  padding:22px;
  border-radius:18px;
  background: linear-gradient(180deg, #ffffff 0%, #fbfbfd 100%);
  display:flex;
  gap:24px;
  align-items:center;
  justify-content:space-between;
  box-shadow: 0 18px 40px rgba(16,24,40,0.06);
  border: 1px solid rgba(15,24,30,0.04);
  position: relative;
  overflow: visible;
}

/* text column */
.explain > div:first-child{
  flex:1;
  min-width: 220px;
}
.explain h5{
  margin:0 0 8px 0;
  color:var(--accent);
  font-weight:800;
  font-size:18px;
  letter-spacing:0.6px;
}
.explain p{
  margin:0;
  color:var(--muted);
  font-size:15px;
  line-height:1.8;
  max-width: 70ch;
  opacity:0.95;
}

/* illustration container — make it decorative & responsive */
.explain .illu{
  width:120px;
  height:120px;
  border-radius:999px;
  display:flex;
  align-items:center;
  justify-content:center;
  position:relative;
  flex:0 0 120px;
}

/* decorative halo behind the image */
.explain .illu::before{
  content: "";
  position: absolute;
  inset: -8px;
  border-radius: 999px;
  background: radial-gradient(circle at 35% 35%, rgba(247,181,0,0.20), rgba(247,181,0,0.06) 40%, rgba(247,181,0,0.00) 70%);
  filter: blur(8px);
  z-index: 0;
}

/* image itself */
.explain .illu img{
  width:94px;
  height:94px;
  object-fit:contain;
  z-index: 2;
  border-radius: 16px;
  transform: rotate(-12deg);
  box-shadow: 0 12px 30px rgba(16,24,40,0.08);
}

/* Desktop tweaks — make block wider and align content nicely */
@media (min-width: 992px){
  .explain{
    margin:36px 56px;
    padding:32px 36px;
    border-radius:22px;
  }
  .explain h5{ font-size:30px; }
  .explain p{ font-size:16px; max-width:54ch; }
  .explain .illu{ width:140px; height:140px; flex:0 0 140px; }
  .explain .illu img{ width:110px; height:110px; transform: rotate(-14deg); }
  .explain .illu::before{ inset: -12px; filter: blur(12px); }
}

/* Mobile — stack vertically, keep image visible but smaller */
@media (max-width: 576px){
  .explain{
    flex-direction: column-reverse;
    gap:16px;
    padding:16px;
    margin:18px;
  }
  .explain > div:first-child{ text-align: right; }
  .explain .illu{ width:96px; height:96px; flex:0 0 96px; }
  .explain .illu img{ width:80px; height:80px; transform: rotate(-8deg); }
  .explain h5{ font-size:16px; text-align:right; }
  .explain p{ font-size:13px; text-align:right; line-height:1.7; }
}


  /* لو بغيتي نعدل مكان النص/لوجو على الهيرو Desktop: مثال */
  /* .hero .some-text { position:absolute; right:56px; top:48px; z-index:2; } */

}
@media (min-width: 992px) {
  .info-img {
    right: 56px;
    top: -4px;
    width: 320px;
    height: 260px;
  }

  .info-img img {
    width: 315px;
    max-height: 239px;
    transform: translateX(18px) rotate(0deg);
    margin-bottom: 13%;
  }
}

  @media (min-width: 992px) {
  .social-row {
    justify-content: flex-start;
    margin-left: 78px;
    margin-right: 459px;


  }
  .social-row {
  gap: 79px;
  margin: 18px 18px;
    margin-right: 18px;
    margin-left: 18px;
  display: flex;
  justify-content: center;
}
}













/* CART */
.cart-btn-wrap{ display:flex; align-items:center; gap:8px; }
.icon-circle.cart-btn{
  width:42px;height:42px;background:#fff;border-radius:12px;
  display:flex;align-items:center;justify-content:center;
  position:relative;cursor:pointer;border:1px solid rgba(0,0,0,0.04);
  box-shadow:0 6px 18px rgba(10,20,30,0.03);
}
.icon-circle.cart-btn i{ font-size:18px; color:#111; }
.cart-count{
  position:absolute; top:-8px; right:-8px; background:#FFC107;
  color:#111; font-size:12px; font-weight:800;
  width:22px; height:22px; border-radius:50%;
  display:flex; align-items:center; justify-content:center;
  box-shadow:0 6px 14px rgba(0,0,0,0.08);
}

/* modal */
.cart-modal{
  position:fixed; inset:0; display:none; align-items:center; justify-content:center;
  background: rgba(0,0,0,0.45); z-index:9999;
}
.cart-panel{
  width:92%; max-width:520px; background:#fff; border-radius:18px;
  padding:18px; box-shadow:0 24px 60px rgba(10,20,30,0.25);
  max-height:88vh; overflow:hidden; display:flex; flex-direction:column;
}
.cart-header{ display:flex; align-items:center; justify-content:space-between; gap:12px; }
.cart-items{ margin-top:12px; overflow:auto; padding-right:6px; flex:1; }
.cart-item{
  display:flex; gap:12px; align-items:center; justify-content:space-between;
  padding:12px 6px; border-radius:12px; background:linear-gradient(180deg,#fff,#fbfbfb);
  border:1px solid rgba(0,0,0,0.03); margin-bottom:10px;
}
.thumb{ width:64px; height:54px; border-radius:10px; overflow:hidden; background:#eee; display:flex; align-items:center; justify-content:center; }
.thumb img{ width:100%; height:100%; object-fit:cover; display:block; }
.qty-controls{ display:flex; align-items:center; gap:8px; border:1px solid rgba(0,0,0,0.06); padding:4px 8px; border-radius:12px; background:#fff; }
.remove-btn{ background:transparent; border:0; color:#c33; cursor:pointer; font-size:14px; }
.cart-footer{ margin-top:12px; border-top:1px solid rgba(0,0,0,0.05); padding-top:14px; display:flex; gap:12px; align-items:center; justify-content:space-between; flex-wrap:wrap; }
.total{ font-weight:800; font-size:18px; color:#111; }
.checkout-btn{ background:#FFC107; padding:12px 18px; border-radius:12px; border:0; font-weight:800; cursor:pointer;  display: block;      /* مهم */
  margin: 15px auto;   /* هذا لي كيدير center */
  text-align: center;}
.empty{ text-align:center; padding:40px 10px; color:#7b7b7b; }


.pill{
  padding:10px 16px;
  border-radius:999px;
  background:#fff;
  cursor:pointer;
  font-weight:600;
  border:1px solid #eee;
}

.pill.active{
  background:#f7b500;
  color:#000;
}









/* تأثير نبضة عند الضغط على الزر */
button.pulse {
  animation: pulseAnim 0.5s ease;
}

@keyframes pulseAnim {
  0% { transform: scale(1); box-shadow: 0 0 0 rgba(255, 122, 0, 0.7); }
  50% { transform: scale(1.05); box-shadow: 0 0 10px rgba(255, 122, 0, 0.9); }
  100% { transform: scale(1); box-shadow: 0 0 0 rgba(255, 122, 0, 0); }
}













/* ===== SECTION ===== */
.section-title{text-align:center;margin:40px 20px}
.section-title h4{font-size:28px;color:var(--accent)}
.section-title p{color:#777}

/* ===== FILTERS ===== */
.filters{
  display:flex;
  gap:12px;
  justify-content:center;
  margin-bottom:24px;
}
.pill{
  padding:10px 18px;
  border-radius:999px;
  background:#fff;
  border:1px solid #eee;
  cursor:pointer;
  font-weight:600;
}
.pill.active{
  background:var(--accent);
  color:#000;
}

/* ===== PRODUCTS ===== */
.products{
  display:flex;
  gap:20px;
  overflow-x:auto;
  padding:20px;
}
.products::-webkit-scrollbar{display:none}

.product{
  min-width:260px;
  background:#fff;
  border-radius:22px;
  box-shadow:0 8px 20px rgba(0,0,0,.06);
}
.product img{
  width:100%;
  height:180px;
  object-fit:cover;
  border-radius:22px 22px 0 0;
}
.body{padding:16px}
.title{font-weight:800;margin-bottom:10px}
.price-row{
  display:flex;
  justify-content:space-between;
  align-items:center;
}
.price{font-weight:800}

/* ===== CART MODAL ===== */
.cart-modal{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.45);
  display:none;
  align-items:center;
  justify-content:center;
}
.cart-box{
  background:#fff;
  width:90%;
  max-width:420px;
  border-radius:20px;
  padding:20px;
}
.cart-item{
  display:flex;
  justify-content:space-between;
  margin-bottom:10px;
}

.ct{
  text-decoration: none;
}

/* Order Form Styles */
.order-form-container {
  padding: 20px;
}

.order-form-container h3 {
  text-align: center;
  margin-bottom: 20px;
  color: #333;
}

.order-form-container .form-group {
  margin-bottom: 15px;
}

.order-form-container label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
  color: #555;
}

.order-form-container input,
.order-form-container textarea {
  width: 100%;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-family: 'Tajawal', sans-serif;
  font-size: 14px;
}

.order-form-container input:focus,
.order-form-container textarea:focus {
  outline: none;
  border-color: #f7b500;
  box-shadow: 0 0 0 2px rgba(247, 181, 0, 0.2);
}

.order-form-container button[type="submit"] {
  background: #25D366;
  color: white;
  border: none;
  padding: 12px 20px;
  border-radius: 8px;
  font-weight: bold;
  cursor: pointer;
  width: 100%;
  margin-top: 10px;
}

.order-form-container button[type="submit"]:hover {
  background: #1da851;
}




/* iPad فقط */
@media only screen 
and (min-width: 768px) 
and (max-width: 1024px) 
and (-webkit-min-device-pixel-ratio: 2) {

  .hero{
    height:280px;
  }

  .hero img{
    width:100%;
    height:100%;
    object-fit:cover;
  }

  .social-row{
    gap:15px;
  }

  .hero .ct {
    font-size:14px;
    padding:8px 16px;
  }
 .info-left {
  max-width: 109%;
  padding-right: 345px;
  box-sizing: border-box;
}
.info-img {
  position: absolute;
  right: 15px;
  top: -36px;
  width: 260px;
  height: 220px;
  pointer-events: none;
  display: flex;
  align-items: center;
  justify-content: center;
  transform: rotate(-4deg);
}
}

.insta-section {
  display: flex;
  justify-content: center;
  margin: 40px 0;
}

.insta-content {
  background: #f8f9fa;
  padding: 30px 40px;
  border-radius: 20px;
  text-align: center;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  max-width: 400px;
  width: 100%;
}

/* Icon */
.insta-icon {
  width: 70px;
  height: 70px;
  margin: auto;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(45deg,#feda75,#d62976,#962fbf,#4f5bd5);
  color: white;
  font-size: 30px;
  margin-bottom: 15px;
}

/* Title */
.insta-content h3 {
  margin: 10px 0;
  font-weight: bold;
}

/* Text */
.insta-content p {
  color: #666;
  margin-bottom: 20px;
}

/* Button */
.insta-btn {
  display: inline-block;
  padding: 10px 25px;
  border-radius: 30px;
  background: #E1306C;
  color: white;
  text-decoration: none;
  font-weight: bold;
  transition: 0.3s;
}

.insta-btn:hover {
  background: #c72b61;
  transform: scale(1.05);
}
  </style>
</head>
<body>

  <!-- Header / Topbar -->
  <?php include __DIR__ . '/header.html'; ?>

<!-- باقي محتوى الصفحة -->

  <!-- HERO -->
  <section id="home" class="hero" aria-label="hero">
    <!-- Replace the image below with your hero image: images/hero.jpg -->
    <img src="hero.png" alt="hero image" onerror="this.style.display='none'">
      <a href="#products" class ="ct">Commander DB</a>

  </section>

  <!-- Social icons row -->
  <section class="insta-section">
  <div class="insta-content">
    
    <div class="insta-icon">
      <i class="fab fa-instagram"></i>
    </div>

    <h3>تابعنا على Instagram</h3>
    <p>شوف جديد  ديالنا و العروض 🔥</p>

    <a href="https://www.instagram.com/espace_xlaz?igsh=MWIwMXpkYTlsbHB0Zw==" target="_blank" class="insta-btn">
      دخل دبا
    </a>

  </div>
</section>

 <!-- Info card (recreated to match screenshot) -->
<section class="info-card" role="region" aria-label="about xlad">
  <div class="info-left">
    <h3 class="brand-title">مسمن <span class="accent">XLAZ</span></h3>
    <p class="desc">
رقيق، مورق، كيذوّب فالفم، ومطيّب بواحد الطريقة لي كتخلي الذوق ديالو ما يتنساش. هاد المسمن ماشي غير عادي…    </p>
    <a href="about.php" class="info-ct">شكون حنا ؟</a>
  </div>

  <div class="info-img" aria-hidden="true">
    <div class="circles" aria-hidden="true"></div>
    <img src="ms.png" alt="msemmen" onerror="this.src='https://via.placeholder.com/260x180.png?text=ms'">
  </div>
</section>

  <!-- Section title -->
<section>

  <?php
include 'admin/db.php';
$products = mysqli_query($conn,"SELECT * FROM products ORDER BY id DESC");
?>

<section>
  <div class="section-title" id="section-title">
    <h4>أنواع المسمن</h4>
    <p>المسمن XLaz هو الاختيار المثالي لأي واحد كيبغي الجودة والذوق.</p>
  </div>

  <!-- FILTERS -->
  <div class="filters" id="products">
    <div class="pill active" data-filter="all">الكل</div>
    <div class="pill" data-filter="harsha">الحرش</div>
    <div class="pill" data-filter="mkhammar">مخامر</div>
    <div class="pill" data-filter="msmen">مسمن</div>

  </div>

  <!-- PRODUCTS -->
  <div class="products" >
    <?php while($p = mysqli_fetch_assoc($products)): ?>
      <div class="product" data-category="<?= $p['category'] ?>">
        <img src="uploads/<?= $p['image'] ?>">
        <div class="body">
          <div class="title"><?= $p['name'] ?></div>
          <div class="price-row">
            <div class="price"><?= $p['price'] ?> DH</div>
            <button class="icon-circle"
              onclick='addToCart({
                id:"<?= $p['id'] ?>",
                name:"<?= $p['name'] ?>",
                price:<?= $p['price'] ?>,
                image:"uploads/<?= $p['image'] ?>"
              })'>
              <i class="fa fa-shopping-bag"></i>
            </button>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</section>

</section>
  <!-- small explanation block -->
  <div class="explain">
    <div style="flex:1;">
      <h5 style="margin:0 0 8px 0; color:var(--accent); font-weight:800;">بلا ما نكذب عليك…</h5>
      <p>حنا ماشي غير كنطيبو المسمن المورّق والذهبي، ولكن حتى التوصيل ديالنا مضبوط ومهني.
        الموصّل ديالنا كيجي واجد، منظم، وكيوصل ليك الطلب سخون كيف خرج من الطاوة.</p>
    </div>
    <div class="illu">
      <!-- replace with scooter illustration image -->
      <img src="lv.png" alt="delivery" style="width:100px; height:100px;" onerror="this.src='https://via.placeholder.com/84.png?text=🏍'">
    </div>
  </div>

  <!-- Big orange footer -->
  <footer id="contact" class="big-footer">
    <div style="max-width:900px; margin:0 auto;">
      <img src="xlaz.png" alt="delivery" style="width:100px; height:100px;" onerror="this.src='https://via.placeholder.com/84.png?text=🏍'">

      <h3>Address</h3>
      <p>83 , Avenue molay rachid - salè</p>

      <h3 style="margin-top:18px;">Contact</h3>
      <p>212634784298 📞 </p>
      <p>Xlaz2025@gmail.com ✉️ </p>

      <!-- Contact Form -->
      <form class="mt-4" action="#" method="post" dir="rtl">
        <div class="mb-3">
          
        
    </div>
  </footer>

  <!-- Bootstrap JS and small custom script -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Mobile menu toggle
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    menuBtn && menuBtn.addEventListener('click', () => {
      mobileMenu.style.display = mobileMenu.style.display === 'none' ? 'block' : 'none';
    });

    // Simple: close mobile menu when clicking a nav link
    mobileMenu.addEventListener('click', e => {
      if(e.target.tagName === 'A') mobileMenu.style.display = 'none';
    });
  </script>
  
  <!-- CART MODAL -->
<div id="cartModal" class="cart-modal" aria-hidden="true" role="dialog" aria-label="سلة المشتريات">
  <div class="cart-panel" onclick="event.stopPropagation()" role="document">
    <div class="cart-header">
      <h3>سلة المشتريات</h3>
      <div style="display:flex;gap:8px;align-items:center">
        <button id="clearCartBtn" class="remove-btn" title="فرّغ السلة">فرّغ</button>
        <button id="closeCart" class="remove-btn" aria-label="غلق السلة" style="font-size:22px;">×</button>
      </div>
    </div>

    <div id="cartItems" class="cart-items" tabindex="0">
      <div class="empty">السلة فارغة حاليا.</div>
    </div>

    <div class="cart-footer">
      <div class="total">المجموع: <span id="cartTotal">0.00 DH</span></div>
      <button class="checkout-btn" onclick="openOrderForm()">Commander DB</button>
    </div>
  </div>
</div>

<!-- Order Form Modal -->
<div id="orderModal" class="cart-modal" onclick="closeOrderForm()">
  <div class="cart-panel" onclick="event.stopPropagation()">
    <div class="order-form-container">
      <h3>معلومات الطلب</h3>
      
     <input type="text" id="clientName">
<input type="tel" id="clientPhone">
<textarea id="clientAddress"></textarea>


      
     <button type="button" onclick="sendOrderViaWhatsApp()">
  إرسال الطلب
</button>
      
      <button type="button" class="remove-btn mt-3 w-100" onclick="closeOrderForm()">
        إلغاء
      </button>
    </div>
  </div>
</div>
<script>






function sendOrderViaWhatsApp() {
  const name = document.getElementById('clientName').value.trim();
  const phone = document.getElementById('clientPhone').value.trim();
  const address = document.getElementById('clientAddress').value.trim();
  const orderBtn = document.querySelector("button[onclick='sendOrderViaWhatsApp()']");

  if (!name || !phone || !address) {
    
    alert('الرجاء تعبئة جميع الحقول المطلوبة');
    return;
  }
  if (calcTotal() < 100) {
  alert('🚫 الحد الأدنى للطلب هو 100 درهم');
  return;
}

  // تأثير نبضة على الزر عند الضغط
  orderBtn.classList.add('pulse');
  setTimeout(() => {
    orderBtn.classList.remove('pulse');
  }, 500);

  // رسالة واتساب
  let message = `🎉 *طلب جديد من موقع XLAZ* 🎉\n\n`;
  message += `👤 الاسم: ${name}\n`;
  message += `📞 الهاتف: ${phone}\n`;
  message += `📍 العنوان: ${address}\n\n`;
  message += `🛒 المنتجات:\n`;

  cart.forEach((item, i) => {
    message += `${i + 1}. ${item.name} x${item.qty} = ${item.price * item.qty} DH\n`;
  });

  message += `\n💰 المجموع: ${calcTotal()} DH`;

  const whatsappURL = `https://wa.me/212719358930?text=${encodeURIComponent(message)}`;

  const cartJSON = JSON.stringify(cart);

  fetch("save_order.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body:
      "name=" + encodeURIComponent(name) +
      "&phone=" + encodeURIComponent(phone) +
      "&address=" + encodeURIComponent(address) +
      "&cart_items=" + encodeURIComponent(cartJSON)
  })
  .then(res => res.text())
  .then(data => {
    if (data.trim() === "OK") {
      window.open(whatsappURL, "_blank");
      clearCart();
      closeOrderForm();
      document.getElementById('clientName').value = '';
      document.getElementById('clientPhone').value = '';
      document.getElementById('clientAddress').value = '';
    } else {
      alert("وقع مشكل فحفظ الطلب");
    }
  })
  .catch(() => {
    alert("مشكل فالخادم");
  });
}

</script>

<script>
/* Cart system (localStorage) */
const CART_KEY = 'xlaz_cart_v1';

function readCart(){
  try{ const s = localStorage.getItem(CART_KEY); return s ? JSON.parse(s) : []; }
  catch(e){ console.error(e); return []; }
}
function writeCart(c){ try{ localStorage.setItem(CART_KEY, JSON.stringify(c)); renderCartBadge(); } catch(e){ console.error(e); } }

let cart = readCart();

/* UI refs */
const modal = document.getElementById('cartModal');
const cartItemsEl = document.getElementById('cartItems');
const cartTotalEl = document.getElementById('cartTotal');
const cartCountEl = document.getElementById('cartCount');
const cartBtn = document.querySelector('.cart-btn');
const closeCartBtn = document.getElementById('closeCart');
const clearCartBtn = document.getElementById('clearCartBtn');

function renderCartBadge(){
  const totalQty = cart.reduce((s,it)=> s + (it.qty || 0), 0);
  if(cartCountEl) cartCountEl.textContent = totalQty;
}
function fmt(v){ return Number(v).toFixed(2) + ' DH'; }

/* Add product (merge by id) */
function addToCart(product){
  if(!product || !product.id) return;
  const idx = cart.findIndex(i => i.id === product.id);
  if(idx > -1){
    cart[idx].qty = (cart[idx].qty || 0) + (product.qty || 1);
  } else {
    cart.push({...product, qty: product.qty || 1});
  }
  writeCart(cart);
  renderCart();
}

/* Remove / change qty */
function removeFromCart(id){ cart = cart.filter(i => i.id !== id); writeCart(cart); renderCart(); }
function changeQty(id, delta){
  const idx = cart.findIndex(i=> i.id === id);
  if(idx === -1) return;
  cart[idx].qty = (cart[idx].qty || 0) + delta;
  if(cart[idx].qty <= 0) cart.splice(idx,1);
  writeCart(cart); renderCart();
}
function clearCart(){ cart = []; writeCart(cart); renderCart(); }
function calcTotal(){ 
  return cart.reduce((s,i)=> s + (Number(i.price) * (i.qty || 0)), 0); 
}

function renderCart(){
  renderCartBadge();
  if(!cartItemsEl) return;
  if(cart.length === 0){
    cartItemsEl.innerHTML = `<div class="empty">السلة فارغة حاليا.</div>`;
    cartTotalEl.textContent = fmt(0);
    return;
  }
  cartItemsEl.innerHTML = '';
  cart.forEach(item => {
    const div = document.createElement('div');
    div.className = 'cart-item';
    div.innerHTML = `
      <div style="display:flex;gap:12px;align-items:center;">
        <div class="thumb"><img src="${item.image || 'harcha.png'}" alt="${escapeHtml(item.name)}"></div>
        <div style="text-align:right;">
          <div style="font-weight:800">${escapeHtml(item.name)}</div>
          <div style="color:#7b7b7b;margin-top:6px">${fmt(item.price)}</div>
        </div>
      </div>
      <div style="display:flex;flex-direction:column;align-items:flex-start;gap:8px;">
        <div class="qty-controls" data-id="${item.id}">
          <button class="dec">−</button>
          <div class="qty">${item.qty}</div>
          <button class="inc">+</button>
        </div>
        <button class="remove-btn" data-id="${item.id}">حذف</button>
      </div>
    `;
    cartItemsEl.appendChild(div);
  });

  cartTotalEl.textContent = fmt(calcTotal());

  // attach events
  cartItemsEl.querySelectorAll('.qty-controls').forEach(ctrl => {
    const id = ctrl.dataset.id;
    ctrl.querySelector('.dec').onclick = ()=> changeQty(id, -1);
    ctrl.querySelector('.inc').onclick = ()=> changeQty(id, +1);
  });
  cartItemsEl.querySelectorAll('.remove-btn').forEach(btn => btn.onclick = ()=> removeFromCart(btn.dataset.id));
}

/* modal helpers */
function openCart(){ if(modal){ modal.style.display = 'flex'; modal.setAttribute('aria-hidden','false'); renderCart(); } }
function closeCart(){ if(modal){ modal.style.display = 'none'; modal.setAttribute('aria-hidden','true'); } }

/* events */
if(cartBtn) cartBtn.addEventListener('click', openCart);
if(closeCartBtn) closeCartBtn.addEventListener('click', closeCart);
if(modal) modal.addEventListener('click', e => { if(e.target === modal) closeCart(); });
if(clearCartBtn) clearCartBtn.addEventListener('click', ()=> { if(cart.length && confirm('واش باغي تفرّغ السلة؟')) clearCart(); });

function escapeHtml(str){ 
  return String(str).replace(/[&<>"']/g, s => 
    ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[s]
  ); 
}

/* init */
document.addEventListener('DOMContentLoaded', ()=>{
  cart = readCart();
  renderCartBadge();
});

/* export to global so existing onclick calls work */
window.addToCart = addToCart;


// Order Form Functions
function openOrderForm() {
  if (cart.length === 0) {
    alert('السلة فارغة');
    return;
  }

  if (calcTotal() < 100) {
    alert('🚫 خاص الطلب يكون 100 درهم على الأقل');
    return;
  }

  document.getElementById('orderModal').style.display = 'flex';
}

function closeOrderForm() {
  document.getElementById('orderModal').style.display = 'none';
}



// إغلاق النموذج عند النقر خارج الصندوق
document.getElementById('orderModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeOrderForm();
  }
});

// إضافة حدث النقر لزر Commander DB في الهيرو
document.querySelector('.hero .cta') && document.querySelector('.hero .cta').addEventListener('click', function(e) {
  e.preventDefault();
  openOrderForm();
});

// =====================
// FILTER FUNCTIONALITY
// =====================
document.addEventListener('DOMContentLoaded', function() {
  const filterPills = document.querySelectorAll('.filters .pill');
  const products = document.querySelectorAll('.products .product');

  filterPills.forEach(pill => {
    pill.addEventListener('click', function() {
      // Remove active class from all pills
      filterPills.forEach(p => p.classList.remove('active'));
      // Add active class to clicked pill
      this.classList.add('active');

      const filter = this.dataset.filter;

      products.forEach(product => {
        const category = product.dataset.category;
        
        if (filter === 'all' || category === filter) {
          product.style.display = 'block';
        } else {
          product.style.display = 'none';
        }
      });
    });
  });
});









</script>
<script>
/* FILTER ONLY – NO HTML CHANGE products*/

document.addEventListener('DOMContentLoaded', function () {

  const pills = document.querySelectorAll('.pill');
  const products = document.querySelectorAll('[data-category]');

  if (!pills.length || !products.length) return;

  pills.forEach(pill => {
    pill.addEventListener('click', function () {

      // active class
      pills.forEach(p => p.classList.remove('active'));
      this.classList.add('active');

      const filter = this.getAttribute('data-filter');

      products.forEach(product => {
        const category = product.getAttribute('data-category');

        if (filter === 'all' || category === filter) {
          product.style.display = '';
        } else {
          product.style.display = 'none';
        }
      });

    });
  });

});
</script>

</body>
</html>