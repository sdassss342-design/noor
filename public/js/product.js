/* =========================================================
   صفحة تفاصيل المنتج — المنطق
   ========================================================= */
(async function () {

  const params = new URLSearchParams(location.search);
  const id = Number(params.get('id'));
  const root = document.getElementById('pdRoot');

  if (!id || Number.isNaN(id)) {
    root.innerHTML = '<div class="container" style="padding:60px 0;text-align:center;color:var(--gray)">المنتج غير موجود. <a href="/" style="color:var(--red);font-weight:700">الع[...]';
    return;
  }

  /* ===== Helper Functions ===== */
  function parseJSON(str) {
    if (!str) return [];
    if (Array.isArray(str)) return str;
    try {
      const parsed = JSON.parse(str);
      return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
      // إذا كانت string عادية بدون قوسين
      if (typeof str === 'string' && str.trim()) {
        return [str];
      }
      return [];
    }
  }

  function parseSpecs(str) {
    if (!str) return {};
    if (typeof str === 'object') return str;
    try {
      const parsed = JSON.parse(str);
      return (typeof parsed === 'object' && parsed !== null) ? parsed : {};
    } catch (e) {
      return {};
    }
  }

  /* ===== جلب المنتج ===== */
  let p = null;
  try {
    const res = await fetch(`/api/products/${id}`);
    if (!res.ok) throw new Error('not found');
    const item = await res.json();

    console.log('Product Data:', item); // للـ debugging

    const price = Number(item.price);
    const oldPrice = item.old_price ? Number(item.old_price) : 0;

    p = {
      id: item.id,
      sku: item.sku || '',
      name: item.name,
      cat: item.category || item.category_name || '',
      price: price,
      old: oldPrice,  // ✅ 0 إذا ما فيه سعر قديم
      badge: item.badge || '',
      desc: item.description || item.short_description || '',
      features: parseJSON(item.features),
      specs: parseSpecs(item.specs),
      rating: item.rating || 5,
      reviews: item.reviews || 0,
      tag: item.tag || item.category || '',
      images: [item.image, item.image_2, item.image_3, item.image_4, item.image_5].filter(Boolean) || ['/images/default.png'],
    };

    console.log('Parsed Product:', p); // للـ debugging
  } catch (err) {
    console.error('Error:', err);
    root.innerHTML = '<div class="container" style="padding:60px 0;text-align:center;color:var(--gray)">المنتج غير موجود. <a href="/" style="color:var(--red);font-weight:700">الع[...]';
    return;
  }

  document.title = p.name + ' — Ultra Lens';
  const star = (n) => '★★★★★☆☆☆☆☆'.slice(5 - n, 10 - n);
  const save = p.old && p.old > p.price ? Math.round((1 - p.price / p.old) * 100) : 0;

  /* ===== Breadcrumb ===== */
  document.getElementById('bcCat').textContent = p.cat;
  document.getElementById('bcName').textContent = p.name;

  /* ===== Gallery ===== */
  const mainImg = document.getElementById('pdMainImg');
  const thumbTrack = document.getElementById('pdThumbs');

  mainImg.src = p.images[0];
  mainImg.alt = p.name;

  thumbTrack.innerHTML = p.images.map((src, i) =>
    `<button class="pd-thumb${i === 0 ? ' active' : ''}" data-src="${src}" aria-label="صورة ${i + 1}">
       <img src="${src}" alt="${p.name} ${i + 1}" />
     </button>`
  ).join('');

  thumbTrack.querySelectorAll('.pd-thumb').forEach(btn => {
    btn.addEventListener('click', () => {
      mainImg.src = btn.dataset.src;
      thumbTrack.querySelectorAll('.pd-thumb').forEach(t => t.classList.remove('active'));
      btn.classList.add('active');
    });
  });

  document.getElementById('thumbPrev').addEventListener('click', () =>
    thumbTrack.scrollBy({ left: -160, behavior: 'smooth' })
  );
  document.getElementById('thumbNext').addEventListener('click', () =>
    thumbTrack.scrollBy({ left: 160, behavior: 'smooth' })
  );

  /* ===== Product Info ===== */
  document.getElementById('pdName').textContent = p.name;
  document.getElementById('pdNow').textContent = 'JOD ' + p.price;
  document.getElementById('pdStars').textContent = star(p.rating);
  document.getElementById('pdReviews').textContent = '(' + p.reviews + ' تقييم)';

  // ✅ إظهار السعر القديم والخصم فقط إذا كان موجود وأكبر من السعر الحالي
  const pdOld = document.getElementById('pdOld');
  const pdSave = document.getElementById('pdSave');
  if (p.old && p.old > p.price) {
    pdOld.textContent = 'JOD ' + p.old;
    pdOld.style.display = '';
    pdSave.textContent = 'وفّر ' + save + '%';
    pdSave.style.display = '';
  } else {
    pdOld.style.display = 'none';
    pdSave.style.display = 'none';
  }

  // ✅ Features - عرض ماكسمم 4 مميزات فقط
  const featuresEl = document.getElementById('pdFeatures');
  if (featuresEl) {
    if (p.features && p.features.length > 0) {
      // أخذ أول 4 مميزات فقط
      const displayedFeatures = p.features.slice(0, 4);
      featuresEl.innerHTML = displayedFeatures.map(f => `<li>${f}</li>`).join('');
    } else {
      featuresEl.innerHTML = '<li>لا توجد مميزات متاحة</li>';
    }
  }

  document.getElementById('pdSku').textContent = p.sku || '—';
  document.getElementById('pdCategory').textContent = p.cat;
  document.getElementById('pdTag').textContent = p.tag || p.cat;

  /* ===== Quantity ===== */
  const qtyInput = document.getElementById('pdQty');
  document.getElementById('qtyMinus').addEventListener('click', () => {
    qtyInput.value = Math.max(1, Number(qtyInput.value) - 1);
  });
  document.getElementById('qtyPlus').addEventListener('click', () => {
    qtyInput.value = Number(qtyInput.value) + 1;
  });

  /* ===== CART FUNCTIONS ===== */
  const CART_KEY = 'ultralens_cart';

  function getCart() {
    try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; }
    catch { return []; }
  }

  function saveCart(cart) {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
  }

  function updateCount() {
    const el = document.getElementById('cartCount');
    if (el) el.textContent = getCart().reduce((s, i) => s + i.qty, 0);
  }

  function cartSummary() {
    const cart = getCart();
    return {
      cart,
      count: cart.reduce((s, i) => s + i.qty, 0),
      total: cart.reduce((s, i) => s + i.price * i.qty, 0),
    };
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
            <button data-act="dec" data-i="${i}">−</button>
            <span>${item.qty}</span>
            <button data-act="inc" data-i="${i}">+</button>
            <button class="ci-del" data-act="del" data-i="${i}">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>
            </button>
          </div>
        </div>
        <div class="ci-total">JOD ${item.price * item.qty}</div>
      </div>
    `).join('');

    itemsEl.querySelectorAll('button[data-act]').forEach(btn => {
      btn.addEventListener('click', () => {
        const i = Number(btn.dataset.i);
        const act = btn.dataset.act;
        if (act === 'inc') setQty(i, 1);
        else if (act === 'dec') setQty(i, -1);
        else if (act === 'del') removeItem(i);
      });
    });

    const grand = document.getElementById('cartGrand');
    if (grand) grand.textContent = 'JOD ' + total;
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

  function toggleCart(open = true) {
    const drawer = document.getElementById('cartDrawer');
    const overlay = document.getElementById('cartOverlay');
    if (!drawer || !overlay) return;

    if (open) {
      drawer.classList.add('open');
      overlay.classList.add('show');
      drawer.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    } else {
      drawer.classList.remove('open');
      overlay.classList.remove('show');
      drawer.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }
  }

  /* ===== ADD TO CART ===== */
  document.getElementById('pdAdd').addEventListener('click', () => {
    const qty = Math.max(1, Number(qtyInput.value) || 1);
    const cart = getCart();
    const existing = cart.find(it => it.id === p.id);

    if (existing) {
      existing.qty += qty;
    } else {
      cart.push({ id: p.id, sku: p.sku, name: p.name, price: p.price, img: p.images[0], cat: p.cat, qty });
    }

    saveCart(cart);
    renderCart();
    toggleCart(true);

    const btn = document.getElementById('pdAdd');
    const sp = btn.querySelector('span');
    sp.textContent = 'تمت الإضافة ✓';
    setTimeout(() => { sp.textContent = 'أضف إلى السلة'; }, 1500);
  });

  /* ===== CART CONTROLS ===== */
  const cartClose = document.getElementById('cartClose');
  const cartOverlay = document.getElementById('cartOverlay');
  if (cartClose) cartClose.addEventListener('click', () => toggleCart(false));
  if (cartOverlay) cartOverlay.addEventListener('click', () => toggleCart(false));

  updateCount();
  renderCart();

  /* ===== ACCORDION ===== */
  document.getElementById('accDesc').innerHTML = `<p>${p.desc}</p>`;
  
  // ✅ Specs — now handles object/dict format
  if (p.specs && Object.keys(p.specs).length > 0) {
    document.getElementById('accSpec').innerHTML = '<table class="spec-table"><tbody>' +
      Object.entries(p.specs).map(([key, val]) => {
        return `<tr><td>${key}</td><td>${val}</td></tr>`;
      }).join('') +
      '</tbody></table>';
  } else {
    document.getElementById('accSpec').innerHTML = '<p>لا توجد مواصفات متاحة</p>';
  }

  document.getElementById('accAcc').innerHTML = '<ul class="acc-list">' +
    (p.features && p.features.length > 0 ? p.features.map(f => `<li>${f}</li>`).join('') : '<li>لا توجد مميزات</li>') + '</ul>';

  document.getElementById('accReviewsTitle').textContent = `التقييمات (${p.reviews})`;

  const sampleReviews = [
    { name: 'أحمد', stars: 5, text: 'منتج ممتاز وجودة عالية، أنصح بالشراء.' },
    { name: 'ليلى', stars: 4, text: 'جيد جداً وسعر مناسب، التوصيل كان سريعاً.' }
  ].slice(0, Math.min(2, Math.max(1, p.reviews)));

  document.getElementById('accReviews').innerHTML = sampleReviews.map(r => `
    <div class="review">
      <div class="review-top">
        <span class="review-name">${r.name}</span>
        <span class="review-stars">${star(r.stars)}</span>
      </div>
      <p>${r.text}</p>
    </div>`).join('');

  document.querySelectorAll('.acc-head').forEach(head => {
    head.addEventListener('click', () => head.closest('.acc-item').classList.toggle('open'));
  });

  /* ===== RELATED PRODUCTS ===== */
  try {
    const relRes = await fetch('/api/products');
    const allItems = relRes.ok ? await relRes.json() : [];
    const related = allItems
      .filter(item => item.id !== p.id && item.category === p.cat)
      .slice(0, 5);

    if (related.length < 5) {
      allItems
        .filter(item => item.id !== p.id && !related.find(r => r.id === item.id))
        .slice(0, 5 - related.length)
        .forEach(item => related.push(item));
    }

    document.getElementById('relatedGrid').innerHTML = related.map(item => {
      const rPrice = Number(item.price);
      const rOld = item.old_price ? Number(item.old_price) : 0;
      // ✅ حساب الـ badge بناءً على السعر القديم فقط
      let rBadge = '';
      if (rOld > 0 && rOld > rPrice) {
        rBadge = `-${Math.round((1 - rPrice / rOld) * 100)}%`;
      } else if (item.badge) {
        rBadge = item.badge;
      }
      return `
      <a class="product-card" href="/product?id=${item.id}" style="display:block;color:inherit">
        <span class="product-badge"${rBadge ? '' : ' style="display:none"'}>${rBadge}</span>
        <div class="product-img"><img src="${item.image || '/images/default.png'}" alt="${item.name}" /></div>
        <div class="product-body">
          <p class="product-cat">${item.category || ''}</p>
          <h3 class="product-name">${item.name}</h3>
          <div class="product-rating">★★★★★</div>
          <div class="product-foot">
                <div class="product-price">JOD${rPrice} ${rOld && rOld > rPrice ? `<span class="old">JOD${rOld}</span>` : ''}</div>
          </div>
        </div>
      </a>`;
    }).join('');
  } catch (e) {
    console.warn('Related products load failed:', e);
  }

})();
