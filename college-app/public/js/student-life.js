/*
  Student Corner extras (loaded only by resources/views/pages/student-life.blade.php).
  The banner entrance, scroll reveals and the active-section highlight in the menu bar
  are shared by every page and live in public/js/site.js (part 10). This file adds:
  - .sl-motion on <html>, which turns on the glowing ring around the featured developers
  - a 3D tilt on those two cards toward a mouse pointer
  Visitors who prefer reduced motion, and visitors without JavaScript, get a static page.
*/
(() => {
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
  document.documentElement.classList.add("sl-motion");

  // 3D tilt on the developer cards (mouse only)
  if (!window.matchMedia("(hover: hover) and (pointer: fine)").matches) return;
  document.querySelectorAll(".dev-card").forEach((card) => {
    card.addEventListener("pointermove", (event) => {
      const box = card.getBoundingClientRect();
      const x = (event.clientX - box.left) / box.width - 0.5;
      const y = (event.clientY - box.top) / box.height - 0.5;
      card.style.setProperty("--ry", `${(x * 6).toFixed(2)}deg`);
      card.style.setProperty("--rx", `${(-y * 6).toFixed(2)}deg`);
      card.classList.add("is-tilting");
    });
    card.addEventListener("pointerleave", () => {
      card.classList.remove("is-tilting");
      card.style.removeProperty("--rx");
      card.style.removeProperty("--ry");
    });
  });
})();
