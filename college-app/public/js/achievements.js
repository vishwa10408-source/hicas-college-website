/*
  Achievements page: royal-look motion (loaded only by resources/views/pages/achievements.blade.php).
  1. Hero entrance      waits for the brand loader (loader.js, unchanged) to fade out
  2. Staggered reveals  .ry-reveal blocks and the children of .ry-reveal-group rise in one by one
  3. Count-up numbers   [data-count] counts from 0 to its real value (the value is already in
                        the HTML, so without JavaScript the right number is simply shown)
  Filters and the photo viewer stay in site.js. Visitors who prefer reduced motion get a
  static page: nothing here runs for them.
*/
(() => {
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
  if (!("IntersectionObserver" in window)) return;

  const root = document.documentElement;
  root.classList.add("ry-motion");

  // 1. Hero entrance ------------------------------------------------------------
  const hero = document.querySelector(".ry-hero");
  if (hero) {
    const loader = document.querySelector(".brand-loader");
    const go = () => hero.classList.add("is-live");
    if (!loader || !loader.isConnected || loader.classList.contains("is-leaving")) go();
    else {
      const watcher = new MutationObserver(() => {
        if (loader.classList.contains("is-leaving") || !loader.isConnected) {
          watcher.disconnect();
          go();
        }
      });
      watcher.observe(loader, { attributes: true, attributeFilter: ["class"] });
      watcher.observe(document.body, { childList: true });
      window.setTimeout(go, 6000);
    }
  }

  // 3. Count-up (defined first so the reveal observer can start it) --------------
  const countUp = (el) => {
    const target = Number(el.dataset.count);
    if (!Number.isFinite(target) || target <= 0) return;
    const duration = 1600;
    const start = performance.now();
    const step = (now) => {
      const t = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - t, 3); // ease-out: fast start, gentle finish
      el.textContent = String(Math.round(target * eased));
      if (t < 1) window.requestAnimationFrame(step);
    };
    el.textContent = "0";
    window.requestAnimationFrame(step);
  };

  // 2. Staggered reveals ----------------------------------------------------------
  const targets = [...document.querySelectorAll(".ry-reveal")];
  document.querySelectorAll(".ry-reveal-group").forEach((group) => {
    // cards in one row rise left to right: the delay restarts on every row of the grid
    const columns = getComputedStyle(group).gridTemplateColumns.split(" ").filter(Boolean).length || 1;
    [...group.children].forEach((child, i) => {
      child.style.setProperty("--i", String(i % columns));
      targets.push(child);
    });
  });

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add("is-in");
      entry.target.querySelectorAll("[data-count]").forEach(countUp);
      observer.unobserve(entry.target);
    });
  }, { rootMargin: "0px 0px -8% 0px", threshold: 0.12 });
  targets.forEach((el) => observer.observe(el));

  // a link such as /achievements#best-department-2020 shows its card at once
  const fromHash = location.hash && document.getElementById(decodeURIComponent(location.hash.slice(1)));
  if (fromHash) fromHash.classList.add("is-in");
  window.addEventListener("hashchange", () => {
    const el = document.getElementById(decodeURIComponent(location.hash.slice(1)));
    if (el) el.classList.add("is-in");
  });
})();
