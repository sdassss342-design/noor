<!-- ===== Top Bar ===== -->
  <div class="topbar">
    <div class="container topbar-inner">
      <div class="topbar-left">
        <span class="topbar-welcome">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M4 9h16"/></svg>
          مرحباً بك في متجر ULTRA LENS لأنظمة المراقبة والصيانة
        </span>
      </div>
      <div class="topbar-right">
        <a href="#branches"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg> عمّان، الأردن</a>
        <a href="#shipping"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg> شحن لجميع المحافظات  </a>
      </div>
    </div>
  </div>


    <!-- ===== Navigation ===== -->
      <nav class="navbar">
          <div class="container nav-inner">

            <!-- Categories Dropdown -->
            <div class="cat-dropdown-wrap" id="catDropdownWrap">
              <button class="nav-categories" id="catToggle">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                تسوق حسب الأقسام
                <svg class="cat-arrow" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
              </button>
              <ul class="cat-dropdown" id="catDropdown">
                <li><button data-filter-cat="كاميرات المراقبة"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 10l4.5-4.5M2 8h13v11H2z"/><circle cx="8.5" cy="13.5" r="2.5"/></svg>كاميرات المراقبة</button></li>
                <li><button data-filter-cat="أجهزة اللابتوب"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M0 21h24"/></svg>أجهزة اللابتوب</button></li>
                <li><button data-filter-cat="أجهزة DVR / NVR"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="17" cy="12" r="1.5"/><path d="M6 12h6"/></svg>أجهزة DVR / NVR</button></li>
                <li><button data-filter-cat="أنظمة الأمان"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>أنظمة الأمان</button></li>
                <li><button data-filter-cat="خدمات الصيانة"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3-3a6 6 0 01-7.5 7.5L5.2 21.1a2.12 2.12 0 01-3-3L9.5 9.8a6 6 0 017.5-7.5L14 5l.7 1.3z"/></svg>خدمات الصيانة</button></li>
                <li><button data-filter-cat="الشبكات"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="5" r="2"/><circle cx="5" cy="19" r="2"/><circle cx="19" cy="19" r="2"/><path d="M12 7v5M7 17l5-5M17 17l-5-5"/></svg>الشبكات</button></li>
                <li><button data-filter-cat="الإكسسوارات"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><circle cx="7" cy="7" r="1.5"/></svg>الإكسسوارات</button></li>
                <li><button data-filter-cat="الكابلات والتمديد"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 12h16M4 6h16M4 18h16"/></svg>الكابلات والتمديد</button></li>
              </ul>
            </div>

            <ul class="nav-menu">
              <li><a href="/" class="active">الرئيسية</a></li>
              <li><a href="/#productsSection">المتجر</a></li>
              <li><a href="/#maintenance">الصيانة</a></li>
              <li><a href="/#maintenance">تواصل معنا</a></li>
            </ul>
            <div class="nav-icons">
              <button type="button" class="cart" id="cartOpen" aria-label="السلة">
                <span class="cart-icon">
                  <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 002 1.6h9.7a2 2 0 002-1.6L23 6H6"/></svg>
                  <span class="cart-count" id="cartCount">0</span>
                </span>
                <span class="cart-total" id="cartTotal">$0</span>
              </button>
            </div>
          </div>
        </nav>

    <!-- ===== Header ===== -->
   <header class="header">
    <div class="container header-inner">
      <!-- Mobile: search icon (left) -->
      <button class="mobile-search-btn" id="mobileSearchOpen" aria-label="بحث">
        <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
      </button>

      <a href="/" class="logo">
        <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/WhatsApp%20Image%202026-06-15%20at%204.57.58%20PM%20%282%29-41ROonRFYfJTpB6P0ONrlTspVkH9Ia.jpeg" alt="Ultra Lens logo" class="logo-img" />
        <span class="logo-text">Ultra <span>lens</span></span>
      </a>

      <div class="search-box">
       <!-- <button class="search-cat" id="searchCatBtn">
          كل الأقسام
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
        </button> -->
        <input type="text" id="desktopSearch" placeholder="ابحث عن منتج..." aria-label="بحث" />
        <button class="search-btn" id="desktopSearchBtn" aria-label="بحث">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
        </button>
      </div>

      <div class="header-contact">
        <span class="contact-icon">
          <svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 11a9 9 0 0118 0v5a3 3 0 01-3 3h-1v-6h4M3 11v5a3 3 0 003 3h1v-6H3"/></svg>
        </span>
        <div class="contact-text">
          <strong>
            <a href="tel:+962798467468">+962 798 467 468</a>
          </strong>    
          
           <span>info@ultralens.com</span>
        </div>
      </div>
    </div>
  </header>

  <!-- Mobile Search Overlay -->
  <div class="mobile-search-overlay" id="mobileSearchOverlay">
    <div class="mobile-search-panel">
      <button class="mobile-search-close" id="mobileSearchClose" aria-label="إغلاق">✕</button>
      <input type="text" id="mobileSearchInput" placeholder="ابحث عن منتج..." aria-label="بحث" />
      <button class="search-btn" id="mobileSearchBtn" aria-label="بحث">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
      </button>
    </div>
  </div>

  <script>
    /* Mobile search overlay */
    (function(){
      var btn = document.getElementById('mobileSearchOpen');
      var overlay = document.getElementById('mobileSearchOverlay');
      var closeBtn = document.getElementById('mobileSearchClose');
      var input = document.getElementById('mobileSearchInput');
      if(btn && overlay){
        btn.addEventListener('click', function(){
          overlay.classList.add('open');
          setTimeout(function(){ if(input) input.focus(); }, 80);
        });
        closeBtn.addEventListener('click', function(){
          overlay.classList.remove('open');
        });
        overlay.addEventListener('click', function(e){
          if(e.target === overlay) overlay.classList.remove('open');
        });
      }
    })();

    /* Categories dropdown */
    (function(){
      var wrap = document.getElementById('catDropdownWrap');
      var toggle = document.getElementById('catToggle');
      var dropdown = document.getElementById('catDropdown');
      if(!toggle || !dropdown) return;

      toggle.addEventListener('click', function(e){
        e.stopPropagation();
        wrap.classList.toggle('open');
      });

      /* Close when clicking outside */
      document.addEventListener('click', function(e){
        if(!wrap.contains(e.target)) wrap.classList.remove('open');
      });

      /* Each category item: filter + close + scroll */
      dropdown.querySelectorAll('button[data-filter-cat]').forEach(function(btn){
        btn.addEventListener('click', function(){
          wrap.classList.remove('open');
          var cat = btn.getAttribute('data-filter-cat');
          if(typeof filterByCategory === 'function') filterByCategory(cat);
        });
      });
    })();
  </script>
