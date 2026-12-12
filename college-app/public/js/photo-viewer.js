/*
  Full-screen photo viewer (lightbox) + event gallery popups. No libraries.
  Loaded by the Gallery page and the HiLARICAS and SPYDER pages. Markup:
  resources/views/partials/photo-viewer.blade.php and partials/photo-popup.blade.php;
  styles in site.css (.gx-viewer, .pg-).

  A. Viewer   any link with data-gx-open opens it. It moves through the photos of the same
              album ([data-gx-album]) or gallery grid ([data-gx-grid]) only, so HiLARICAS and
              SPYDER photos never appear together. Arrows, Home/End, Escape, swipe, filmstrip,
              full screen, and a zoom from / back to the thumbnail.
  B. Popups   a button with data-pg-open="id" opens the <dialog id="id"> photo popup of that
              event; its thumbnails rise in one after another and open in the viewer.

  Reduced motion: no animations. Without JavaScript the popup button stays hidden and every
  thumbnail on the Gallery page links to its full photo.
*/
(() => {
  const root = document.documentElement;
  const reduceQuery = window.matchMedia("(prefers-reduced-motion: reduce)");
  const motionOK = () => !reduceQuery.matches;
  const canAnimate = typeof Element.prototype.animate === "function";
  const EASE = "cubic-bezier(0.2, 0.7, 0.2, 1)";
  const $ = (selector, scope = document) => scope.querySelector(selector);
  const $$ = (selector, scope = document) => [...scope.querySelectorAll(selector)];

  const lockScroll = () => {
    root.style.setProperty("--gx-scrollbar", `${window.innerWidth - root.clientWidth}px`);
    root.classList.add("gx-lock");
  };
  const anyOpen = () => $$("dialog[open]").length > 0;

  // B. Event gallery popups ---------------------------------------------------------
  $$("[data-pg-open]").forEach((button) => {
    const popup = document.getElementById(button.dataset.pgOpen);
    if (!popup || typeof popup.showModal !== "function") return;
    button.hidden = false; // the button only exists for visitors with JavaScript
    const closePopup = () => {
      if (!popup.open || popup.classList.contains("is-closing")) return;
      if (!motionOK()) { popup.close(); return; }
      popup.classList.add("is-closing");
      window.setTimeout(() => { popup.classList.remove("is-closing"); popup.close(); }, 320);
    };
    button.addEventListener("click", () => {
      if (!anyOpen()) lockScroll();
      popup.showModal();
      $(".pg-popup__body", popup)?.scrollTo(0, 0);
      // thumbnails rise in one after another (restarted each time the popup opens)
      const thumbs = $$(".pg-thumb", popup);
      thumbs.forEach((thumb, i) => {
        thumb.classList.remove("is-in");
        thumb.style.setProperty("--k", String(Math.min(i, 12)));
      });
      requestAnimationFrame(() => requestAnimationFrame(() => thumbs.forEach((thumb) => thumb.classList.add("is-in"))));
    });
    $$("[data-pg-close]", popup).forEach((b) => b.addEventListener("click", closePopup));
    popup.addEventListener("cancel", (event) => { event.preventDefault(); closePopup(); }); // Escape
    popup.addEventListener("click", (event) => { if (event.target === popup) closePopup(); }); // the dim area outside
    popup.addEventListener("close", () => {
      if (!anyOpen()) root.classList.remove("gx-lock");
      button.focus({ preventScroll: true });
    });
  });

  // thumbnails shimmer until they have loaded
  $$(".pg-thumb img").forEach((img) => {
    const done = () => img.closest(".pg-thumb")?.classList.add("is-loaded");
    if (img.complete && img.naturalWidth) done();
    else {
      img.addEventListener("load", done, { once: true });
      img.addEventListener("error", done, { once: true });
    }
  });

  // A. Full-screen viewer -----------------------------------------------------------
  const viewer = $("[data-gx-viewer]");
  if (!viewer || typeof viewer.showModal !== "function") return;

  const stage = $("[data-gx-stage]", viewer);
  const img = $("[data-gx-img]", viewer);
  const ambient = $(".gx-viewer__ambient img", viewer);
  const titleEl = $("[data-gx-title]", viewer);
  const metaEl = $("[data-gx-meta]", viewer);
  const labelEl = $("[data-gx-label]", viewer);
  const countEl = $("[data-gx-count]", viewer);
  const strip = $("[data-gx-strip]", viewer);
  const prevBtn = $("[data-gx-prev]", viewer);
  const nextBtn = $("[data-gx-next]", viewer);
  const fullBtn = $("[data-gx-fullscreen]", viewer);
  const chrome = $$(".gx-viewer__top, .gx-viewer__bottom, .gx-viewer__nav", viewer);
  const pad = (n) => String(n).padStart(2, "0");
  let list = [];
  let index = 0;
  let closing = false;

  // size the photo to fit the stage (same size for the thumbnail and the full photo)
  const fit = () => {
    const link = list[index];
    if (!link) return;
    const css = getComputedStyle(stage);
    const width = stage.clientWidth - parseFloat(css.paddingLeft) - parseFloat(css.paddingRight);
    const height = stage.clientHeight - parseFloat(css.paddingTop) - parseFloat(css.paddingBottom);
    const w = Number(link.dataset.w);
    const h = Number(link.dataset.h);
    const scale = Math.min(width / w, height / h, 2.4);
    img.style.width = `${Math.round(w * scale)}px`;
    img.style.height = `${Math.round(h * scale)}px`;
  };

  const buildStrip = () => {
    strip.replaceChildren(...list.map((link, i) => {
      const button = document.createElement("button");
      button.type = "button";
      button.className = "gx-viewer__thumb";
      button.setAttribute("aria-label", `Photo ${i + 1}: ${link.dataset.title}`);
      const thumb = document.createElement("img");
      thumb.src = link.dataset.sm;
      thumb.alt = "";
      thumb.loading = "lazy";
      thumb.decoding = "async";
      button.append(thumb);
      button.addEventListener("click", () => show(i, i > index ? 1 : -1));
      return button;
    }));
    strip.hidden = list.length < 2;
  };

  const markStrip = () => {
    $$(".gx-viewer__thumb", strip).forEach((thumb, i) => {
      if (i === index) {
        thumb.setAttribute("aria-current", "true");
        strip.scrollTo({ left: thumb.offsetLeft - (strip.clientWidth - thumb.offsetWidth) / 2, behavior: motionOK() ? "smooth" : "auto" });
      } else thumb.removeAttribute("aria-current");
    });
  };

  // caption, counter and filmstrip: updated the moment the photo changes
  const describe = () => {
    const data = list[index].dataset;
    titleEl.textContent = data.title || "";
    metaEl.textContent = data.meta || "";
    metaEl.hidden = !data.meta;
    labelEl.textContent = data.label || "";
    countEl.textContent = list.length > 1 ? `${pad(index + 1)} / ${pad(list.length)}` : "";
    prevBtn.hidden = nextBtn.hidden = list.length < 2;
  };

  const paint = () => {
    const link = list[index];
    const data = link.dataset;
    describe();

    // show the (already loaded) thumbnail at once, then the full photo when ready
    img.alt = data.title || "";
    img.src = data.sm;
    ambient.src = data.sm;
    fit();
    stage.classList.add("is-loading");
    const full = new Image();
    full.src = link.href;
    const done = () => {
      if (list[index] !== link) return;
      img.src = link.href;
      stage.classList.remove("is-loading");
    };
    if (full.decode) full.decode().then(done, done);
    else full.onload = full.onerror = done;

    // warm up the neighbours so moving on is instant
    if (list.length > 1) {
      [index + 1, index - 1].forEach((j) => {
        new Image().src = list[(j + list.length) % list.length].href;
      });
    }
    markStrip();
  };

  let sliding = false; // a slide-out is running and the next photo is not painted yet
  const show = (i, direction = 0) => {
    if (!list.length) return;
    const target = (i + list.length) % list.length;
    if (target === index && direction) return;
    index = target;
    // no animation wanted - or the visitor is clicking / pressing faster than the slide:
    // show the new photo at once, so no photo is ever skipped
    if (!direction || !motionOK() || !canAnimate || sliding) {
      sliding = false;
      img.getAnimations().forEach((a) => a.cancel());
      paint();
      return;
    }
    sliding = true;
    describe(); // the counter and caption change at once; the photo follows after the slide
    markStrip();
    img.getAnimations().forEach((a) => a.cancel());
    img.animate(
      [{ opacity: 1, transform: "none" }, { opacity: 0, transform: `translateX(${-direction * 48}px) scale(0.98)` }],
      { duration: 160, easing: "ease-in", fill: "forwards" },
    ).finished.then(() => {
      if (!sliding) return; // a faster click already painted the photo
      sliding = false;
      paint();
      img.getAnimations().forEach((a) => a.cancel());
      img.animate(
        [{ opacity: 0, transform: `translateX(${direction * 48}px) scale(0.98)` }, { opacity: 1, transform: "none" }],
        { duration: 380, easing: EASE },
      );
    }, () => {});
  };

  // transform + clip that makes the big photo sit exactly over a thumbnail
  const flipFrames = (from, to) => {
    const scale = Math.max(from.width / to.width, from.height / to.height);
    const dx = from.left + from.width / 2 - (to.left + to.width / 2);
    const dy = from.top + from.height / 2 - (to.top + to.height / 2);
    const insetX = Math.max(0, (to.width - from.width / scale) / 2);
    const insetY = Math.max(0, (to.height - from.height / scale) / 2);
    return [
      { transform: `translate(${dx}px, ${dy}px) scale(${scale})`, clipPath: `inset(${insetY}px ${insetX}px round ${14 / scale}px)` },
      { transform: "none", clipPath: "inset(0px 0px round 4px)" },
    ];
  };

  const thumbOf = (link) => link && (link.querySelector("img") || link);
  const onScreen = (el) => {
    const box = el.getBoundingClientRect();
    return box.width > 0 && box.bottom > 0 && box.top < window.innerHeight;
  };

  const open = (link) => {
    // the photos to move through: the album / grid this photo belongs to, never another one
    const scope = link.closest("[data-gx-album], [data-gx-grid]");
    list = scope ? $$("[data-gx-open]", scope).filter((a) => !a.closest("[hidden]")) : [link];
    index = Math.max(0, list.findIndex((a) => a === link || a.href === link.href));
    closing = false;
    buildStrip();
    if (!anyOpen()) lockScroll();
    viewer.showModal();
    paint();
    // an event popup under the (opaque) viewer is hidden once the viewer has faded in, so the
    // browser stops redrawing it behind the photo (keeps the photo slides smooth)
    const under = $$(".pg-popup[open]");
    window.setTimeout(() => {
      if (viewer.open && !closing) under.forEach((popup) => popup.classList.add("is-under-viewer"));
    }, motionOK() ? 700 : 0);

    if (motionOK() && canAnimate) {
      img.animate(flipFrames(thumbOf(link).getBoundingClientRect(), img.getBoundingClientRect()), { duration: 620, easing: EASE });
      viewer.animate([{ backgroundColor: "rgba(5, 10, 22, 0)" }, { backgroundColor: "rgba(5, 10, 22, 1)" }], { duration: 420, easing: "ease-out" });
      ambient.parentElement.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 700, easing: "ease-out" });
      chrome.forEach((el) => el.animate(
        [{ opacity: 0, transform: "translateY(10px)" }, { opacity: 1, transform: "none" }],
        { duration: 420, delay: 260, easing: EASE, fill: "backwards" },
      ));
    }
  };

  const finishClose = () => {
    if (document.fullscreenElement) document.exitFullscreen().catch(() => {});
    viewer.close();
  };

  // popups hidden under the viewer become visible again (before the photo flies back to its thumbnail)
  const showPopups = () => $$(".pg-popup.is-under-viewer").forEach((popup) => popup.classList.toggle("is-under-viewer", false));

  const close = () => {
    if (closing || !viewer.open) return;
    closing = true;
    showPopups();
    const link = list[index];
    const thumb = thumbOf(link);
    if (!motionOK() || !canAnimate || document.fullscreenElement) {
      finishClose();
      return;
    }
    img.getAnimations().forEach((a) => a.cancel());
    const animations = [
      viewer.animate([{ backgroundColor: "rgba(5, 10, 22, 1)" }, { backgroundColor: "rgba(5, 10, 22, 0)" }], { duration: 420, easing: "ease-in", fill: "forwards" }),
      ambient.parentElement.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 300, fill: "forwards" }),
      ...chrome.map((el) => el.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 180, fill: "forwards" })),
    ];
    if (thumb && onScreen(thumb)) {
      animations.push(img.animate(flipFrames(thumb.getBoundingClientRect(), img.getBoundingClientRect()).reverse(), { duration: 460, easing: EASE, fill: "forwards" }));
    } else {
      animations.push(img.animate([{ opacity: 1, transform: "none" }, { opacity: 0, transform: "scale(0.92)" }], { duration: 300, easing: "ease-in", fill: "forwards" }));
    }
    Promise.all(animations.map((a) => a.finished.catch(() => {}))).then(() => {
      finishClose();
      animations.forEach((a) => a.cancel());
    });
  };

  viewer.addEventListener("close", () => {
    if (!anyOpen()) root.classList.remove("gx-lock"); // the page stays locked while a popup is still open
    closing = false;
    sliding = false;
    showPopups();
    img.getAnimations().forEach((a) => a.cancel());
    // return keyboard focus to the photo that is showing now
    const link = list[index];
    if (link && onScreen(link)) link.focus({ preventScroll: true });
  });

  document.addEventListener("click", (event) => {
    const link = event.target.closest("[data-gx-open]");
    if (!link || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    open(link);
  });

  // "View gallery" (Gallery page): opens that album at its first photo
  $$("[data-gx-start]").forEach((button) => {
    const album = document.getElementById(button.dataset.gxStart);
    const first = album && $("[data-gx-open]", album);
    if (!first) return;
    button.hidden = false;
    button.addEventListener("click", () => open(first));
  });

  // "Show all N photos": a long album shows its first photos until expanded (the viewer
  // always moves through the whole album)
  $$("[data-gx-expand]").forEach((button) => {
    const album = document.getElementById(button.dataset.gxExpand);
    if (!album) return;
    const text = $("[data-gx-expand-label]", button);
    const label = text.textContent;
    button.hidden = false;
    button.addEventListener("click", () => {
      const collapsed = album.classList.toggle("is-collapsed");
      button.setAttribute("aria-expanded", String(!collapsed));
      text.textContent = collapsed ? label : "Show fewer photos";
      if (collapsed) album.scrollIntoView({ behavior: motionOK() ? "smooth" : "auto", block: "start" });
    });
  });

  prevBtn.addEventListener("click", () => show(index - 1, -1));
  nextBtn.addEventListener("click", () => show(index + 1, 1));
  $("[data-gx-close]", viewer).addEventListener("click", close);

  viewer.addEventListener("cancel", (event) => {
    // Escape: use the animated close
    event.preventDefault();
    close();
  });

  viewer.addEventListener("keydown", (event) => {
    if (event.key === "ArrowLeft") show(index - 1, -1);
    else if (event.key === "ArrowRight") show(index + 1, 1);
    else if (event.key === "Home") show(0, -1);
    else if (event.key === "End") show(list.length - 1, 1);
    else return;
    event.preventDefault();
  });

  // click on the empty dark area around the photo closes the viewer
  viewer.addEventListener("click", (event) => {
    if (event.target === viewer || event.target === stage) close();
  });

  // swipe left / right on touch screens
  let touchStart = null;
  stage.addEventListener("pointerdown", (event) => {
    if (event.pointerType !== "mouse") touchStart = { x: event.clientX, y: event.clientY };
  });
  stage.addEventListener("pointerup", (event) => {
    if (!touchStart) return;
    const dx = event.clientX - touchStart.x;
    const dy = event.clientY - touchStart.y;
    touchStart = null;
    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.3) show(index + (dx < 0 ? 1 : -1), dx < 0 ? 1 : -1);
  });
  stage.addEventListener("pointercancel", () => { touchStart = null; });

  // real full-screen mode where the browser supports it
  if (document.fullscreenEnabled && viewer.requestFullscreen) {
    fullBtn.hidden = false;
    fullBtn.addEventListener("click", () => {
      if (document.fullscreenElement) document.exitFullscreen().catch(() => {});
      else viewer.requestFullscreen().catch(() => {});
    });
    document.addEventListener("fullscreenchange", () => {
      const on = document.fullscreenElement === viewer;
      fullBtn.setAttribute("aria-label", on ? "Exit full screen" : "Full screen");
      viewer.classList.toggle("is-fullscreen", on);
      window.requestAnimationFrame(fit);
    });
  }

  // re-fit whenever the photo area changes size (window resize, rotation, full screen)
  if ("ResizeObserver" in window) new ResizeObserver(() => viewer.open && fit()).observe(stage);
  else window.addEventListener("resize", () => viewer.open && fit());
})();
