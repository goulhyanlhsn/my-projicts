<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>XLAZ — من نكون؟</title>

  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <style>
    :root{
      --accent:#f7b500;
      --dark:#1e1e1e;
      --muted:#6e6e6e;
      --light:#ffffff;
      --bg:#fafafa;
      font-family:"Tajawal",sans-serif;
    }
    /* CART BUTTON */
    .cart-btn{
      width:46px;height:46px;border-radius:14px;background:#fff;
      display:flex;align-items:center;justify-content:center;
      border:1px solid rgba(0,0,0,0.06);position:relative;cursor:pointer;
    }
    .cart-btn i{font-size:20px;}
    .cart-count{
      position:absolute;top:-6px;right:-6px;background:var(--accent);
      width:20px;height:20px;border-radius:50%;display:flex;align-items:center;
      justify-content:center;font-size:12px;font-weight:800;color:#111;
    }

    /* HERO */
    .hero{
      padding:60px 20px 40px;text-align:center;
    }
    .hero h1{
      font-size:40px;font-weight:900;margin:0;color:var(--accent);
    }
    .hero p{
      margin-top:14px;font-size:18px;color:var(--muted);line-height:1.8;
    }

    /* CARD INFO */
    .card-box{
      background:#fff;margin:20px auto;border-radius:24px;padding:28px;
      max-width:900px;box-shadow:0 8px 26px rgba(0,0,0,0.05);
    }
    .card-box h2{
      margin:0;font-size:26px;font-weight:800;margin-bottom:12px;
    }
    .card-box p{
      margin:0;font-size:16px;color:var(--muted);line-height:1.9;
    }

    /* STATS */
    .stats{
      max-width:900px;margin:40px auto;display:flex;gap:20px;
      flex-wrap:wrap;justify-content:center;
    }
    .stat{
      background:#fff;width:200px;text-align:center;padding:26px 16px;
      border-radius:20px;box-shadow:0 6px 20px rgba(0,0,0,0.05);
    }
    .stat i{font-size:30px;color:var(--accent);margin-bottom:10px;}
    .stat h3{margin:0;font-size:22px;font-weight:900;}
    .stat span{color:var(--muted);font-size:14px;}

    /* MISSION */
    .mission{
      max-width:900px;margin:50px auto;padding:30px;
      background:linear-gradient(135deg,#fff,#fff5db);
      border-radius:26px;box-shadow:0 12px 30px rgba(0,0,0,0.08);
    }
    .mission h2{
      font-weight:900;font-size:28px;margin:0;color:var(--accent);
    }
    .mission p{
      margin-top:14px;color:var(--dark);line-height:1.9;font-size:17px;
    }

    /* CART SYSTEM CSS */
    .cart-modal{
      position:fixed; inset:0; display:none; justify-content:center; align-items:center;
      background:rgba(0,0,0,0.45); z-index:99999;
    }
    .cart-panel{
      width:90%; max-width:420px; background:#fff; border-radius:20px;
      padding:20px; box-shadow:0 16px 50px rgba(0,0,0,0.25);
      display:flex; flex-direction:column; max-height:84vh; overflow:hidden;
    }
    .cart-header{display:flex; justify-content:space-between; align-items:center;}
    .cart-items{flex:1; overflow-y:auto; margin-top:10px;}
    .cart-item{display:flex; justify-content:space-between; align-items:center; padding:12px 0; border-bottom:1px solid #efefef;}
    .checkout-btn{width:100%; background:var(--accent); border:0; padding:14px; border-radius:14px; font-weight:800; cursor:pointer;}
    .remove-btn{background:none; border:none; color:#c0392b; cursor:pointer;}
    .close-cart{background:none; border:none; font-size:20px; cursor:pointer;}
    .qty-controls{display:flex; gap:10px; align-items:center; border:1px solid #ddd; padding:6px 12px; border-radius:12px;}
    .qty-controls button{border:0; background:none; cursor:pointer;}

    @media(max-width:480px){
      .hero h1{font-size:30px;}
      .card-box{padding:20px;}
      .stat{width:46%;}
    }

     /* ---------- footer (big orange block in design) ---------- */
    .big-footer{
      margin-top:30px;
      background: linear-gradient(180deg,var(--accent) 0%, #f08e00 100%);
      color: #fff;
      padding:36px 18px;
      border-radius:22px 22px 0 0;
      text-align:center;
    }
    .big-footer h3{ margin-bottom:6px; font-weight:800; font-size:24px; }
    .big-footer p{ margin:4px 0; opacity:0.95; }
    .big-footer .contact-row{ margin-top:12px; display:flex; gap:12px; align-items:center; justify-content:center; flex-wrap:wrap; }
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
    }
/* ---------- social icons ---------- */
    .social-row{
      gap:14px;
      margin:18px 18px;
      display:flex;
      justify-content:center;
    }
    .social-btn{
      width:56px;
      height:56px;
      border-radius:50%;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      border:2px solid #e9e9e9;
      background:white;
      font-size:20px;
    }
    
  </style>
</head>

<body>

  <!-- Header -->
    <?php include __DIR__ . '/header.html'; ?>


  <!-- HERO -->
  <section class="hero">
    <h1>شكون حنا ؟</h1>
    <p>XLAZ هي الخدمة رقم واحد فالمغرب فالمسمن ديال الدار بالتوصيل السريع،  
      جودة عالية، ونظافة بلا نقاش!</p>
  </section>

  <!-- STORY -->
  <div class="card-box">
    <h2>قصتنا</h2>
    <p>
      كلشي بدا من واحد الفكرة بسيطة:  
      نقدّمو للمغاربة مسمن سخون، نظيف، وراقي، بطريقة عصرية ومنظمة.  
      ومع الوقت ولى XLAZ علامة معروفة فالمذاق والجودة.
    </p>
  </div>

  <!-- WHAT WE DO -->
  <div class="card-box">
    <h2>شنو كنقدمو؟</h2>
    <p>
      مسمن، حرشة، مخامّر…  
      كلشي مصاوب بيد محترفة ونقية بزاف،  
      ومع ديليفري سريع يوصل لدارك بلا تأخير.
    </p>
  </div>

  <!-- REASONS -->
  <div class="card-box">
    <h2>علاش XLAZ؟</h2>
    <p>
      ✔ جودة ممتازة  
      <br>
      ✔ ديليفري منظم و سريع  
      <br>
      ✔ أثمنة مناسبة  
      <br>
      ✔ معاملة محترفة  
    </p>
  </div>

  <!-- STATISTICS -->
  <section class="stats">
    <div class="stat">
      <i class="fa fa-motorcycle"></i>
      <h3>+5000</h3>
      <span>توصيلة ناجحة</span>
    </div>

    <div class="stat">
      <i class="fa fa-heart"></i>
      <h3>+3000</h3>
      <span>زبون راضي</span>
    </div>

    <div class="stat">
      <i class="fa fa-star"></i>
      <h3>4.9/5</h3>
      <span>تقييم الجودة</span>
    </div>

    <div class="stat">
      <i class="fa fa-bread-slice"></i>
      <h3>100%</h3>
      <span>نظافة واحترافية</span>
    </div>
  </section>

  <!-- MISSION -->
  <section class="mission">
    <h2>الهدف ديالنا</h2>
    <p>
      نبقاو الأوائل فالمغرب فخدمة المسمن بالتوصيل،  
      ونطورو الخدمة باش نولّيو نخدمو جميع المدن.  
      الجودة والنظافة هما أساس XLAZ،  
      ورضا الزبون هو الهدف الأول.
    </p>
  </section>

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
          
        <div class="mb-3">
        <button class="social-btn"><i class="fa-brands fa-instagram"></i></button>
        <button class="social-btn"><i class="fa-brands fa-facebook-f"></i></button>
        <button class="social-btn"><i class="fa-brands fa-twitter"></i></button>
        <button class="social-btn"><i class="fa-brands fa-youtube"></i></button>
      </div>
    </div>
  </footer>



<!-- Cart Modal for contact page -->
<div id="cartModal" class="cart-modal" role="dialog" aria-label="سلة المشتريات">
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
      <button class="checkout-btn" onclick="openOrderForm()">Commander DH</button>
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

  // التحقق من البيانات
  if (!name || !phone || !address) {
    alert('الرجاء تعبئة جميع الحقول المطلوبة');
    return;
  }

  // إنشاء رسالة الطلب
  let message = `🎉 *طلب جديد من موقع XLAZ* 🎉\n\n`;
  message += `👤 *اسم العميل:* ${name}\n`;
  message += `📞 *رقم الهاتف:* ${phone}\n`;
  message += `📍 *العنوان:* ${address}\n\n`;
  message += `🛒 *تفاصيل الطلب:*\n`;
  message += `────────────────\n`;
  
  cart.forEach((item, index) => {
    const totalPrice = item.price * item.qty;
    message += `${index + 1}. ${item.name}\n`;
    message += `   الكمية: ${item.qty}\n`;
    message += `   السعر: ${item.price.toFixed(2)} درهم\n`;
    message += `   الإجمالي: ${totalPrice.toFixed(2)} درهم\n`;
    message += `────────────────\n`;
  });
  
  const grandTotal = calcTotal();
  message += `💰 *المجموع الكلي:* ${grandTotal.toFixed(2)} درهم\n\n`;
  message += `🕒 *وقت الطلب:* ${new Date().toLocaleString('ar-MA')}\n`;
  // ترميز الرسالة للرابط
  const encodedMessage = encodeURIComponent(message);
  
  // رقم واتساب من الفوتر
  const whatsappNumber = '212617431098';
  
  // إنشاء رابط واتساب
  const whatsappURL = `https://wa.me/${whatsappNumber}?text=${encodedMessage}`;
   fetch("save_order.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body:
      "name=" + encodeURIComponent(name) +
      "&phone=" + encodeURIComponent(phone) +
      "&address=" + encodeURIComponent(address)
  })
  .then(res => res.text())
  .then(data => {
    if (data.trim() === "OK") {
      // 4️⃣ فرغ الفورم
      document.getElementById("clientName").value = "";
      document.getElementById("clientPhone").value = "";
      document.getElementById("clientAddress").value = "";
      closeOrderForm();
    } else {
      alert("وقع مشكل فالتسجيل، حاول مرة أخرى");
    }
  })
  .catch(() => {
    alert("مشكل فالاتصال بالسيرفر");
  });
  // فتح رابط واتساب في نافذة جديدة
  window.open(whatsappURL, '_blank');
  
  // إغلاق النموذج ومسح البيانات
  closeOrderForm();
  document.getElementById('clientName').value = '';
  document.getElementById('clientPhone').value = '';
  document.getElementById('clientAddress').value = '';
  
  // مسح السلة بعد إرسال الطلب
  clearCart();
  
  // رسالة تأكيد
  setTimeout(() => {
    alert('تم فتح تطبيق واتساب مع تفاصيل طلبك. الرجاء إرسال الرسالة لتأكيد الطلب.');
  }, 500);
}

</script>


</body>
</html>
