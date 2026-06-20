<div class="cart-overlay" id="cartOverlay"></div>
<aside class="cart-drawer" id="cartDrawer" aria-label="سلة التسوق" aria-hidden="true">
  <div class="cart-head">
    <h2>سلة التسوق</h2>
    <button class="cart-close" id="cartClose" aria-label="إغلاق">
      <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
    </button>
  </div>
  <div class="cart-cols"><span>المنتج</span><span>الإجمالي</span></div>
  <div class="cart-items" id="cartItems"></div>
  <div class="cart-empty" id="cartEmpty">
    <svg viewBox="0 0 24 24" width="54" height="54" fill="none" stroke="currentColor" stroke-width="1.4"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 002 1.6h9.7a2 2 0 002-1.6L23 6H6"/></svg>
    <p>سلة التسوق فارغة</p>
  </div>
  <div class="cart-foot" id="cartFoot">
    <details class="cart-notes">
      <summary>ملاحظات الطلب</summary>
      <textarea id="orderNotes" rows="3" placeholder="أضف ملاحظات خاصة بطلبك..."></textarea>
    </details>
    <div class="cart-total-row">
      <span>الإجمالي التقديري</span>
      <strong id="cartGrand">$0</strong>
    </div>
    <p class="cart-tax">شامل الضريبة. الشحن والخصومات تُحتسب عند إتمام الطلب.</p>
    <a href="/checkout" class="checkout-btn" id="checkoutBtn">إكمال الشراء</a>
  </div>
</aside>