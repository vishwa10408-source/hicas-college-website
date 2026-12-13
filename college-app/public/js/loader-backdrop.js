/*
  Cinematic "HINDUSTHAN" backdrop for the brand loader (styles: css/loader-backdrop.css).
  The layer's markup is sent with the page inside the loader (partials/brand-loader.blade.php);
  this script runs right after loader.js (both load at the start of <body>), measures the
  free space and places the word (and creates the layer only if it is missing). Because the layer is a child
  of .brand-loader, it fades out and is removed together with the loader - the loader's
  timing and logic stay exactly as they are.
*/
(() => {
  const addBackdrop = (loader) => {
    // The layer normally comes with the page (partials/brand-loader.blade.php); create it
    // only if it is missing. Either way, measure and place the word below.
    let layer = loader.querySelector(".brand-loader__backdrop");
    if (!layer) {
      layer = document.createElement("div");
      layer.className = "brand-loader__backdrop";
      layer.setAttribute("aria-hidden", "true"); // decoration only: not read by screen readers
      layer.innerHTML = `
        <span class="brand-loader__dust"></span>
        <span class="brand-loader__streak"></span>
        <span class="brand-loader__streak"></span>
        <span class="brand-loader__streak"></span>
        <span class="brand-loader__word">Hindusthan</span>`; // a span, not a p: loader.css styles every p inside the loader
      loader.prepend(layer);
    }

    // Keep the word in the free space ABOVE the loader so it never sits behind the logo,
    // ring or text. Measured, not guessed, so it works on every screen size.
    const content = loader.querySelector(".brand-loader__content");
    const place = () => {
      if (!content || !loader.isConnected) return;
      const room = content.getBoundingClientRect().top;     // space between screen top and loader
      const gap = Math.max(14, room * 0.1);                 // breathing space above the ring
      // the word box is 1em tall plus ~0.15em for the reflection line under it
      const size = Math.min(window.innerWidth * 0.118, 240, (room - gap * 1.6) / 1.15);
      if (size < 22) {                                      // very short screens: no room, no word
        layer.style.setProperty("--word-size", "0px");
        layer.classList.add("is-wordless");
        return;
      }
      layer.classList.remove("is-wordless");
      layer.style.setProperty("--word-size", `${size.toFixed(1)}px`);
      // centre of the word: as low as possible while its bottom (and line) stay above the gap
      layer.style.setProperty("--word-y", `${(room - gap - size * 0.65).toFixed(1)}px`);
    };
    place();
    window.addEventListener("resize", place);
  };

  const loader = document.querySelector(".brand-loader");
  if (loader) {
    addBackdrop(loader);
    return;
  }
  // fallback, in case the loader appears a moment later: watch the page briefly
  const watcher = new MutationObserver(() => {
    const found = document.querySelector(".brand-loader");
    if (found) {
      watcher.disconnect();
      addBackdrop(found);
    }
  });
  watcher.observe(document.body, { childList: true });
  window.setTimeout(() => watcher.disconnect(), 4000);
})();
