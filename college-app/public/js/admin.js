// Admin panel helpers. Everything still works without JavaScript; this adds:
// 1. the slide-in sidebar on phones/tablets
// 2. "Are you sure?" before deleting (forms with data-confirm="message")
// 3. a live preview when an image file is chosen (input[data-preview="img-id"])
(() => {
  "use strict";

  // 1. sidebar -----------------------------------------------------------------
  const side = document.querySelector("[data-adm-side]");
  const toggle = document.querySelector("[data-adm-toggle]");
  const scrim = document.querySelector("[data-adm-close]");
  if (side && toggle && scrim) {
    const setOpen = (open) => {
      side.classList.toggle("is-open", open);
      scrim.hidden = !open;
      toggle.setAttribute("aria-expanded", String(open));
    };
    toggle.addEventListener("click", () => setOpen(!side.classList.contains("is-open")));
    scrim.addEventListener("click", () => setOpen(false));
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && side.classList.contains("is-open")) {
        setOpen(false);
        toggle.focus();
      }
    });
  }

  // 2. confirm before delete -----------------------------------------------------
  document.addEventListener("submit", (event) => {
    const form = event.target;
    if (form instanceof HTMLFormElement && form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
      event.preventDefault();
    }
  });

  // 3. image preview -------------------------------------------------------------
  document.querySelectorAll("input[type=file][data-preview]").forEach((input) => {
    const img = document.getElementById(input.dataset.preview);
    if (!img) return;
    input.addEventListener("change", () => {
      const file = input.files && input.files[0];
      if (!file || !file.type.startsWith("image/")) return;
      img.src = URL.createObjectURL(file);
      img.hidden = false;
    });
  });
})();
