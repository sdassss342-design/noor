
<section class="maint" id="maintenance" dir="rtl">
  <div class="container">

    {{-- العنوان --}}
    <div class="maint-head">
      <span class="maint-badge">خدمة سريعة</span>
      <h2 class="maint-title">اطلب صيانة أو تركيب كاميرات</h2>
      <p class="maint-sub">عبّي النموذج وفريقنا رح يتواصل معك بأسرع وقت</p>
    </div>

    {{-- مبدّل نوع الطلب --}}
    <div class="maint-switch" role="tablist" aria-label="نوع الطلب">  
      <button type="button" class="maint-switch-btn is-active" data-type="maintenance" role="tab" aria-selected="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 1 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
        طلب صيانة
      </button>
      <button type="button" class="maint-switch-btn" data-type="camera_installation" role="tab" aria-selected="false">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
        تركيب كاميرات
      </button>
    </div>

    {{-- النموذج --}}
    <form class="maint-form" id="maintForm" novalidate>
      <input type="hidden" name="request_type" id="requestType" value="maintenance">

      {{-- ▼ حقول التركيب ▼ --}}
      <div class="maint-block is-hidden" id="installBlock">
        <label class="maint-label">عدد الكاميرات المطلوبة</label>
        <div class="maint-options" id="cameraOptions">
          <label class="maint-option">
            <input type="radio" name="camera_count" value="4" checked>
            <span class="maint-option-card"><strong>٤</strong><small>كاميرات</small></span>
          </label>
          <label class="maint-option">
            <input type="radio" name="camera_count" value="8">
            <span class="maint-option-card"><strong>٨</strong><small>كاميرات</small></span>
          </label>
          <label class="maint-option">
            <input type="radio" name="camera_count" value="16">
            <span class="maint-option-card"><strong>١٦</strong><small>كاميرا</small></span>
          </label>
          <label class="maint-option">
            <input type="radio" name="camera_count" value="more">
            <span class="maint-option-card"><strong>+</strong><small>أكثر من ذلك</small></span>
          </label>
        </div>
      </div>

      {{-- ▼ حقول الصيانة ▼ --}}
      <div class="maint-block" id="maintenanceBlock">
        <label class="maint-label" for="problemDetails">تفاصيل المشكلة / الصيانة المطلوبة</label>
        <textarea class="maint-textarea" id="problemDetails" name="details" rows="4"
          placeholder="اكتب وصف المشكلة، نوع الجهاز، وأي تفاصيل تساعدنا..."></textarea>
      </div>

      {{-- المعلومات الشخصية --}}
      <div class="maint-grid">
        <div class="maint-field">
          <label class="maint-label" for="fullName">الاسم الكامل <span class="req">*</span></label>
          <input type="text" id="fullName" name="name" placeholder="مثال: أحمد محمد" required>
        </div>
        <div class="maint-field">
          <label class="maint-label" for="phone">رقم الهاتف <span class="req">*</span></label>
          <input type="tel" id="phone" name="phone" placeholder="07XXXXXXXX" required>
        </div>
        <div class="maint-field">
          <label class="maint-label" for="email">البريد الإلكتروني</label>
          <input type="email" id="email" name="email" placeholder="example@mail.com">
        </div>
        <div class="maint-field">
          <label class="maint-label" for="city">المدينة / المنطقة <span class="req">*</span></label>
          <input type="text" id="city" name="city" placeholder="مثال: عمّان - تلاع العلي" required>
        </div>
        <div class="maint-field maint-field-full">
          <label class="maint-label" for="address">العنوان بالتفصيل</label>
          <input type="text" id="address" name="address" placeholder="اسم الشارع، رقم البناية، أقرب نقطة دالة">
        </div>
      </div>

      {{-- رسالة الحالة --}}
      <div class="maint-alert" id="maintAlert" role="status" aria-live="polite"></div>

      {{-- زر الإرسال --}}
      <button type="submit" class="maint-submit" id="maintSubmit">
        <span class="maint-submit-text">إرسال الطلب</span>
        <svg class="maint-spinner" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
      </button>
    </form>


      <!-- ✅ Success Modal -->
      <div class="maint-modal-overlay" id="maintSuccessOverlay" style="display:none;">
        <div class="maint-success-modal">
          <div class="maint-check">
            <svg viewBox="0 0 24 24" width="50" height="50" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
          </div>
          <h2>تم استلام طلبك بنجاح!</h2>
          <p>رقم الطلب: <strong id="maintRefNumber"></strong></p>
          <p class="maint-success-note">
            <span id="maintTypeMsg"></span>
            سيتواصل معنا فريقنا معك قريباً.
          </p>
          <a href="/" class="maint-submit maint-modal-btn">العودة إلى المتجر</a>
        </div>
      </div>

      <!-- ✅ Error Modal -->
      <div class="maint-modal-overlay maint-error-overlay" id="maintErrorOverlay" style="display:none;">
        <div class="maint-error-modal">
          <button class="maint-error-close" id="maintErrorClose" aria-label="إغلاق">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
          </button>
          <div id="maintErrorMsg"></div>
          <button class="maint-submit maint-error-btn" id="maintErrorClose2">حاول مرة أخرى</button>
        </div>
      </div>

  </div>
</section>

<script src="{{ asset('js/maintenance.js') }}?v={{ filemtime(public_path('js/maintenance.js')) }}"></script>
