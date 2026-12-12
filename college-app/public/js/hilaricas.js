/*
  HiLARICAS page behaviour (loaded only by resources/views/pages/hilaricas.blade.php).
  No libraries. Shared behaviour stays in site.js: category filters (part 8),
  scroll reveals (part 10), number counters (part 11) and the photo viewer.

  0. Brand intro     after the site loader, the official logo is revealed in the centre,
                     then the page appears (this page only)
  1. Hero video      a short silent cut of the official video plays behind the title
  2. Parallax        the hero picture drifts slower than the page
  3. Filters         filtered cards pop in one after another; a status line says what shows
  4. Category tiles  a tile in "Highlights" selects its filter
  5. Event details   "View details" opens a dialog (without JS the card's <details> expands)
  6. Image fallback  a missing event picture is replaced by a fest photo

  Everything is optional: with JavaScript off, or reduced motion on, the page is
  complete and readable.
*/
(() => {
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  // Run fn once the brand loader (loader.js, unchanged) has finished, like site.js does.
  // This file loads before loader.js, which creates the loader, so the lookup waits
  // until every page script has run (DOMContentLoaded).
  const whenScriptsRan = (fn) => {
    if (document.readyState === "complete") fn();
    else document.addEventListener("DOMContentLoaded", fn, { once: true });
  };
  const afterLoader = (fn) => whenScriptsRan(() => {
    const loader = document.querySelector(".brand-loader");
    if (!loader) { fn(); return; }
    let done = false;
    const run = () => { if (!done) { done = true; watcher.disconnect(); fn(); } };
    const watcher = new MutationObserver(() => {
      if (!document.body.contains(loader) || loader.classList.contains("is-leaving")) run();
    });
    watcher.observe(loader, { attributes: true, attributeFilter: ["class"] });
    watcher.observe(document.body, { childList: true });
    if (loader.classList.contains("is-leaving")) run();
    window.setTimeout(run, 6000);
  });

  // 0. Brand intro --------------------------------------------------------------------
  // Shown under the loader as soon as this script runs, so nothing of the page flashes
  // between the two. It plays when the loader starts leaving, then fades into the page.
  // A click, a key or a scroll skips it. Not shown with reduced motion.
  const hero = document.querySelector(".hx-hero");
  const intro = document.querySelector("[data-hx-intro]");
  const root = document.documentElement;
  const heroStart = [];
  let heroStarted = false;
  const startHero = () => {
    if (heroStarted) return;
    heroStarted = true;
    hero?.classList.add("is-live");
    heroStart.forEach((fn) => fn());
  };
  // run fn when the page hands over from the intro (at once if that already happened)
  const onHeroStart = (fn) => (heroStarted ? fn() : heroStart.push(fn));

  if (intro && !reduceMotion) {
    intro.hidden = false;
    root.classList.add("hx-intro-on");
    let finished = false;
    const finish = () => {
      if (finished) return;
      finished = true;
      intro.classList.add("is-leaving");
      root.classList.remove("hx-intro-on");
      startHero();
      window.setTimeout(() => intro.remove(), 800);
    };
    window.setTimeout(finish, 10000); // safety net: the intro can never stay on screen
    afterLoader(() => {
      intro.classList.add("is-playing");
      window.setTimeout(finish, 2700); // logo 1.2s + light sweep + tagline, then hand over
      ["pointerdown", "keydown", "wheel", "touchmove"].forEach((type) =>
        window.addEventListener(type, finish, { once: true, passive: true }));
    });
  } else {
    afterLoader(startHero);
  }

  // 1. Hero video -------------------------------------------------------------------
  // Only on wide screens, without data saver or reduced motion: phones keep the photo.
  const video = document.querySelector("[data-hx-video]");
  const saveData = navigator.connection && navigator.connection.saveData;
  if (video && !reduceMotion && !saveData && window.innerWidth >= 700) {
    video.addEventListener("playing", () => video.classList.add("is-playing"), { once: true });
    onHeroStart(() => { // once the intro has handed over to the page
      video.preload = "auto";
      const attempt = video.play();
      if (attempt) attempt.catch(() => {}); // autoplay refused: the photo simply stays
    });
  }

  // 2. Parallax ---------------------------------------------------------------------------
  const layers = [...document.querySelectorAll(".hx-hero [data-parallax]")];
  if (layers.length && !reduceMotion) {
    let ticking = false;
    const update = () => {
      ticking = false;
      const y = window.scrollY;
      if (y > hero.offsetHeight) return; // hero is off screen: nothing to move
      layers.forEach((el) => { el.style.translate = `0 ${(y * Number(el.dataset.parallax)).toFixed(1)}px`; });
    };
    window.addEventListener("scroll", () => {
      if (!ticking) { ticking = true; requestAnimationFrame(update); }
    }, { passive: true });
  }

  // 3. Filters (site.js part 8 shows and hides the cards; this adds the motion and status) --
  const bar = document.querySelector('[data-filter-bar="hx"]');
  const status = document.querySelector("[data-hx-status]");
  const cards = [...document.querySelectorAll(".hx-card")];
  const describe = () => {
    const pressed = bar.querySelector('button[aria-pressed="true"]');
    const shown = cards.filter((c) => !c.hidden).length;
    const label = pressed && pressed.dataset.filter !== "all" ? ` ${pressed.firstChild.textContent.trim()}` : "";
    status.textContent = `Showing ${shown}${label} ${shown === 1 ? "event" : "events"}`;
  };
  if (bar && status) {
    bar.addEventListener("click", (event) => {
      if (!event.target.closest("button[data-filter]")) return;
      requestAnimationFrame(() => { // after site.js has applied the filter
        describe();
        if (reduceMotion) return;
        cards.filter((c) => !c.hidden).forEach((card, i) => {
          card.classList.add("is-in"); // no waiting for the scroll reveal
          card.classList.remove("hx-pop");
          void card.offsetWidth; // restart the animation
          card.style.setProperty("--k", String(Math.min(i, 8)));
          card.classList.add("hx-pop");
        });
      });
    });
    requestAnimationFrame(describe);
  }

  // 4. Category tiles ---------------------------------------------------------------------------
  document.querySelectorAll("[data-hx-filter]").forEach((tile) => {
    tile.addEventListener("click", () => {
      bar?.querySelector(`button[data-filter="${tile.dataset.hxFilter}"]`)?.click();
    });
  });

  // 5. Event details dialog -------------------------------------------------------------------------
  const modal = document.querySelector("[data-hx-modal]");
  if (modal && typeof HTMLDialogElement === "function") {
    const img = modal.querySelector("[data-hx-modal-img]");
    const cat = modal.querySelector("[data-hx-modal-cat]");
    const title = modal.querySelector("[data-hx-modal-title]");
    const content = modal.querySelector("[data-hx-modal-content]");
    const media = modal.querySelector(".hx-modal__media");
    let closing = false;

    const open = (card) => {
      const cardImg = card.querySelector(".hx-card__media img");
      img.src = cardImg.currentSrc || cardImg.src;
      img.alt = cardImg.alt;
      media.classList.toggle("is-contain", card.querySelector(".hx-card__media--contain") !== null);
      cat.innerHTML = card.querySelector(".hx-card__cat").innerHTML;
      const heading = card.querySelector("h3");
      title.innerHTML = heading.innerHTML;
      if (heading.lang) title.lang = heading.lang; else title.removeAttribute("lang");
      const english = card.querySelector(".hx-card__english");
      content.replaceChildren(...(english ? [english.cloneNode(true)] : []), card.querySelector(".hx-detail").cloneNode(true));
      // links inside the dialog (e.g. "general rules") close it first
      content.querySelectorAll('a[href^="#"]').forEach((a) => a.addEventListener("click", () => close()));
      modal.showModal();
      modal.scrollTop = 0;
      requestAnimationFrame(() => modal.classList.add("is-open"));
      history.replaceState(null, "", `#${card.id}`);
    };

    const close = () => {
      if (closing || !modal.open) return;
      closing = true;
      modal.classList.remove("is-open");
      window.setTimeout(() => { modal.close(); closing = false; }, reduceMotion ? 0 : 260);
      history.replaceState(null, "", "#events");
    };

    cards.forEach((card) => {
      card.querySelector(".hx-more summary").addEventListener("click", (event) => {
        event.preventDefault(); // the dialog replaces the inline expand
        open(card);
      });
    });
    modal.querySelector("[data-hx-close]").addEventListener("click", close);
    modal.addEventListener("cancel", (event) => { event.preventDefault(); close(); }); // Esc
    modal.addEventListener("click", (event) => { if (event.target === modal) close(); }); // backdrop

    // /hilaricas#event-reels opens that event once the loader has gone
    const fromHash = document.getElementById(decodeURIComponent(location.hash.slice(1)));
    if (fromHash && fromHash.classList.contains("hx-card")) onHeroStart(() => open(fromHash));
  }

  // 6. Image fallback ---------------------------------------------------------------------------------
  document.querySelectorAll("img[data-fallback]").forEach((pic) => {
    const swap = () => { if (pic.src !== pic.dataset.fallback) pic.src = pic.dataset.fallback; };
    if (pic.complete && pic.naturalWidth === 0 && pic.getAttribute("src")) swap();
    else pic.addEventListener("error", swap, { once: true });
  });
})();
