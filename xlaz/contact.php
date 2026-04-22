<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>XLAZ — تواصل معنا</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <!-- Shared Styles -->
  <link rel="stylesheet" href="styles.css">

  <style>
    /* Contact page specific styles */
    .page{
      max-width:900px;
      margin:40px auto;
      padding:20px;
    }

    .title{
      text-align:center;
      margin-bottom:30px;
    }
    .title h1{
      color:var(--accent);
      font-weight:800;
      margin-bottom:6px;
    }
    .title p{
      color:var(--muted);
    }

    .contact-card{
      background:#fff;
      border-radius:22px;
      padding:26px;
      box-shadow:0 12px 30px rgba(0,0,0,.06);
    }

    .row{
      display:flex;
      gap:18px;
      flex-wrap:wrap;
    }

    .box{
      flex:1;
      min-width:240px;
      background:#fafafa;
      border-radius:18px;
      padding:18px;
    }

    .box i{
      font-size:22px;
      color:var(--accent);
      margin-bottom:10px;
    }

    .box h4{
      margin:0 0 6px;
      font-weight:800;
    }

    .box p{
      margin:0;
      color:#666;
      font-size:14px;
    }

    /* Form */
    .form{
      margin-top:24px;
    }

    .form input,
    .form textarea{
      width:100%;
      padding:12px 14px;
      border-radius:14px;
      border:1px solid #ddd;
      margin-bottom:14px;
      font-family:inherit;
      font-size:14px;
      box-sizing:border-box;
    }

    .form textarea{
      resize:none;
      min-height:120px;
    }

    .btn{
      background:var(--accent);
      color:#000;
      border:none;
      padding:14px 22px;
      border-radius:30px;
      font-weight:800;
      cursor:pointer;
      width:100%;
      font-family:inherit;
    }

    .btn i{
      margin-left:8px;
    }

    @media(max-width:600px){
      .page{margin:20px 14px;}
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



<div class="page">

  <div class="title">
    <h1>تواصل معنا</h1>
    <p>مرحبا بك، يمكنك التواصل معنا مباشرة أو إرسال رسالة لنا</p>
  </div>

  <div class="contact-card">

    <div class="row">
      <div class="box">
        <i class="fa fa-location-dot"></i>
        <h4>العنوان</h4>
        <p>سلا – شارع مولاي رشيد</p>
      </div>

      <div class="box">
        <i class="fa fa-phone"></i>
        <h4>الهاتف</h4>
        <p>+212 6 34 78 42 98</p>
      </div>

      <div class="box">
        <i class="fa fa-envelope"></i>
        <h4>البريد الإلكتروني</h4>
        <p>xlaz2025@gmail.com</p>
      </div>
    </div>

    
  </div>
</div>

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

</script><!-- Big orange footer -->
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

function calcTotal(){ return cart.reduce((s,i)=> s + (i.price * (i.qty || 0)), 0); }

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
    ({'&':'&amp;','<':'<','>':'>','"':'"',"'":'&#39;'})[s]
  );
}

/* Order Form Functions */
function openOrderForm() {
  if (cart.length === 0) {
    alert('السلة فارغة. أضف منتجات أولاً قبل الطلب.');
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

/* export to global so existing onclick calls work */
window.addToCart = addToCart;
window.openCart = openCart;
window.closeCart = closeCart;
window.openOrderForm = openOrderForm;
window.closeOrderForm = closeOrderForm;
window.sendOrderViaWhatsApp = sendOrderViaWhatsApp;

/* init */
document.addEventListener('DOMContentLoaded', ()=>{
  cart = readCart();
  renderCartBadge();
});
</script>
</body>
</html>
