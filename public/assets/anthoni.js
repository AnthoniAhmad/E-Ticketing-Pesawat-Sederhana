// Minimal JS helpers (vanilla)
(function () {
  const el = document.querySelector("[data-autofocus]");
  if (el && typeof el.focus === "function") el.focus();

  document.querySelectorAll("[data-password-toggle]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const wrap = btn.closest(".field-password");
      const input = wrap && wrap.querySelector("input");
      if (!input) return;
      const show = input.type === "password";
      input.type = show ? "text" : "password";
      btn.setAttribute("aria-pressed", show ? "true" : "false");
      btn.setAttribute("aria-label", show ? "Sembunyikan password" : "Tampilkan password");
      const showIcon = btn.querySelector("[data-icon-show]");
      const hideIcon = btn.querySelector("[data-icon-hide]");
      if (showIcon && hideIcon) {
        showIcon.style.display = show ? "none" : "block";
        hideIcon.style.display = show ? "block" : "none";
      }
    });
  });

  document.querySelectorAll("[data-pay-dest]").forEach((root) => {
    const detail = root.querySelector("[data-detail]");
    const hidden = root.querySelector("[data-pay-dest-input]");

    function syncTab() {
      const checked = root.querySelector('input[name="pay_method_ui"]:checked');
      const v = checked ? checked.value : "bank";
      root.classList.toggle("is-ewallet", v === "ewallet");
    }

    function showDetail(btn) {
      if (!detail || !btn) return;
      const an = btn.getAttribute("data-account-name") || "";
      const num = btn.getAttribute("data-account-number") || "";
      const nameEl = detail.querySelector('[data-field="account-name"]');
      const numEl = detail.querySelector('[data-field="account-number"]');
      if (nameEl) nameEl.textContent = an;
      if (numEl) numEl.textContent = num;
      detail.hidden = false;
      root.querySelectorAll(".pay-dest__item").forEach((b) => b.classList.remove("is-active"));
      btn.classList.add("is-active");
      const pid = btn.getAttribute("data-id") || "";
      if (hidden) hidden.value = pid;
      const uploadA =
        root.parentElement && root.parentElement.querySelector("[data-pay-upload-link]");
      if (uploadA && uploadA.dataset.base) {
        uploadA.href = uploadA.dataset.base + "?payment_destination_id=" + encodeURIComponent(pid);
      }
    }

    root.querySelectorAll('input[name="pay_method_ui"]').forEach((r) => {
      r.addEventListener("change", () => {
        syncTab();
        if (detail) detail.hidden = true;
        if (hidden) hidden.value = "";
        root.querySelectorAll(".pay-dest__item").forEach((b) => b.classList.remove("is-active"));
        const uploadA =
          root.parentElement && root.parentElement.querySelector("[data-pay-upload-link]");
        if (uploadA && uploadA.dataset.base) {
          uploadA.href = uploadA.dataset.base;
        }
      });
    });

    root.querySelectorAll(".pay-dest__item").forEach((btn) => {
      btn.addEventListener("click", () => showDetail(btn));
    });

    syncTab();

    const pre = hidden && hidden.value ? String(hidden.value).trim() : "";
    if (pre) {
      const btn = root.querySelector('.pay-dest__item[data-id="' + pre.replace(/"/g, "") + '"]');
      if (btn) showDetail(btn);
    }
  });
})();
