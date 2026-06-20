<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>إتمام الطلب - Ultra Lens</title>
  <meta name="description" content="إتمام الطلب والدفع عند الاستلام - متجر Ultra Lens." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
        <link rel="stylesheet" href="{{ asset('css/checkout.css') }}" />

</head>
<body>
  <!-- ===== Header (simplified) ===== -->
  <header class="header">
    <div class="container header-inner co-header">
      <a href="/" class="logo">
        <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/WhatsApp%20Image%202026-06-15%20at%204.57.58%20PM%20%282%29-41ROonRFYfJTpB6P0ONrlTspVkH9Ia.jpeg" alt="Ultra Lens logo" class="logo-img" />
        <span class="logo-text">Ultra <span>lens</span></span>
      </a>
      <a href="/" class="co-back">→ العودة للتسوق</a>
    </div>
  </header>

  <main class="checkout container">
    <h1 class="co-title">إتمام الطلب</h1>

    <!-- Success view -->
    <div class="co-success" id="coSuccess" style="display:none;">
      <div class="co-check">
        <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
      </div>
      <h2>تم استلام طلبك بنجاح!</h2>
      <p>رقم الطلب: <strong id="orderNumber"></strong></p>
      <p class="co-success-note">سنتواصل معك قريباً لتأكيد الطلب. طريقة الدفع: الدفع عند الاستلام (COD).</p>
      <a href="/" class="checkout-btn co-success-btn">العودة إلى المتجر</a>
    </div>

    <!-- Checkout grid -->
    <div class="co-grid" id="coGrid">
      <!-- Customer form -->
      <form class="co-form" id="coForm">
        <h2 class="co-section-title">معلومات التوصيل</h2>
        <div class="co-row">
          <div class="co-field">
            <label for="fullName">الاسم الكامل *</label>
            <input type="text" id="fullName" required placeholder="أدخل اسمك الكامل" />
          </div>
          <div class="co-field">
            <label for="phone">رقم الهاتف *</label>
            <input type="tel" id="phone" required placeholder="07XXXXXXXX" />
          </div>
        </div>
        <div class="co-field">
          <label for="email">البريد الإلكتروني</label>
          <input type="email" id="email" placeholder="example@email.com" />
        </div>
        <div class="co-row">
          <div class="co-field">
            <label for="city">المدينة *</label>
            <input type="text" id="city" required placeholder="عمّان" />
          </div>
          <div class="co-field">
            <label for="area">المنطقة *</label>
            <input type="text" id="area" required placeholder="اسم المنطقة" />
          </div>
        </div>
        <div class="co-field">
          <label for="address">العنوان التفصيلي *</label>
          <textarea id="address" rows="3" required placeholder="اسم الشارع، رقم المبنى، أقرب نقطة دالة..."></textarea>
        </div>
        <div class="co-field">
          <label for="coNotes">ملاحظات (اختياري)</label>
          <textarea id="coNotes" rows="2" placeholder="أي ملاحظات إضافية على الطلب..."></textarea>
        </div>

        <h2 class="co-section-title">طريقة الدفع</h2>
        <label class="co-pay active">
          <input type="radio" name="pay" value="cod" checked />
          <span class="co-pay-info">
            <strong>الدفع عند الاستلام (COD)</strong>
            <small>ادفع نقداً عند توصيل الطلب إلى باب منزلك.</small>
          </span>
        </label>

        <button type="submit" class="checkout-btn co-submit">تأكيد الطلب</button>
      </form>

      <!-- Order summary -->
      <aside class="co-summary">
        <h2 class="co-section-title">ملخص الطلب</h2>
        <div class="co-items" id="coItems"></div>
        <div class="co-line"><span>المجموع الفرعي</span><span id="coSubtotal">$0</span></div>
        <div class="co-line"><span>رسوم التوصيل</span><span id="coShipping">$3</span></div>
        <div class="co-line co-grand"><span>الإجمالي</span><span id="coTotal">$0</span></div>
      </aside>
    </div>
  </main>

  <footer class="footer co-footer">
    <div class="footer-bottom"><div class="container">© 2026 Ultra Lens. جميع الحقوق محفوظة.</div></div>
  </footer>

<script src="{{ asset('js/checkout.js') }}"></script>
</body>
</html>
