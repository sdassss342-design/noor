/* ===== Main Categories (loaded from API) ===== */
let CATEGORIES = [];

async function loadCategories() {
  try {
    const response = await fetch('/api/categories');
    if (!response.ok) throw new Error('Failed to load categories');

    const data = await response.json();
    CATEGORIES = data.map(cat => cat.name);

    // Render navbar category dropdown
    const catDropdown = document.getElementById('catDropdown');
    if (catDropdown) {
      catDropdown.innerHTML = data.map(cat => `
        <li>
          <button data-filter-cat="${cat.name}">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">${cat.icon || '<path d="M12 2L3 7v6c0 5 3.5 7.5 9 9 5.5-1.5 9-4 9-9V7l-9-5z"/>'}</svg>
            ${cat.name}
          </button>
        </li>
      `).join('');

      // Add click listeners to category buttons
      catDropdown.querySelectorAll('[data-filter-cat]').forEach(btn => {
        btn.addEventListener('click', function() {
          const cat = this.getAttribute('data-filter-cat');
          filterByCategory(cat);
          // Close dropdown
          document.getElementById('catDropdownWrap').classList.remove('open');
        });
      });
    }

    // Render desktop category buttons
    const categoriesContainer = document.getElementById('categories');
    if (categoriesContainer) {
      categoriesContainer.innerHTML = data.map(cat => `
        <button class="cat-item" data-filter-cat="${cat.name}">
          <span class="cat-ico">${cat.icon || '📁'}</span>
          <span>${cat.name}</span>
        </button>
      `).join('');

      categoriesContainer.querySelectorAll('[data-filter-cat]').forEach(el => {
        el.addEventListener('click', () => filterByCategory(el.dataset.filterCat));
      });
    }

    // Render mobile category select
    const mtCategory = document.getElementById('mtCategory');
    if (mtCategory) {
      mtCategory.innerHTML = '<option value="الكل">كل الأقسام</option>' +
        data.map(cat => `<option value="${cat.name}">${cat.name}</option>`).join('');
      if (mtCategory.value !== activeFilter) mtCategory.value = activeFilter;
    }
  } catch (error) {
    console.warn('Category API load failed:', error);
  }
}

/* ===== Hero Slider ===== */
(function () {
  const track = document.getElementById('heroTrack');
  const slides = track ? track.querySelectorAll('.hero-slide') : [];
  const dotsWrap = document.getElementById('heroDots');
  const prev = document.getElementById('heroPrev');
  const next = document.getElementById('heroNext');
  let current = 0;
  let timer;

  if (!track || slides.length === 0) return;

  slides.forEach((_, i) => {
    const b = document.createElement('button');
    if (i === 0) b.classList.add('active');
    b.setAttribute('aria-label', 'شريحة ' + (i + 1));
    b.addEventListener('click', () => goTo(i));
    dotsWrap.appendChild(b);
  });

  function goTo(i) {
    current = (i + slides.length) % slides.length;
    track.style.transform = 'translateX(' + current * 100 + '%)';
    dotsWrap.querySelectorAll('button').forEach((d, idx) =>
      d.classList.toggle('active', idx === current)
    );
    restart();
  }

  function restart() {
    clearInterval(timer);
    timer = setInterval(() => goTo(current + 1), 5000);
  }

  prev && prev.addEventListener('click', () => goTo(current - 1));
  next && next.addEventListener('click', () => goTo(current + 1));
  restart();
})();

/* ===== Countdown Timer ===== */
// تحديث: لكل شريحة نقرأ data-countdown ونحدّث عناصرها
(function () {
  function pad(n) { return String(n).padStart(2, '0'); }
  function update() {
    const now = Date.now();
    document.querySelectorAll('.hero-slide').forEach(slide => {
      const iso = slide.dataset.countdown;
      if (!iso) return;
      const target = new Date(iso).getTime();
      const diff = Math.max(0, target - now);
      const days = Math.floor(diff / (1000 * 60 * 60 * 24));
      const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
      const minutes = Math.floor((diff / (1000 * 60)) % 60);
      const seconds = Math.floor((diff / 1000) % 60);
      slide.querySelectorAll('[data-cd="days"]').forEach(e => e.textContent = pad(days));
      slide.querySelectorAll('[data-cd="hours"]').forEach(e => e.textContent = pad(hours));
      slide.querySelectorAll('[data-cd="minutes"]').forEach(e => e.textContent = pad(minutes));
      slide.querySelectorAll('[data-cd="seconds"]').forEach(e => e.textContent = pad(seconds));
    });
  }
  update();
  setInterval(update, 1000);
})();

/* ===== Products (each belongs to one main category) ===== */
const fallbackProducts = [
  // كاميرات المراقبة
  { id: 1, sku: 'CAM-4K-01', name: 'كاميرا مراقبة 4K Ultra HD رؤية ليلية', cat: 'كاميرات المراقبة', price: 120, old: 180, img: '/images/cctv-camera.png', badge: '-33%' },
  { id: 2, sku: 'CAM-WIFI-02', name: 'كاميرا لاسلكية WiFi ذكية للمنزل', cat: 'كاميرات المراقبة', price: 65, old: 90, img: '/images/wifi-cam.png', badge: '-28%' },
  { id: 3, sku: 'CAM-OUT-03', name: 'كاميرا خارجية مقاومة للماء IP67', cat: 'كاميرات المراقبة', price: 85, old: 115, img: '/images/cctv-camera.png', badge: '-26%' },

  // أجهزة اللابتوب
  { id: 4, sku: 'LAP-BIZ-01', name: 'لابتوب أعمال 15.6 بوصة SSD', cat: 'أجهزة اللابتوب', price: 540, old: 680, img: '/images/laptop.png', badge: '-20%' },
  { id: 5, sku: 'LAP-GAME-02', name: 'لابتوب ألعاب Core i7 رام 16GB', cat: 'أجهزة اللابتوب', price: 890, old: 1050, img: '/images/laptop.png', badge: 'مميز' },

  // أجهزة DVR / NVR
  { id: 6, sku: 'NVR-8CH-01', name: 'جهاز تسجيل NVR 8 قنوات', cat: 'أجهزة DVR / NVR', price: 95, old: 140, img: '/images/dvr.png', badge: 'جديد' },
  { id: 7, sku: 'DVR-16CH-02', name: 'جهاز تسجيل DVR 16 قناة Full HD', cat: 'أجهزة DVR / NVR', price: 145, old: 200, img: '/images/dvr.png', badge: '-27%' },

  // أنظمة ��لأمان
  { id: 8, sku: 'KIT-4CAM-01', name: 'حزمة نظام مراقبة 4 كاميرات', cat: 'أنظمة الأمان', price: 320, old: 450, img: '/images/kit.png', badge: 'الأفضل' },
  { id: 9, sku: 'ALM-SMART-02', name: 'نظام إنذار ذكي متكامل للمنزل', cat: 'أنظمة الأمان', price: 210, old: 290, img: '/images/kit.png', badge: '-27%' },

  // خدمات الصيانة
  { id: 10, sku: 'SRV-LAP-01', name: 'صيانة شاملة للابتوب مع فحص مجاني', cat: 'خدمات الصيانة', price: 25, old: 40, img: '/images/laptop.png', badge: 'خدمة' },
  { id: 11, sku: 'SRV-CAM-02', name: 'تركيب وبرمجة كاميرات المراقبة', cat: 'خدمات الصيانة', price: 50, old: 75, img: '/images/cctv-camera.png', badge: 'خدمة' },

  // الشبكات
  { id: 12, sku: 'NET-SW8-01', name: 'سويتش شبكة 8 منافذ PoE', cat: 'الشبكات', price: 78, old: 110, img: '/images/switch.png', badge: '-29%' },
  { id: 13, sku: 'NET-RT-02', name: 'راوتر شبكة احترافي ثنائي الباند', cat: 'الشبكات', price: 60, old: 85, img: '/images/switch.png', badge: 'جديد' },

  // الإكسسوارات
  { id: 14, sku: 'ACC-HDD-01', name: 'هارد تخزين مراقبة 2TB', cat: 'الإكسسوارات', price: 88, old: 120, img: '/images/hdd.png', badge: '-26%' },
  { id: 15, sku: 'ACC-PWR-02', name: 'محول طاقة 12V للكاميرات', cat: 'الإكسسوارات', price: 15, old: 25, img: '/images/hdd.png', badge: '-40%' },

  // الكابلات والتمديد
  { id: 16, sku: 'CBL-CAT6-01', name: 'كابل شبكة CAT6 لفة 50م', cat: 'الكابلات والتمديد', price: 22, old: 35, img: '/images/cable.png', badge: '-37%' },
  { id: 17, sku: 'CBL-HDMI-02', name: 'كابل HDMI عالي السرعة 4K', cat: 'الكابلات والتمديد', price: 12, old: 20, img: '/images/cable.png', badge: '-40%' }
];

let products = fallbackProducts;

async function loadProducts() {
  try {
    const response = await fetch('/api/products');
    if (!response.ok) throw new Error('Failed to load products');

    const items = await response.json();
    products = items.map(item => {
      const price = Number(item.price);
      const oldPrice = item.old_price ? Number(item.old_price) : 0;
      
      // ✅ حساب الـ badge: فقط إذا كان هناك سعر قديم وأكبر من السعر الحالي
      let badge = '';
      if (oldPrice > 0 && oldPrice > price) {
        badge = `-${Math.round((1 - price / oldPrice) * 100)}%`;
      } else if (item.badge) {
        badge = item.badge;
      }
      
      return {
        id: item.id,
        sku: item.sku || '',
        name: item.name,
        cat: item.category_name || item.category?.name || item.category || item.cat || '',
        price: price,
        old: oldPrice,  // ✅ قيمة فارغة تلقائياً إذا ما حددت
        img: item.image || item.img || '/images/cctv-camera.png',
        badge: badge,
        description: item.description || '',
        features: item.features || [],
        specs: item.specs || [],
        rating: item.rating || 5,
        reviews: item.reviews || 0,
      };
    });

    window.PRODUCTS = products;
    renderProducts();
  } catch (error) {
    console.warn('Product API load failed:', error);
    products = fallbackProducts;
    window.PRODUCTS = products;
    renderProducts();
  }
}

let activeFilter = 'الكل';
let activeSort   = 'default';
let activeSearch = '';

function star() { return '★★★★★'; }

/* ===== الترتيب ===== */
function sortList(list) {
  const arr = list.slice();
  if (activeSort === 'price-asc')  arr.sort((a, b) => a.price - b.price);
  else if (activeSort === 'price-desc') arr.sort((a, b) => b.price - a.price);
  else if (activeSort === 'name-asc')   arr.sort((a, b) => a.name.localeCompare(b.name, 'ar'));
  return arr;
}

/* ===== تمييز القسم النشط ===== */
function syncActiveCategory() {
  document.querySelectorAll('[data-filter-cat]').forEach(el => {
    el.classList.toggle('active', el.dataset.filterCat === activeFilter);
  });
  const mtCategory = document.getElementById('mtCategory');
  if (mtCategory && mtCategory.value !== activeFilter) mtCategory.value = activeFilter;
}

/* ===== عرض المنتجات ===== */
function renderProducts() {
  const grid = document.getElementById('productsGrid');
  if (!grid) return;

  // فلترة بالقسم
  let filtered = activeFilter === 'الكل'
    ? products
    : products.filter(p => p.cat === activeFilter);

  // فلترة بالبحث
  if (activeSearch.trim()) {
    const q = activeSearch.trim().toLowerCase();
    filtered = filtered.filter(p =>
      p.name.toLowerCase().includes(q) || p.cat.toLowerCase().includes(q)
    );
  }

  const list = sortList(filtered);

  // تحديث العدّادين
  const countEl = document.getElementById('resultsCount');
  if (countEl) countEl.textContent = list.length + ' منتج تم العثور عليه';
  const mtCount = document.getElementById('mtCount');
  if (mtCount) mtCount.textContent = list.length + ' منتج';

  syncActiveCategory();

  if (list.length === 0) {
    grid.innerHTML = '<p class="no-products">لا توجد منتجات مطابقة حالياً.</p>';
    return;
  }

  grid.innerHTML = list.map((p) => {
    const idx = products.indexOf(p);
    return `
    <article class="product-card">
      <a href="/product?id=${p.id}" class="product-link" style="display:block;color:inherit">
        <span class="product-badge"${p.badge ? '' : ' style="display:none"'}>${p.badge}</span>
        <div class="product-img"><img src="${p.img}" alt="${p.name}" /></div>
        <div class="product-body">
          <p class="product-cat">${p.cat}</p>
          <h3 class="product-name">${p.name}</h3>
          <div class="product-rating">${star()}</div>
        </div>
      </a>
      <div class="product-body" style="padding-top:0">
        <div class="product-foot">
          <div class="product-price">JOD${p.price} <span class="old"${p.old && p.old > p.price ? '' : ' style="display:none"'}>JOD${p.old}</span></div>
          <button class="add-cart" data-i="${idx}" aria-label="أضف للسلة">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13h13.1a2 2 0 002-2V4H6.3"/></svg>
          </button>
        </div>
      </div>
    </article>`;
  }).join('');

  grid.querySelectorAll('.add-cart').forEach(btn => {
    btn.addEventListener('click', () => addToCart(Number(btn.dataset.i)));
  });
}

renderProducts();
loadCategories();
loadProducts();

/* ===== الفلترة ===== */
function filterByCategory(cat) {
  activeFilter = (activeFilter === cat) ? 'الكل' : cat;
  renderProducts();
  document.getElementById('productsSection').scrollIntoView({ behavior: 'smooth' });
}

/* ===== الترتيب ===== */
const sortSelect = document.getElementById('sortSelect');
sortSelect && sortSelect.addEventListener('change', () => {
  activeSort = sortSelect.value;
  const mtSort = document.getElementById('mtSort');
  if (mtSort) mtSort.value = activeSort;
  renderProducts();
});

/* ===== البحث والتصنيفات (الموبايل) ===== */
const mtSearch = document.getElementById('mtSearch');
mtSearch && mtSearch.addEventListener('input', () => {
  activeSearch = mtSearch.value;
  renderProducts();
});

const mtCategory = document.getElementById('mtCategory');
mtCategory && mtCategory.addEventListener('change', () => {
  activeFilter = mtCategory.value;
  renderProducts();
});

const mtSort = document.getElementById('mtSort');
mtSort && mtSort.addEventListener('change', () => {
  activeSort = mtSort.value;
  if (sortSelect) sortSelect.value = activeSort;
  renderProducts();
});

/* ===== البحث (الديسكتوب) ===== */
const desktopSearch = document.getElementById('desktopSearch');
const desktopSearchBtn = document.getElementById('desktopSearchBtn');

function performSearch() {
  if (desktopSearch) {
    activeSearch = desktopSearch.value;
    renderProducts();
    document.getElementById('productsSection').scrollIntoView({ behavior: 'smooth' });
  }
}

desktopSearchBtn && desktopSearchBtn.addEventListener('click', performSearch);
desktopSearch && desktopSearch.addEventListener('keypress', (e) => {
  if (e.key === 'Enter') performSearch();
});

/* ===== البحث (الموبايل) ===== */
const mobileSearchInput = document.getElementById('mobileSearchInput');
const mobileSearchBtn = document.getElementById('mobileSearchBtn');
const mobileSearchClose = document.getElementById('mobileSearchClose');

function performMobileSearch() {
  if (mobileSearchInput) {
    activeSearch = mobileSearchInput.value;
    renderProducts();
    if (mobileSearchClose) {
      document.getElementById('mobileSearchOverlay').classList.remove('open');
    }
    document.getElementById('productsSection').scrollIntoView({ behavior: 'smooth' });
  }
}

mobileSearchBtn && mobileSearchBtn.addEventListener('click', performMobileSearch);
mobileSearchInput && mobileSearchInput.addEventListener('keypress', (e) => {
  if (e.key === 'Enter') performMobileSearch();
});

/* ===== Cart Management ===== */
const CART_KEY = 'ultralens_cart';

function getCart() {
  try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; }
  catch (e) { return []; }
}

function saveCart(cart) {
  localStorage.setItem(CART_KEY, JSON.stringify(cart));
}

function addToCart(productIndex) {
  const p = products[productIndex];
  if (!p) return;
  const cart = getCart();
  // ✅ البحث بـ id
  const existing = cart.find(item => item.id === p.id);
  if (existing) {
    existing.qty += 1;
  } else {
    cart.push({ 
      id: p.id,
      sku: p.sku || '', 
      name: p.name, 
      price: p.price, 
      img: p.img, 
      cat: p.cat, 
      qty: 1 
    });
  }
  saveCart(cart);
  renderCart();
  openCart();
}

function setQty(index, delta) {
  const cart = getCart();
  if (!cart[index]) return;
  cart[index].qty += delta;
  if (cart[index].qty < 1) cart.splice(index, 1);
  saveCart(cart);
  renderCart();
}

function removeItem(index) {
  const cart = getCart();
  cart.splice(index, 1);
  saveCart(cart);
  renderCart();
}

function cartSummary() {
  const cart = getCart();
  const count = cart.reduce((s, i) => s + i.qty, 0);
  const total = cart.reduce((s, i) => s + i.price * i.qty, 0);
  return { cart, count, total };
}

function updateCount() {
  const el = document.getElementById('cartCount');
  if (el) el.textContent = cartSummary().count;
}

function renderCart() {
  const { cart, count, total } = cartSummary();

  const countEl = document.getElementById('cartCount');
  const totalEl = document.getElementById('cartTotal');
  if (countEl) countEl.textContent = count;
  if (totalEl) totalEl.textContent = 'JOD ' + total;

  const itemsEl = document.getElementById('cartItems');
  const emptyEl = document.getElementById('cartEmpty');
  const footEl = document.getElementById('cartFoot');
  if (!itemsEl) return;

  if (cart.length === 0) {
    itemsEl.innerHTML = '';
    if (emptyEl) emptyEl.style.display = 'flex';
    if (footEl) footEl.style.display = 'none';
    return;
  }
  if (emptyEl) emptyEl.style.display = 'none';
  if (footEl) footEl.style.display = 'block';

  itemsEl.innerHTML = cart.map((item, i) => `
    <div class="cart-item">
      <img src="${item.img}" alt="${item.name}" class="ci-img" />
      <div class="ci-info">
        <h4>${item.name}</h4>
        <p class="ci-unit">JOD ${item.price}</p>
        <div class="ci-qty">
          <button data-act="dec" data-i="${i}" aria-label="إنقاص">−</button>
          <span>${item.qty}</span>
          <button data-act="inc" data-i="${i}" aria-label="زيادة">+</button>
          <button class="ci-del" data-act="del" data-i="${i}" aria-label="حذف">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>
          </button>
        </div>
      </div>
      <div class="ci-total">JOD ${item.price * item.qty}</div>
    </div>
  `).join('');

  itemsEl.querySelectorAll('button[data-act]').forEach(btn => {
    const i = Number(btn.dataset.i);
    const act = btn.dataset.act;
    btn.addEventListener('click', () => {
      if (act === 'inc') setQty(i, 1);
      else if (act === 'dec') setQty(i, -1);
      else if (act === 'del') removeItem(i);
    });
  });

  const grand = document.getElementById('cartGrand');
  if (grand) grand.textContent = 'JOD ' + total;
}

/* ===== Open/Close Cart ===== */
function openCart() {
  document.getElementById('cartDrawer').classList.add('open');
  document.getElementById('cartOverlay').classList.add('show');
  document.getElementById('cartDrawer').setAttribute('aria-hidden', 'false');
  document.body.style.overflow = 'hidden';
}

function closeCart() {
  document.getElementById('cartDrawer').classList.remove('open');
  document.getElementById('cartOverlay').classList.remove('show');
  document.getElementById('cartDrawer').setAttribute('aria-hidden', 'true');
  document.body.style.overflow = '';
}

document.getElementById('cartOpen') && document.getElementById('cartOpen').addEventListener('click', openCart);
document.getElementById('cartClose') && document.getElementById('cartClose').addEventListener('click', closeCart);
document.getElementById('cartOverlay') && document.getElementById('cartOverlay').addEventListener('click', closeCart);

document.getElementById('checkoutBtn') && document.getElementById('checkoutBtn').addEventListener('click', (e) => {
  if (cartSummary().count === 0) {
    e.preventDefault();
    alert('سلة التسوق فارغة، أضف منتجات أولاً.');
  } else {
    localStorage.setItem('ultralens_notes', document.getElementById('orderNotes').value || '');
  }
});

renderCart();
