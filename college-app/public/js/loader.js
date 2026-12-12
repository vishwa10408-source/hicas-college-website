/*
  Brand loader - KEEP UNCHANGED.
  setupBrandLoader() is an exact copy of the function from the old script.js.
  It shows the college logo full-screen for 3 seconds (LOADER_DURATION,
  changed from 0.65-2.2 s at the owner's request on 2026-12-09), then fades
  out and removes itself. Visitors who ask for reduced motion skip the wait.
*/
(() => {
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  function setupBrandLoader() {
    document.querySelector("#preloader")?.remove();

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
    const logo = loader.querySelector("img");

    let finished = false;
    const LOADER_DURATION = 3000; // ms the loader stays on screen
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

    if (logo.complete) {
      close();
    } else {
      logo.addEventListener("load", close, { once: true });
      logo.addEventListener("error", close, { once: true });
    }
    window.setTimeout(close, LOADER_DURATION);
  }

  setupBrandLoader();
})();
