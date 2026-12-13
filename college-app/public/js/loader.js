/*
  Brand loader - look and animations unchanged (styles: css/loader.css).
  The loader markup is now sent with the page (resources/views/partials/brand-loader.blade.php,
  first thing in <body>), so it is visible from the very first paint. Before 2026-12-13 this
  script created it, and because the script ran only after the whole page had been read,
  the page content could flash on screen first and the loader then covered it again.

  This script now:
  - uses the loader already in the page (and only creates it, as before, if it is missing);
  - keeps it on screen for at least 3 seconds (LOADER_DURATION, the owner's choice of 2026-12-09)
    AND until the page has fully loaded (window "load"), whichever comes later;
  - never longer than LOADER_MAX, so a slow or broken image can never trap a visitor
    (the page scripts that wait for the loader also give up after 6 seconds);
  - then fades it out and removes it. It is never shown again on that page.
  Visitors who ask for reduced motion skip the 3-second minimum.
*/
(() => {
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  function createLoader() {
    const loader = document.createElement("div");
    loader.className = "brand-loader";
    loader.setAttribute("role", "status");
    loader.setAttribute("aria-live", "polite");
    loader.setAttribute("aria-label", "Loading Hindusthan College website");
    loader.innerHTML = `
      <div class="brand-loader__content">
        <div class="brand-loader__mark">
          <span class="brand-loader__orbit" aria-hidden="true"></span>
          <img src="/assets/images/hindusthan_logo.png" alt="Hindusthan College of Arts &amp; Science">
        </div>
        <p class="brand-loader__caption">A tradition of excellence</p>
        <div class="brand-loader__progress" aria-hidden="true"><span></span></div>
        <p class="brand-loader__status">Preparing your experience<span></span></p>
      </div>`;
    document.body.prepend(loader);
    return loader;
  }

  function setupBrandLoader() {
    document.querySelector("#preloader")?.remove();

    const loader = document.querySelector(".brand-loader") || createLoader();

    let finished = false;
    const LOADER_DURATION = 3000; // ms the loader stays on screen (at least)
    const LOADER_MAX = 6000;      // ms: safety limit, even if the page is still loading
    const minimumDisplay = reducedMotion ? 0 : LOADER_DURATION;
    const startTime = performance.now();
    const close = () => {
      if (finished) return;
      finished = true;
      window.setTimeout(() => {
        loader.classList.add("is-leaving");
        window.setTimeout(() => loader.remove(), reducedMotion ? 0 : 550);
      }, Math.max(0, minimumDisplay - (performance.now() - startTime)));
    };

    if (document.readyState === "complete") {
      close();
    } else {
      window.addEventListener("load", close, { once: true });
    }
    window.setTimeout(close, LOADER_MAX);
  }

  setupBrandLoader();
})();
