/*
  Gallery page behaviour (loaded only by resources/views/pages/gallery.blade.php).
  No libraries. The full-screen photo viewer is in photo-viewer.js (also used by the
  HiLARICAS and SPYDER pages); other pages keep using the simple viewer in site.js.

  1. Loading states        thumbnails shimmer until they have loaded
  2. Hero entrance         waits for the brand loader (loader.js, unchanged)
  3. Staggered reveals     sections and photos fade / slide up into view
  4. Parallax              hero layers and spotlight photos drift while scrolling
  5. 3D tilt               feature photos tilt toward a mouse pointer
  6. Category filters      animated re-flow; /gallery#spyder opens a category
  (7. Full-screen viewer  photo-viewer.js)

  Visitors who ask for reduced motion (prefers-reduced-motion) get the same page
  with every animation switched off. Without JavaScript every photo is visible
  and each one links to its full-size image.
*/
(() => {
  const root = document.documentElement;
  const reduceQuery = window.matchMedia("(prefers-reduced-motion: reduce)");
  const motionOK = () => !reduceQuery.matches;
  const finePointer = window.matchMedia("(hover: hover) and (pointer: fine)").matches;
  const canAnimate = typeof Element.prototype.animate === "function";
  const EASE = "cubic-bezier(0.2, 0.7, 0.2, 1)";
  const $ = (selector, scope = document) => scope.querySelector(selector);
  const $$ = (selector, scope = document) => [...scope.querySelectorAll(selector)];

  root.classList.add("gx-js");
  if (motionOK()) root.classList.add("gx-motion");

  // 1. Loading states -----------------------------------------------------------
  const markLoaded = (img) => img.closest(".gx-tile, .gx-spot")?.classList.add("is-loaded");
  $$(".gx-tile img, .gx-spot img").forEach((img) => {
    if (img.complete && img.naturalWidth) markLoaded(img);
    else {
      img.addEventListener("load", () => markLoaded(img), { once: true });
      img.addEventListener("error", () => markLoaded(img), { once: true });
    }
  });

  // 2. Hero entrance --------------------------------------------------------------
  // The loader covers the page for about 3 seconds; start the hero animation as
  // it fades out so visitors see it (6-second fallback).
  const hero = $(".gx-hero");
  if (hero) {
    const loader = $(".brand-loader");
    const go = () => hero.classList.add("is-live");
    if (!motionOK() || !loader || !loader.isConnected || loader.classList.contains("is-leaving")) go();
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

  // 3. Staggered reveals ----------------------------------------------------------
  const revealables = $$(".gx-reveal, [data-gx-item]");
  if (motionOK() && "IntersectionObserver" in window) {
    const observer = new IntersectionObserver((entries) => {
      entries
        .filter((entry) => entry.isIntersecting)
        .forEach((entry, i) => {
          const el = entry.target;
          if (el.matches("[data-gx-item]")) el.style.setProperty("--stagger", String(Math.min(i, 8)));
          el.classList.add("is-in");
          observer.unobserve(el);
        });
    }, { rootMargin: "0px 0px -6% 0px", threshold: 0.08 });
    revealables.forEach((el) => observer.observe(el));
  } else {
    revealables.forEach((el) => el.classList.add("is-in"));
  }

  // 4. Parallax ---------------------------------------------------------------------
  // [data-parallax="0.1"]: moves at 10% of the scroll speed (hero layers).
  // [data-parallax-inner]: a photo drifting inside its frame (spotlight).
  const layers = $$("[data-parallax]");
  const inners = $$("[data-parallax-inner]");
  if (motionOK() && (layers.length || inners.length)) {
    let queued = false;
    const update = () => {
      queued = false;
      const y = window.scrollY;
      const vh = window.innerHeight;
      if (y < vh * 1.5) {
        layers.forEach((el) => el.style.setProperty("--py", `${(y * parseFloat(el.dataset.parallax)).toFixed(1)}px`));
      }
      inners.forEach((el) => {
        const box = el.parentElement.getBoundingClientRect();
        if (box.bottom < 0 || box.top > vh) return;
        const progress = (box.top + box.height / 2 - vh / 2) / vh; // -1 .. 1
        el.style.setProperty("--py", `${(progress * -28).toFixed(1)}px`);
      });
    };
    const queue = () => {
      if (!queued) {
        queued = true;
        window.requestAnimationFrame(update);
      }
    };
    update();
    window.addEventListener("scroll", queue, { passive: true });
    window.addEventListener("resize", queue);
  }

  // 5. 3D tilt (mouse only) ---------------------------------------------------------
  if (motionOK() && finePointer) {
    $$(".gx-tilt").forEach((card) => {
      card.addEventListener("pointermove", (event) => {
        const box = card.getBoundingClientRect();
        const x = (event.clientX - box.left) / box.width;
        const y = (event.clientY - box.top) / box.height;
        card.style.setProperty("--ry", `${((x - 0.5) * 7).toFixed(2)}deg`);
        card.style.setProperty("--rx", `${((0.5 - y) * 7).toFixed(2)}deg`);
        card.style.setProperty("--gx", `${(x * 100).toFixed(1)}%`);
        card.style.setProperty("--gy", `${(y * 100).toFixed(1)}%`);
        card.classList.add("is-tilting");
      });
      card.addEventListener("pointerleave", () => {
        card.classList.remove("is-tilting");
        card.style.setProperty("--rx", "0deg");
        card.style.setProperty("--ry", "0deg");
      });
    });
  }

  // 6. Category filters -------------------------------------------------------------
  const grid = $("[data-gx-grid]");
  const bar = $("[data-gx-filters]");
  const status = $("[data-gx-status]");
  const items = grid ? $$("[data-gx-item]", grid) : [];
  let applyFilter = () => {};

  if (grid && bar) {
    bar.hidden = false;
    const track = $(".gx-filters__track", bar);
    const ink = $(".gx-filters__ink", bar);
    const buttons = $$("[data-gx-filter]", bar);
    const keys = buttons.map((b) => b.dataset.gxFilter);
    const matches = (el, key) => key === "all" || el.dataset.category === key;
    let run = 0;

    const moveInk = (button) => {
      ink.style.width = `${button.offsetWidth}px`;
      ink.style.transform = `translateX(${button.offsetLeft}px)`;
      // keep the active chip visible when the row scrolls sideways (phones)
      const left = button.offsetLeft - (track.clientWidth - button.offsetWidth) / 2;
      track.scrollTo({ left, behavior: motionOK() ? "smooth" : "auto" });
    };

    // wording comes from the page (data-text-*, edited in the admin panel); the fallback is the original text
    const setStatus = (key, total) => {
      const category = key === "all" ? "" : buttons[keys.indexOf(key)].firstChild.textContent.trim();
      const pattern = key === "all"
        ? status.dataset.textAll || "Showing all {count} photos"
        : (total === 1 ? status.dataset.textOne || "Showing {count} photo in {category}" : status.dataset.textMany || "Showing {count} photos in {category}");
      status.textContent = pattern.replaceAll("{count}", total).replaceAll("{category}", category);
    };

    applyFilter = (key, animate = true) => {
      if (!keys.includes(key)) key = "all";
      const button = buttons[keys.indexOf(key)];
      buttons.forEach((b) => b.setAttribute("aria-pressed", String(b === button)));
      moveInk(button);
      setStatus(key, items.filter((el) => matches(el, key)).length);

      if (!animate || !motionOK() || !canAnimate) {
        items.forEach((el) => {
          el.hidden = !matches(el, key);
          el.classList.add("is-in");
        });
        return;
      }

      const token = ++run;
      items.forEach((el) => el.getAnimations().forEach((a) => a.cancel()));
      const visible = items.filter((el) => !el.hidden);
      const leaving = visible.filter((el) => !matches(el, key));
      const staying = visible.filter((el) => matches(el, key));
      const entering = items.filter((el) => el.hidden && matches(el, key));
      const vh = window.innerHeight;

      // a) photos that do not belong fade out (only the ones on screen animate)
      const exits = leaving
        .filter((el) => {
          const box = el.getBoundingClientRect();
          return box.bottom > 0 && box.top < vh;
        })
        .map((el) => el.animate(
          [{ opacity: 1, transform: "none" }, { opacity: 0, transform: "scale(0.94)" }],
          { duration: 200, easing: "ease-in", fill: "forwards" },
        ).finished.catch(() => {}));

      Promise.all(exits).then(() => {
        if (token !== run) return;
        // b) remember where the remaining photos are, re-flow, then glide them over
        const first = new Map(staying.map((el) => [el, el.getBoundingClientRect()]));
        leaving.forEach((el) => {
          el.hidden = true;
          el.getAnimations().forEach((a) => a.cancel());
        });
        entering.forEach((el) => {
          el.hidden = false;
          el.classList.add("is-in");
        });
        staying.forEach((el) => {
          const a = first.get(el);
          const b = el.getBoundingClientRect();
          const dx = a.left - b.left;
          const dy = a.top - b.top;
          if (Math.abs(dx) < 1 && Math.abs(dy) < 1 && Math.abs(a.width - b.width) < 1) return;
          if ((a.bottom < 0 || a.top > vh) && (b.bottom < 0 || b.top > vh)) return;
          el.animate(
            [
              { transformOrigin: "0 0", transform: `translate(${dx}px, ${dy}px) scale(${a.width / b.width}, ${a.height / b.height})` },
              { transformOrigin: "0 0", transform: "none" },
            ],
            { duration: 560, easing: EASE },
          );
        });
        // c) new photos rise in one after another
        entering
          .filter((el) => el.getBoundingClientRect().top < vh)
          .forEach((el, i) => el.animate(
            [{ opacity: 0, transform: "translateY(26px) scale(0.97)" }, { opacity: 1, transform: "none" }],
            { duration: 600, delay: 80 + Math.min(i, 10) * 50, easing: EASE, fill: "backwards" },
          ));
      });
    };

    const scrollToGrid = () => {
      const offset = bar.getBoundingClientRect().height + (parseFloat(getComputedStyle(root).getPropertyValue("--header-h")) || 72);
      const top = grid.getBoundingClientRect().top + window.scrollY - offset - 16;
      if (Math.abs(window.scrollY - top) > 4) window.scrollTo({ top, behavior: motionOK() ? "smooth" : "auto" });
    };

    buttons.forEach((button) => button.addEventListener("click", () => {
      const key = button.dataset.gxFilter;
      history.replaceState(null, "", key === "all" ? location.pathname + location.search : `#${key}`);
      applyFilter(key);
      if (grid.getBoundingClientRect().top < 0) scrollToGrid();
    }));

    // "View all SPYDER photos" in the spotlight
    $$("[data-gx-jump]").forEach((link) => link.addEventListener("click", (event) => {
      event.preventDefault();
      history.replaceState(null, "", `#${link.dataset.gxJump}`);
      applyFilter(link.dataset.gxJump, false);
      scrollToGrid();
    }));

    // a link such as /gallery#spyder opens the page with that category selected
    const fromHash = decodeURIComponent(location.hash.slice(1));
    applyFilter(keys.includes(fromHash) ? fromHash : "all", false);
    if (keys.includes(fromHash) && fromHash !== "all") window.setTimeout(scrollToGrid, 50);
    window.requestAnimationFrame(() => bar.classList.add("is-ready")); // ink glides from now on
    window.addEventListener("hashchange", () => {
      const key = decodeURIComponent(location.hash.slice(1));
      if (keys.includes(key)) {
        applyFilter(key);
        scrollToGrid();
      }
    });
    const reInk = () => moveInk(buttons.find((b) => b.getAttribute("aria-pressed") === "true"));
    window.addEventListener("resize", reInk);
    document.fonts?.ready.then(reInk); // chip widths change once the web fonts arrive
  }

  // 7. The full-screen viewer lives in photo-viewer.js (shared with the HiLARICAS and SPYDER pages).
})();
