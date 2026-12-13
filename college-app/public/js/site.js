/*
  Site behaviour for the B.Sc. IT department website (no libraries needed).
  1. Header shadow once the page is scrolled
  2. Mobile menu: open/close button, Escape key, click outside, link click
  3. Gallery: click a photo to view it larger in a <dialog> (with previous / next)
  4. Home cover: orange dots that trail the mouse pointer
  5. Career filter (home)            6. Cover waits for the loader
  7. "More" menu in the header       8. Category filters (gallery, achievements)
  9. Event countdown                10. Motion: banner entrance, scroll reveals,
                                         active section in a page's menu bar
 11. Number counters                12. "Read more" for long texts (about: management)
  Every page works without JavaScript too - this only adds comfort.
*/
(() => {
  // 1. Header shadow ----------------------------------------------------------
  const header = document.querySelector("[data-site-header]");
  if (header) {
    const onScroll = () => header.classList.toggle("is-scrolled", window.scrollY > 8);
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  // 2. Mobile menu ------------------------------------------------------------
  const toggle = document.querySelector("[data-nav-toggle]");
  const nav = document.querySelector("[data-nav]");

  if (toggle && nav) {
    const setOpen = (open) => {
      nav.classList.toggle("is-open", open);
      toggle.setAttribute("aria-expanded", String(open));
    };

    toggle.addEventListener("click", () => setOpen(!nav.classList.contains("is-open")));

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && nav.classList.contains("is-open")) {
        setOpen(false);
        toggle.focus();
      }
    });

    document.addEventListener("click", (event) => {
      if (nav.classList.contains("is-open") && !nav.contains(event.target) && !toggle.contains(event.target)) {
        setOpen(false);
      }
    });

    nav.querySelectorAll("a").forEach((link) => link.addEventListener("click", () => setOpen(false)));

    // Close the mobile menu if the window is widened to the desktop layout
    window.matchMedia("(min-width: 1280px)").addEventListener("change", (event) => {
      if (event.matches) setOpen(false);
    });
  }

  // 3. Gallery viewer ---------------------------------------------------------
  // Every [data-gallery] block (gallery page, achievement photos, event poster)
  // shares one viewer. Previous / next (buttons or arrow keys) move through the
  // photos of the same block, skipping any that a filter has hidden.
  const galleries = document.querySelectorAll("[data-gallery]");
  if (galleries.length && typeof HTMLDialogElement === "function") {
    const arrow = (d) => `<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="${d}"/></svg>`;
    const dialog = document.createElement("dialog");
    dialog.className = "lightbox";
    dialog.setAttribute("aria-label", "Photo viewer");
    dialog.innerHTML = `
      <div class="lightbox__stage">
        <img alt="">
        <button type="button" class="lightbox__nav lightbox__nav--prev" aria-label="Previous photo">${arrow("m15 18-6-6 6-6")}</button>
        <button type="button" class="lightbox__nav lightbox__nav--next" aria-label="Next photo">${arrow("m9 18 6-6-6-6")}</button>
      </div>
      <div class="lightbox__bar">
        <span></span>
        <span class="lightbox__count"></span>
        <button type="button" class="lightbox__close" aria-label="Close photo">
          <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
      </div>`;
    document.body.append(dialog);

    const image = dialog.querySelector("img");
    const caption = dialog.querySelector(".lightbox__bar span");
    const counter = dialog.querySelector(".lightbox__count");
    const prev = dialog.querySelector(".lightbox__nav--prev");
    const next = dialog.querySelector(".lightbox__nav--next");
    let list = [];
    let index = 0;

    // buttons of one gallery block that are currently visible
    const visibleButtons = (block) =>
      [...block.querySelectorAll("button[data-full]")].filter((b) => !b.closest("[hidden]"));

    const show = (i) => {
      index = (i + list.length) % list.length;
      const button = list[index];
      const thumb = button.querySelector("img");
      image.src = button.dataset.full;
      image.alt = thumb ? thumb.alt : "";
      caption.textContent = button.dataset.caption || "";
      counter.textContent = list.length > 1 ? `${index + 1} / ${list.length}` : "";
      prev.hidden = next.hidden = list.length < 2;
    };

    document.querySelectorAll("[data-gallery] button[data-full]").forEach((button) => {
      button.addEventListener("click", () => {
        list = visibleButtons(button.closest("[data-gallery]"));
        show(list.indexOf(button));
        dialog.showModal();
      });
    });

    prev.addEventListener("click", () => show(index - 1));
    next.addEventListener("click", () => show(index + 1));
    dialog.addEventListener("keydown", (event) => {
      if (event.key === "ArrowLeft") show(index - 1);
      if (event.key === "ArrowRight") show(index + 1);
    });
    dialog.querySelector(".lightbox__close").addEventListener("click", () => dialog.close());
    // click on the dark backdrop closes the viewer
    dialog.addEventListener("click", (event) => {
      if (event.target === dialog) dialog.close();
    });
  }

  // 4. Cursor trail on the home cover ---------------------------------------
  // Only for a real mouse (not touch), and not when the visitor asked for
  // reduced motion. About once per frame (16 ms) a small burst of dots is
  // scattered around the pointer; each dot removes itself when its fade-out
  // animation ends, and MAX_DOTS caps how many can exist at once.
  const trailArea = document.querySelector("[data-cursor-trail]");
  const finePointer = window.matchMedia("(pointer: fine)").matches;
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const DOTS_PER_MOVE = 4;
  const MAX_DOTS = 160;

  if (trailArea && finePointer && !reduceMotion) {
    let last = 0;
    let liveDots = 0;
    trailArea.addEventListener("pointermove", (event) => {
      const now = performance.now();
      if (now - last < 16) return;
      last = now;

      const box = trailArea.getBoundingClientRect();
      const x = event.clientX - box.left;
      const y = event.clientY - box.top;

      for (let i = 0; i < DOTS_PER_MOVE && liveDots < MAX_DOTS; i++) {
        const dot = document.createElement("span");
        dot.className = "cursor-dot";
        dot.setAttribute("aria-hidden", "true");
        dot.style.left = `${x + (Math.random() - 0.5) * 18}px`;
        dot.style.top = `${y + (Math.random() - 0.5) * 18}px`;
        dot.style.setProperty("--size", `${3 + Math.random() * 7}px`);
        dot.style.setProperty("--dx", `${(Math.random() - 0.5) * 40}px`);
        dot.style.setProperty("--dy", `${8 + Math.random() * 30}px`);
        dot.addEventListener("animationend", () => { dot.remove(); liveDots--; }, { once: true });
        trailArea.append(dot);
        liveDots++;
      }
    });
  }

  // 5. Career filter on the home page ----------------------------------------
  // The tabs are hidden in the HTML and only shown here, so visitors without
  // JavaScript simply see every career card.
  const careerFilter = document.querySelector("[data-career-filter]");
  const careerGrid = document.querySelector("[data-career-grid]");

  if (careerFilter && careerGrid) {
    const buttons = careerFilter.querySelectorAll("button[data-track]");
    const cards = careerGrid.querySelectorAll(".career-card");
    careerFilter.hidden = false;

    buttons.forEach((button) => {
      button.addEventListener("click", () => {
        const track = button.dataset.track;
        buttons.forEach((b) => b.setAttribute("aria-pressed", String(b === button)));
        cards.forEach((card) => {
          card.hidden = track !== "all" && card.dataset.track !== track;
        });
      });
    });
  }

  // Runs fn once the brand loader (loader.js, unchanged) starts fading out - at once
  // if there is no loader - with a 6-second fallback so content always appears.
  const afterLoader = (fn) => {
    const brandLoader = document.querySelector(".brand-loader");
    if (!brandLoader || !brandLoader.isConnected || brandLoader.classList.contains("is-leaving")) {
      fn();
      return;
    }
    let done = false;
    const run = () => {
      if (done) return;
      done = true;
      watcher.disconnect();
      fn();
    };
    const watcher = new MutationObserver(() => {
      if (brandLoader.classList.contains("is-leaving") || !brandLoader.isConnected) run();
    });
    watcher.observe(brandLoader, { attributes: true, attributeFilter: ["class"] });
    watcher.observe(document.body, { childList: true });
    window.setTimeout(run, 6000);
  };

  // 6. Home cover opening effect waits for the brand loader -----------------
  // The loader (loader.js, unchanged) covers the page for about 3 seconds.
  // Hold the cover's opening animations (.is-waiting) until the loader
  // starts fading out, so visitors actually see them. A 6-second fallback
  // makes sure the cover always appears.
  const intro = document.querySelector(".brand-intro");
  const loader = document.querySelector(".brand-loader");

  if (intro && loader && loader.isConnected && !loader.classList.contains("is-leaving")) {
    intro.classList.add("is-waiting");
    afterLoader(() => intro.classList.remove("is-waiting"));
  }

  // 7. "More" menu ---------------------------------------------------------------
  // CSS already opens it on hover and keyboard focus; the button adds click /
  // tap support and keeps aria-expanded correct for screen readers.
  document.querySelectorAll("[data-nav-more]").forEach((more) => {
    const button = more.querySelector("button");
    const setOpen = (open) => {
      more.classList.toggle("is-open", open);
      button.setAttribute("aria-expanded", String(open));
    };
    button.addEventListener("click", () => setOpen(!more.classList.contains("is-open")));
    document.addEventListener("click", (event) => {
      if (!more.contains(event.target)) setOpen(false);
    });
    more.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && more.classList.contains("is-open")) {
        setOpen(false);
        button.focus();
      }
    });
  });

  // 8. Category filters ----------------------------------------------------------
  // <div data-filter-bar="name" hidden> with buttons data-filter="key" ("all" shows
  // everything) controls the [data-filter-item] elements inside the matching
  // [data-filter-scope="name"]. Items list their keys in data-category
  // (space-separated). A [data-filter-section] (e.g. one year) hides itself
  // when none of its items are visible. Without JavaScript everything shows.
  document.querySelectorAll("[data-filter-bar]").forEach((bar) => {
    const scope = document.querySelector(`[data-filter-scope="${bar.dataset.filterBar}"]`);
    if (!scope) return;
    const buttons = bar.querySelectorAll("button[data-filter]");
    const items = scope.querySelectorAll("[data-filter-item]");
    const sections = scope.querySelectorAll("[data-filter-section]");
    bar.hidden = false;

    const apply = (key) => {
      buttons.forEach((b) => b.setAttribute("aria-pressed", String(b.dataset.filter === key)));
      items.forEach((item) => {
        item.hidden = key !== "all" && !item.dataset.category.split(" ").includes(key);
      });
      sections.forEach((section) => {
        section.hidden = !section.querySelector("[data-filter-item]:not([hidden])");
      });
    };

    buttons.forEach((button) => button.addEventListener("click", () => apply(button.dataset.filter)));

    // a link such as /gallery#spyder opens the page with that filter selected
    const fromHash = decodeURIComponent(window.location.hash.slice(1));
    if ([...buttons].some((b) => b.dataset.filter === fromHash)) apply(fromHash);
  });

  // 9. Event countdown -------------------------------------------------------------
  // <div data-countdown="2026-09-09T09:30:00+05:30" hidden> with four <strong>
  // elements (days, hours, minutes, seconds). Shown only while the date is ahead.
  document.querySelectorAll("[data-countdown]").forEach((box) => {
    const target = Date.parse(box.dataset.countdown);
    const parts = box.querySelectorAll("strong");
    if (Number.isNaN(target) || parts.length !== 4) return;

    const tick = () => {
      const left = target - Date.now();
      if (left <= 0) {
        box.hidden = true;
        return false;
      }
      const values = [left / 864e5, (left / 36e5) % 24, (left / 6e4) % 60, (left / 1e3) % 60];
      values.forEach((v, i) => { parts[i].textContent = String(Math.floor(v)).padStart(2, "0"); });
      box.hidden = false;
      return true;
    };
    if (tick()) {
      const timer = window.setInterval(() => { if (!tick()) window.clearInterval(timer); }, 1000);
    }
  });

  // 10. Motion ---------------------------------------------------------------------
  // One system for every page. Pages with their own motion script (gallery.js,
  // achievements.js) mark <html> first (gx-js / ry-motion) and are left alone.
  // Visitors who prefer reduced motion get a static page; the active-section
  // highlight (10a) still works for them because it is navigation, not decoration.
  const root = document.documentElement;
  const hasIO = "IntersectionObserver" in window;

  // 10a. The menu bar under a banner (.subnav) highlights the section being read
  const subnav = document.querySelector(".subnav");
  if (subnav && hasIO) {
    const list = subnav.querySelector("ul");
    const links = [...subnav.querySelectorAll('a[href^="#"]')];
    const sections = links.map((a) => document.getElementById(a.getAttribute("href").slice(1))).filter(Boolean);
    const onScreen = new Set();
    const mark = () => {
      const current = sections.find((section) => onScreen.has(section)); // first one in page order
      links.forEach((a) => {
        const on = Boolean(current) && a.getAttribute("href") === `#${current.id}`;
        a.classList.toggle("is-current", on);
        if (on) {
          a.setAttribute("aria-current", "location");
          list.scrollTo({ left: a.offsetLeft - (list.clientWidth - a.offsetWidth) / 2, behavior: reduceMotion ? "auto" : "smooth" });
        } else a.removeAttribute("aria-current");
      });
    };
    const spy = new IntersectionObserver((entries) => {
      entries.forEach((e) => (e.isIntersecting ? onScreen.add(e.target) : onScreen.delete(e.target)));
      mark();
    }, { rootMargin: "-35% 0px -55% 0px" }); // a thin band a third of the way down the screen
    sections.forEach((section) => spy.observe(section));
  }

  const ownMotion = root.classList.contains("gx-js") || root.classList.contains("ry-motion");
  if (hasIO && !reduceMotion && !ownMotion) {
    // 10b. Choose what rises in: section headings line by line, cards row by row
    const tagged = [];
    const tag = (el, i) => {
      if (el.closest(".reveal-item") || el.querySelector(".reveal-item")) return; // only once, never nested
      el.classList.add("reveal-item");
      el.style.setProperty("--i", String(i));
      tagged.push(el);
    };
    document.querySelectorAll("main .section-head").forEach((head) => {
      const parts = head.querySelector(":scope > div") ? head.querySelectorAll(":scope > div > *, :scope > a") : head.children;
      [...parts].forEach((el, i) => tag(el, i));
    });
    const groups = [
      ".grid", ".stat-cards", ".highlight-grid", ".faculty-grid", ".dev-grid", ".team-grid",
      ".journey", ".cert-list", ".steps", ".logo-wall", ".quick-grid", ".timeline", ".prize-grid",
      ".notice-list", ".event-cards", ".doc-list", ".careers-grid", ".ach-grid", ".board",
      ".stats__grid", ".hx-stats", ".hx-cats", ".hx-grid", ".hx-teams", ".hx-links", ".hx-rules",
      ".sp-numbers", ".sp-who", ".sp-grid", ".sp-tracks", ".sp-schedule", ".sp-prizes", ".sp-org", ".sp-year__photos", ".sp-contact__links",
    ].map((g) => `main ${g}`).join(", ");
    document.querySelectorAll(groups).forEach((group) => {
      // the delay restarts on every row, so each row rises left to right
      const cols = getComputedStyle(group).gridTemplateColumns.split(" ").filter((c) => c && c !== "none").length || 4;
      [...group.children].forEach((child, i) => {
        tag(child, i % cols);
        child.classList.add("reveal-scale"); // cards also grow slightly into place
      });
    });
    document.querySelectorAll("main .cta, main figure.photo, main .event-feature, main .hod, main .container > .card, main .spotlight").forEach((el) => tag(el, 0));
    // running text and buttons that sit outside a heading block or card, one line after another
    document.querySelectorAll("main .prose, main .content-block, main .split > div:not([class]), main .media-stack, main .stats__head, main .faq").forEach((block) => {
      [...block.children].forEach((el, i) => tag(el, Math.min(i, 5)));
    });
    document.querySelectorAll("main .note, main .lab-panel, main .stats__note, main .section > .container > :is(p, .hero__actions)").forEach((el) => tag(el, 0));

    root.classList.add("motion");

    // 10c. Start once the loader has gone, so the first screen animates where people can see it
    afterLoader(() => {
      document.querySelectorAll(".page-hero, [data-hero-live]").forEach((hero) => hero.classList.add("is-live"));
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          // on screen now, or already scrolled past (e.g. the browser restored the scroll position)
          if (!entry.isIntersecting && entry.boundingClientRect.bottom > 0) return;
          entry.target.classList.add("is-in");
          observer.unobserve(entry.target);
        });
      }, { rootMargin: "0px 0px -6% 0px", threshold: 0.08 });
      tagged.forEach((el) => observer.observe(el));

      // pictures still downloading fade in when they arrive; a broken one is shown too (its alt text)
      document.querySelectorAll("main img").forEach((img) => {
        if (img.complete) return;
        img.classList.add("is-loading");
        const done = () => { img.classList.remove("is-loading"); img.classList.add("is-loaded"); };
        img.addEventListener("load", done, { once: true });
        img.addEventListener("error", done, { once: true });
      });

      // Safety net: whatever happens with the observer, anything on screen gets shown
      let queued = false;
      const sweep = () => {
        queued = false;
        const bottom = window.innerHeight;
        let left = 0;
        tagged.forEach((el) => {
          if (el.classList.contains("is-in")) return;
          left++;
          const box = el.getBoundingClientRect();
          if (box.top < bottom && box.bottom > 0 && (box.width || box.height)) el.classList.add("is-in");
        });
        // never leave a picture hidden: anything the browser reports finished is shown
        document.querySelectorAll("main img.is-loading").forEach((img) => img.complete && img.classList.remove("is-loading"));
        if (!left) window.removeEventListener("scroll", onScroll);
      };
      const onScroll = () => {
        if (!queued) { queued = true; window.setTimeout(sweep, 400); }
      };
      window.addEventListener("scroll", onScroll, { passive: true });
      window.setTimeout(sweep, 1500);
    });

    // a link such as /student-life#web-team shows that section's content at once
    const showHash = () => {
      const target = location.hash && document.getElementById(decodeURIComponent(location.hash.slice(1)));
      if (target) [target, ...target.querySelectorAll(".reveal-item")].forEach((el) => el.classList.contains("reveal-item") && el.classList.add("is-in"));
    };
    showHash();
    window.addEventListener("hashchange", showHash);
  }

  // 11. Number counters ----------------------------------------------------------
  // <li data-counter> ... <dd>170<span>+</span></dd>: the real number is already in the HTML,
  // so without JavaScript (or with reduced motion) it simply shows. When the element scrolls
  // into view the number counts up from 0 to that value once, keeping any text around it
  // ("+", "%", "₹") and comma grouping such as 25,000.
  const counters = [...document.querySelectorAll("[data-counter]")]
    .map((el) => (el.matches("dd, strong") ? el : el.querySelector("dd, strong")))
    .filter(Boolean);
  if (counters.length && hasIO && !reduceMotion) {
    const run = (el) => {
      // the first text piece that holds a number, e.g. "170" in <dd>170<span>+</span></dd>
      const walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
      let node;
      while ((node = walker.nextNode()) && !/\d/.test(node.nodeValue));
      const match = node && node.nodeValue.match(/^(\D*)(\d[\d,]*)(.*)$/s);
      if (!match) return;
      const [, before, digits, after] = match;
      const target = Number(digits.replace(/,/g, ""));
      if (!Number.isFinite(target) || target <= 0) return;
      const format = (n) => (digits.includes(",") ? n.toLocaleString("en-IN") : String(n));
      const duration = Math.min(2200, 1200 + target * 4); // bigger numbers count a little longer
      const start = performance.now();
      const step = (now) => {
        const t = Math.min(1, (now - start) / duration);
        const eased = 1 - Math.pow(1 - t, 3); // fast at first, gently settling on the value
        node.nodeValue = before + format(Math.round(target * eased)) + after;
        if (t < 1) requestAnimationFrame(step);
      };
      node.nodeValue = before + format(0) + after;
      requestAnimationFrame(step);
    };
    afterLoader(() => {
      const watch = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          watch.unobserve(entry.target);
          run(entry.target);
        });
      }, { rootMargin: "0px 0px -8% 0px" }); // starts as the card begins to fade in, so the reset to 0 is not seen
      counters.forEach((el) => watch.observe(el));
    });
  }

  // 12. "Read more" for long texts (about: management biographies) ---------------------
  // Each [data-clamp-toggle] button controls the text named in aria-controls. The text is
  // cut to a short preview (.is-clamped in site.css) only when it is longer than that, and
  // only then is the button shown. Without JavaScript the full text simply shows.
  document.querySelectorAll("[data-clamp-toggle]").forEach((button) => {
    const text = document.getElementById(button.getAttribute("aria-controls"));
    if (!text) return;
    const fit = () => {
      if (button.getAttribute("aria-expanded") === "true") return; // opened by the visitor: leave it
      text.classList.add("is-clamped");
      const cut = text.scrollHeight > text.clientHeight + 2;
      text.classList.toggle("is-clamped", cut);
      button.hidden = !cut;
    };
    button.addEventListener("click", () => {
      const open = button.getAttribute("aria-expanded") !== "true";
      button.setAttribute("aria-expanded", String(open));
      text.classList.toggle("is-clamped", !open);
      button.textContent = open ? button.dataset.less : button.dataset.more;
    });
    fit();
    window.addEventListener("resize", fit);
    document.fonts?.ready.then(fit); // line breaks change once the web font has loaded
  });
})();
