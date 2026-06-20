/* ===== Checkout (reads cart from localStorage; COD only for now) ===== */
const CART_KEY = 'ultralens_cart';
const SHIPPING = 3;

function getCart() {
  try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; }
  catch (e) { return []; }
}

function renderSummary() {
  const cart = getCart();
  const itemsEl = document.getElementById('coItems');
  const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);

  if (cart.length === 0) {
    itemsEl.innerHTML = '<p class="co-empty">سلة التسوق فارغة. <a href="/">تسوق الآن</a></p>';
  } else {
    itemsEl.innerHTML = cart.map(item => `
      <div class="co-item">
        <img src="${item.img}" alt="${item.name}" />
        <div class="co-item-info">
          <h4>${item.name}</h4>
          <span>الكمية: ${item.qty}</span>
        </div>
        <div class="co-item-price">JOD ${item.price * item.qty}</div>
      </div>
    `).join('');
  }

  document.getElementById('coSubtotal').textContent = 'JOD ' + subtotal;
  document.getElementById('coShipping').textContent = cart.length ? 'JOD ' + SHIPPING : 'JOD 0';
  document.getElementById('coTotal').textContent = 'JOD ' + (cart.length ? subtotal + SHIPPING : 0);

  // prefill notes from cart drawer
  const savedNotes = localStorage.getItem('ultralens_notes');
  if (savedNotes) document.getElementById('coNotes').value = savedNotes;
}

renderSummary();

/* ===== Submit order (COD) ===== */
document.getElementById('coForm').addEventListener('submit', async function (e) {
  e.preventDefault();

  const cart = getCart();
  if (cart.length === 0) {
    alert('سلة التسوق فارغة، لا يمكن إتمام الطلب.');
    return;
  }

  const payload = {
    full_name: document.getElementById('fullName').value,
    phone: document.getElementById('phone').value,
    email: document.getElementById('email').value,
    city: document.getElementById('city').value,
    area: document.getElementById('area').value,
    address: document.getElementById('address').value,
    notes: document.getElementById('coNotes').value,
    payment_method: 'cod',
    items: cart.map(item => ({
      sku: item.sku || '',
      name: item.name,
      price: item.price,
      quantity: item.qty,
      cat: item.cat,
      img: item.img,
    })),
    subtotal: cart.reduce((s, i) => s + i.price * i.qty, 0),
    shipping: SHIPPING,
    total: cart.reduce((s, i) => s + i.price * i.qty, 0) + SHIPPING,
  };

  try {
    const response = await fetch('/api/orders', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
      },
      body: JSON.stringify(payload)
    });

    if (!response.ok) {
      const error = await response.json();
      alert(error.message || 'حدث خطأ أثناء إرسال الطلب. حاول مرة أخرى.');
      return;
    }

    const result = await response.json();

    // clear cart
    localStorage.removeItem(CART_KEY);
    localStorage.removeItem('ultralens_notes');

    // show success view
    document.getElementById('coGrid').style.display = 'none';
    document.getElementById('orderNumber').textContent = result.order_number || result.order_id || '—';
    document.getElementById('coSuccess').style.display = 'block';
    window.scrollTo({ top: 0, behavior: 'smooth' });
  } catch (error) {
    console.error(error);
    alert('تعذر إرسال الطلب. تأكد من اتصالك وحاول مرة أخرى.');
  }
});

/* payment option highlight (only COD now, ready for more) */
document.querySelectorAll('.co-pay input').forEach(radio => {
  radio.addEventListener('change', () => {
    document.querySelectorAll('.co-pay').forEach(p => p.classList.remove('active'));
    radio.closest('.co-pay').classList.add('active');
  });
});
