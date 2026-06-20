<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>تفاصيل المنتج — Ultra Lens</title>
  <meta name="description" content="تفاصيل المنتج - Ultra Lens متجر كاميرات المراقبة وأنظمة CCTV وصيانة اللابتوب." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
 <link rel="stylesheet" href="{{ asset('css/product.css') }}" />
</head>
<body>


  <!-- ===== Navigation ===== -->
    @include('layouts.partials.navbar')

  <!-- ===== Breadcrumb ===== -->
  <div class="breadcrumb">
    <div class="container">
      <a href="/">الرئيسية</a>
      <span class="sep">/</span>
      <a href="/" id="bcCat">القسم</a>
      <span class="sep">/</span>
      <span class="current" id="bcName">اسم المنتج</span>
    </div>
  </div>

  <!-- ===== Product Details ===== -->
  <main id="pdRoot">
    <section class="product-page container">
      <div class="pd-grid">

        <!-- المعرض -->
        <div class="pd-gallery">
          <div class="pd-main">
            <img id="pdMainImg" src="/images/default.png" alt="المنتج" />
          </div>
          <div class="pd-thumbs">
            <button class="pd-thumb-arrow" id="thumbPrev" aria-label="السابق">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
            </button>
            <div class="pd-thumb-track" id="pdThumbs"></div>
            <button class="pd-thumb-arrow" id="thumbNext" aria-label="التالي">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
          </div>
        </div>

        <!-- المعلومات -->
        <div class="pd-info">
          <h1 id="pdName">اسم المنتج</h1>

          <div class="pd-price">
            <span class="now" id="pdNow">$0</span>
            <span class="old" id="pdOld"></span>
            <span class="save" id="pdSave"></span>
          </div>

          <div class="pd-rating" style="display: none;">
            <span class="pd-stars" id="pdStars" style="display: none;">★★★★★</span>
            <span class="reviews-link" id="pdReviews">(0 تقييم)</span>
          </div>

          <ul class="pd-features" id="pdFeatures"></ul>

          <div class="pd-actions">
            <div class="qty-box">
              <button id="qtyMinus" aria-label="إنقاص">−</button>
              <input type="number" id="pdQty" value="1" min="1" aria-label="الكمية" />
              <button id="qtyPlus" aria-label="زيادة">+</button>
            </div>
            <button class="pd-add" id="pdAdd" data-label="أضف إلى السلة">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 002 1.6h9.7a2 2 0 002-1.6L23 6H6"/></svg>
              <span>أضف إلى السلة</span>
            </button>
          </div>

         <!-- <button class="pd-wishlist">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 00-7.8 0L12 5.6l-1-1a5.5 5.5 0 00-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 000-7.8z"/></svg>
            أضف إلى المفضلة
          </button> -->

          <div class="pd-meta">
            <div><strong>رقم المنتج:</strong> <span id="pdSku">—</span></div>
            <div><strong>القسم:</strong> <span id="pdCategory">—</span></div>
           <div style="display:none;"><strong>الوسم:</strong> <span id="pdTag">—</span></div>
          </div>

          <div class="pd-help">
            <span class="help-ico">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3 19.5 19.5 0 01-6-6 19.8 19.8 0 01-3-8.6A2 2 0 014.1 2h3a2 2 0 012 1.7c.1.9.3 1.8.6 2.7a2 2 0 01-.5 2.1L8 9.6a16 16 0 006 6l1.1-1.1a2 2 0 012.1-.5c.9.3 1.8.5 2.7.6a2 2 0 011.7 2z"/></svg>
            </span>
            <div>
            <strong>
              تحتاج مساعدة؟ اتصل بنا 
              <a class="help-phone" href="tel:+962798467468">
                +962 79 846 7468
              </a>
            </strong>
              <span>السبت - الخميس: 9:00 ص - 9:00 م</span>
            </div>
          </div>
        </div>
      </div>

      <!-- ===== Accordion ===== -->
      <div class="pd-accordion">
        <div class="acc-item">
          <button class="acc-head">الإكسسوارات والمميزات <span class="acc-icon">+</span></button>
          <div class="acc-body" id="accAcc"></div>
        </div>
        <div class="acc-item open">
          <button class="acc-head">الوصف <span class="acc-icon">+</span></button>
          <div class="acc-body" id="accDesc"></div>
        </div>
        <div class="acc-item">
          <button class="acc-head">المواصفات <span class="acc-icon">+</span></button>
          <div class="acc-body" id="accSpec"></div>
        </div>
        <div class="acc-item" style="display:none;">
          <button class="acc-head"><span id="accReviewsTitle">التقييمات (0)</span> <span class="acc-icon">+</span></button>
          <div class="acc-body" id="accReviews"></div>
        </div>
      </div>

      <!-- ===== Related Products ===== -->
      <section class="related">
        <h2>منتجات ذات صلة</h2>
        <div class="products-grid" id="relatedGrid"></div>
      </section>
    </section>
  </main>

  
  <!-- ===== Cart Drawer ===== -->
  @include('layouts.partials.cart-drawer')
  
  <!-- ===== WhatsApp Float ===== -->
  <a href="https://wa.me/962798467468" class="wa-float" target="_blank" rel="noopener" aria-label="واتساب">
    <svg viewBox="0 0 24 24" width="30" height="30" fill="currentColor"><path d="M12 2a10 10 0 00-8.5 15.2L2 22l4.9-1.3A10 10 0 1012 2zm0 18a8 8 0 01-4.1-1.1l-.3-.2-2.9.8.8-2.8-.2-.3A8 8 0 1112 20zm4.4-6c-.2-.1-1.4-.7-1.7-.8-.2-.1-.4-.1-.5.1-.2.2-.6.8-.8 1-.1.1-.3.2-.5.1a6.5 6.5 0 01-3.2-2.8c-.2-.4.2-.4.6-1.2.1-.1 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.5-.4h-.5a1 1 0 00-.7.3c-.3.3-.9.9-.9 2.1s.9 2.5 1 2.6c.1.2 1.8 2.8 4.4 3.9 1.6.7 2.2.7 3 .6.5-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1-.1-.1-.2-.2-.4-.3z"/></svg>
  </a>

    <!-- ===== Footer ===== -->
  @include('layouts.partials.footer')
  
    <script src="{{ asset('js/product.js') }}?v={{ filemtime(public_path('js/product.js')) }}"></script>
    <script src="{{ asset('js/script.js') }}?v={{ filemtime(public_path('js/script.js')) }}"></script>
</body>
</html>
