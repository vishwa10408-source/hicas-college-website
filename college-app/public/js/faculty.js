/*
  Faculty page: research profile panels (partials/research-profile.blade.php).
  A "Research profile" link with data-rp-open="rp-ID" opens the matching <dialog> instead of
  leaving the page. Without JavaScript (or without <dialog> support) the link keeps working and
  opens the Vidwan profile in a new tab. Close: the X button, Esc, or a click outside the panel.
*/
(() => {
  document.querySelectorAll("[data-rp-open]").forEach((link) => {
    const panel = document.getElementById(link.dataset.rpOpen);
    if (!panel || typeof panel.showModal !== "function") return;

    link.addEventListener("click", (event) => {
      event.preventDefault();
      panel.showModal();
    });
    // focus goes back to the link when the panel closes (native <dialog> behaviour), nothing else to restore
  });

  document.querySelectorAll("dialog.rp").forEach((panel) => {
    panel.querySelector("[data-rp-close]")?.addEventListener("click", () => panel.close());
    // a click on the dark backdrop (outside the panel box) closes it
    panel.addEventListener("click", (event) => {
      if (event.target !== panel) return;
      const box = panel.getBoundingClientRect();
      const inside = event.clientX >= box.left && event.clientX <= box.right && event.clientY >= box.top && event.clientY <= box.bottom;
      if (!inside) panel.close();
    });
  });
})();
