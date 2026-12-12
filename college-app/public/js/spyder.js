/*
  SPYDER page behaviour (loaded only by resources/views/pages/spyder.blade.php).
  No libraries. Shared behaviour stays in site.js (filters, reveals, counters,
  countdown, photo viewer); the banner's web lines are drawn by CSS once
  part 0 marks the banner live.

  0. Opening        site loader -> SPYDER loader -> page (same order as HiLARICAS)
  1. Rules panels   "View rules" slides open and closed (plain <details> without JS)
  2. Filters        filtered event cards rise in one after another
  3. Schedule line  the timeline fills in as you scroll through the day

  With JavaScript off or reduced motion on, everything is still shown.
*/

// 0. Opening: site loader -> SPYDER loader -> page --------------------------------------------
// The same order and method as the HiLARICAS intro (hilaricas.js part 0):
// - the site loader (loader.js, unchanged) shows first, as on every page;
// - the SPYDER loader (markup in spyder.blade.php, styles in site.css 17) is un-hidden UNDER the
//   site loader at once, so nothing of the page flashes between the two;
// - when the site loader starts leaving, the SPYDER loader plays, then fades into the page and
//   the banner starts its entrance (.sp-hero.is-live).
// A click, a key or a scroll skips it. Reduced motion or no JavaScript: no SPYDER loader.
// It only runs on a full page load (link, refresh, direct URL), never for #section jumps.
(() => {
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const loader = document.querySelector("[data-sp-loader]");
  const hero = document.querySelector(".sp-hero");
  const root = document.documentElement;
  const PLAY_TIME = 2600; // ms the SPYDER loader is on screen after the site loader

  // Run fn once the site loader starts leaving. spyder.js loads before loader.js, which
  // creates that loader, so look for it only after every page script has run.
  const whenScriptsRan = (fn) => {
    if (document.readyState === "complete") fn(); // ("interactive" is too early: loader.js may not have run yet)
    else document.addEventListener("DOMContentLoaded", fn, { once: true });
  };
  const afterSiteLoader = (fn) => whenScriptsRan(() => {
    const siteLoader = document.querySelector(".brand-loader");
    if (!siteLoader) { fn(); return; }
    let done = false;
    const run = () => { if (!done) { done = true; watcher.disconnect(); fn(); } };
    const watcher = new MutationObserver(() => {
      if (!document.body.contains(siteLoader) || siteLoader.classList.contains("is-leaving")) run();
    });
    watcher.observe(siteLoader, { attributes: true, attributeFilter: ["class"] });
    watcher.observe(document.body, { childList: true });
    if (siteLoader.classList.contains("is-leaving")) run();
    window.setTimeout(run, 6000);
  });

  const startHero = () => hero?.classList.add("is-live");

  if (!loader || reduceMotion) {
    loader?.remove();
    afterSiteLoader(startHero);
    return;
  }

  loader.hidden = false;               // under the site loader (z-index 1990 < 2000)
  root.classList.add("sp-loader-on");  // no scrolling behind it
  let finished = false;
  const finish = () => {
    if (finished) return;
    finished = true;
    loader.classList.add("is-leaving");
    root.classList.remove("sp-loader-on");
    startHero();
    window.setTimeout(() => loader.remove(), 800);
  };
  window.setTimeout(finish, 10000); // safety net: it can never stay on screen
  afterSiteLoader(() => {
    loader.classList.add("is-playing");
    window.setTimeout(finish, PLAY_TIME);
    ["pointerdown", "keydown", "wheel", "touchmove"].forEach((type) =>
      window.addEventListener(type, finish, { once: true, passive: true }));
  });
})();

(() => {
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  if (reduceMotion) return; // the plain page already works

  // 1. Rules panels -----------------------------------------------------------------
  document.querySelectorAll(".sp-rules").forEach((details) => {
    const summary = details.querySelector("summary");
    const body = details.querySelector(".sp-rules__body");
    let running = null;
    summary.addEventListener("click", (event) => {
      event.preventDefault();
      running?.cancel();
      if (!details.open) {
        details.open = true;
        running = body.animate([{ height: "0px", opacity: 0 }, { height: `${body.scrollHeight}px`, opacity: 1 }],
          { duration: 380, easing: "cubic-bezier(0.2, 0.7, 0.2, 1)" });
      } else {
        running = body.animate([{ height: `${body.offsetHeight}px`, opacity: 1 }, { height: "0px", opacity: 0 }],
          { duration: 280, easing: "ease-in" });
        running.onfinish = () => { details.open = false; };
      }
    });
  });

  // 2. Filters (site.js part 8 shows and hides the cards first) ----------------------
  const bar = document.querySelector('[data-filter-bar="sp"]');
  const cards = [...document.querySelectorAll(".sp-card")];
  bar?.addEventListener("click", (event) => {
    if (!event.target.closest("button[data-filter]")) return;
    requestAnimationFrame(() => {
      cards.filter((c) => !c.hidden).forEach((card, i) => {
        card.classList.add("is-in");
        card.classList.remove("sp-rise");
        void card.offsetWidth; // restart the animation
        card.style.setProperty("--k", String(i));
        card.classList.add("sp-rise");
      });
    });
  });

  // 3. Schedule line -------------------------------------------------------------------
  const timeline = document.querySelector("[data-sp-timeline]");
  if (timeline) {
    let ticking = false;
    const update = () => {
      ticking = false;
      const box = timeline.getBoundingClientRect();
      const progress = Math.min(1, Math.max(0, (window.innerHeight * 0.7 - box.top) / box.height));
      timeline.style.setProperty("--progress", progress.toFixed(3));
    };
    window.addEventListener("scroll", () => {
      if (!ticking) { ticking = true; requestAnimationFrame(update); }
    }, { passive: true });
    update();
  }
})();
