/*
 * Contact page enquiry form (partials/enquiry-form.blade.php).
 * 1. A second click while the form is being sent does nothing (no double enquiries).
 * 2. A live character count under the message (from 80% of the limit).
 * 3. After sending, the success or error message is brought into view and focused.
 * Without JavaScript the form still works; the server repeats every check.
 */
(() => {
  "use strict";

  const form = document.querySelector("[data-enquiry-form]");
  if (!form) return;

  // 1. send once
  form.addEventListener("submit", (event) => {
    if (form.dataset.sending === "1") {
      event.preventDefault();
      return;
    }
    form.dataset.sending = "1";
    const button = form.querySelector('button[type="submit"]');
    const label = form.querySelector("[data-enquiry-label]");
    if (button) {
      button.setAttribute("aria-disabled", "true");
      button.classList.add("is-sending");
      if (label && button.dataset.sending) label.textContent = button.dataset.sending;
    }
  });
  // the browser's own checks run before "submit"; if they fail, nothing is sent and the button stays usable

  // 2. character count
  const message = form.querySelector("[data-enquiry-count]");
  const counter = form.querySelector("[data-enquiry-counter]");
  if (message && counter) {
    const max = Number(message.getAttribute("maxlength")) || 0;
    const update = () => {
      const used = message.value.length;
      counter.hidden = !max || used < max * 0.8;
      counter.textContent = `${used} / ${max}`;
    };
    message.addEventListener("input", update);
    update();
  }

  // 3. show the result message
  const notice = document.querySelector("[data-enquiry-focus]");
  if (notice) {
    const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    window.addEventListener("load", () => {
      notice.scrollIntoView({ block: "center", behavior: reduce ? "auto" : "smooth" });
      notice.focus({ preventScroll: true });
    });
  }
})();
