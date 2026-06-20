(function () {
  "use strict";

  const form = document.getElementById("maintForm");
  if (!form) return;

  const switchBtns = document.querySelectorAll(".maint-switch-btn");
  const requestType = document.getElementById("requestType");
  const installBlock = document.getElementById("installBlock");
  const maintenanceBlock = document.getElementById("maintenanceBlock");
  const cameraOptions = document.getElementById("cameraOptions");
  const problemDetails = document.getElementById("problemDetails");
  const alertBox = document.getElementById("maintAlert");
  const submitBtn = document.getElementById("maintSubmit");

  // ✅ Success Modal Elements
  const successOverlay = document.getElementById("maintSuccessOverlay");
  const refNumberEl = document.getElementById("maintRefNumber");
  const typeMessageEl = document.getElementById("maintTypeMsg");

  const ENDPOINT = "/maintenance-request";

  if (window.maintenanceFormInitialized) return;
  window.maintenanceFormInitialized = true;

  function setType(type) {
    requestType.value = type;
    switchBtns.forEach((b) => {
      const active = b.dataset.type === type;
      b.classList.toggle("is-active", active);
      b.setAttribute("aria-selected", active ? "true" : "false");
    });
    const isInstall = type === "camera_installation";
    installBlock.classList.toggle("is-hidden", !isInstall);
    maintenanceBlock.classList.toggle("is-hidden", isInstall);
    hideAlert();
  }

  switchBtns.forEach((btn) => {
    btn.addEventListener("click", () => setType(btn.dataset.type));
  });

  setType(requestType.value);

  function showAlert(msg, kind) {
    alertBox.textContent = msg;
    alertBox.className = "maint-alert show " + kind;
  }

  function hideAlert() {
    alertBox.className = "maint-alert";
  }

  // ✅ Success Modal Functions
  function showSuccessModal(refNumber, requestTypeValue) {
    refNumberEl.textContent = refNumber;
    
    if (requestTypeValue === "camera_installation") {
      typeMessageEl.textContent = "تم تسجيل طلب تركيب الكاميرات بنجاح.";
    } else {
      typeMessageEl.textContent = "تم تسجيل طلب الصيانة بنجاح.";
    }
    
    successOverlay.style.display = "flex";
    document.body.style.overflow = "hidden";
  }

  function closeSuccessModal() {
    successOverlay.style.display = "none";
    document.body.style.overflow = "";
  }

  // Close modal on click outside
  successOverlay.addEventListener("click", (e) => {
    if (e.target === successOverlay) {
      closeSuccessModal();
    }
  });

  // Close modal on button click
  const modalBtn = document.querySelector(".maint-modal-btn");
  if (modalBtn) {
    modalBtn.addEventListener("click", closeSuccessModal);
  }

  function validate() {
    let ok = true;
    const required = form.querySelectorAll("input[required]");
    required.forEach((el) => {
      const empty = !el.value.trim();
      el.classList.toggle("invalid", empty);
      if (empty) ok = false;
    });

    if (requestType.value === "maintenance" && !problemDetails.value.trim()) {
      problemDetails.classList.add("invalid");
      ok = false;
    } else {
      problemDetails.classList.remove("invalid");
    }
    return ok;
  }

  form.addEventListener("input", (e) => {
    if (e.target.classList.contains("invalid")) {
      e.target.classList.remove("invalid");
    }
  });

  let isSubmitting = false;

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    if (isSubmitting) return;

    hideAlert();

    if (!validate()) {
      showAlert("الرجاء تعبئة الحقول المطلوبة بشكل صحيح.", "error");
      return;
    }

    isSubmitting = true;
    submitBtn.classList.add("loading");
    submitBtn.disabled = true;

    const payload = {
      request_type: requestType.value,
      camera_count: requestType.value === "camera_installation"
        ? (cameraOptions.querySelector("input:checked")?.value || null)
        : null,
      details: requestType.value === "maintenance" ? problemDetails.value.trim() : null,
      name: form.name.value.trim(),
      phone: form.phone.value.trim(),
      email: form.email.value.trim() || null,
      city: form.city.value.trim(),
      address: form.address.value.trim() || null,
    };

    const token =
      document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

    try {
      const res = await fetch(ENDPOINT, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-Requested-With": "XMLHttpRequest",
          "X-CSRF-TOKEN": token,
          Accept: "application/json",
        },
        body: JSON.stringify(payload),
      });

      if (!res.ok) {
        const data = await res.json().catch(() => ({}));
        throw new Error(data.message || "تعذّر إرسال الطلب. حاول مرة أخرى.");
      }

      const responseData = await res.json();
      
      // ✅ إظهار success modal
      showSuccessModal(responseData.reference_number, payload.request_type);
      
      form.reset();
      setType("maintenance");

      isSubmitting = false;
      submitBtn.classList.remove("loading");
      submitBtn.disabled = false;

    } catch (err) {
      showAlert(err.message || "حدث خطأ. حاول مرة أخرى.", "error");
      isSubmitting = false;
      submitBtn.classList.remove("loading");
      submitBtn.disabled = false;
    }
  });
})();