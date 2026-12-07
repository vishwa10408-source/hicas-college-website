(() => {
  const data = window.HINDUSTHAN_DATA;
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
    const minimumDisplay = reducedMotion ? 0 : 650;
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
    window.setTimeout(close, 2200);
  }

  const header = document.querySelector(".site-header");
  const nav = document.querySelector(".nav-links");
  const menuToggle = document.querySelector(".menu-toggle");
  const collegeLogo = "/assets/images/hindusthan_logo.png";
  const trustLogo = "/assets/images/trust-logo-favicon.png";

  function makeLink(href, label, description = "") {
    const link = document.createElement("a");
    link.href = href;
    link.textContent = label;
    if (description) {
      const small = document.createElement("small");
      small.textContent = description;
      link.append(small);
    }
    return link;
  }

  function closeMenus() {
    nav?.classList.remove("open");
    menuToggle?.setAttribute("aria-expanded", "false");
    if (menuToggle) {
      menuToggle.innerHTML =
        '<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 5h16M4 12h16M4 19h16"/></svg>';
    }
    document.querySelectorAll(".nav-mega-wrap.is-open").forEach((item) => {
      item.classList.remove("is-open");
      item.querySelector(".nav-mega-trigger")?.setAttribute("aria-expanded", "false");
    });
    const galleryMenu = document.querySelector(".nav-dropdown-menu");
    galleryMenu?.remove();
    document.querySelector(".nav-dropdown-trigger")?.setAttribute("aria-expanded", "false");
  }

  function setupNavbar() {
    if (!header || !nav) return;

    const isHome = window.location.pathname === "/" || window.location.pathname.endsWith("/index.html");
    const logo = header.querySelector(".brand img");
    const updateScrollState = () => {
      const scrolled = !isHome || window.scrollY > 24;
      header.classList.toggle("scrolled", scrolled);
      if (logo) {
        logo.src = scrolled ? trustLogo : collegeLogo;
        logo.alt = scrolled ? "Hindusthan Trust" : "Hindusthan College";
        logo.classList.toggle("trust-logo", scrolled);
      }
    };
    updateScrollState();
    window.addEventListener("scroll", updateScrollState, { passive: true });

    menuToggle?.setAttribute("aria-expanded", "false");
    menuToggle?.addEventListener("click", (event) => {
      event.stopPropagation();
      const isOpen = nav.classList.toggle("open");
      menuToggle.setAttribute("aria-expanded", String(isOpen));
      menuToggle.innerHTML = isOpen
        ? '<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m18 6-12 12M6 6l12 12"/></svg>'
        : '<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 5h16M4 12h16M4 19h16"/></svg>';
    });
    nav.addEventListener("click", (event) => {
      if (event.target === nav && nav.classList.contains("open")) closeMenus();
    });

    const academicsLink = nav.querySelector('a[href="/academics.html"]');
    if (academicsLink) {
      const wrapper = document.createElement("div");
      wrapper.className = "nav-mega-wrap";
      academicsLink.before(wrapper);
      wrapper.append(academicsLink);

      const trigger = document.createElement("button");
      trigger.className = "nav-mega-trigger";
      trigger.type = "button";
      trigger.setAttribute("aria-label", "Toggle Academics menu");
      trigger.setAttribute("aria-expanded", "false");
      trigger.setAttribute("aria-haspopup", "true");
      trigger.innerHTML =
        '<svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>';

      const panel = document.createElement("div");
      panel.className = "nav-mega-panel";
      panel.setAttribute("aria-label", "Academics navigation");
      panel.innerHTML = `
        <div class="nav-mega-intro">
          <span class="eyebrow">Learning paths</span>
          <h2>Find your direction.</h2>
          <p>Explore programs, departments, and the support that helps students turn curiosity into a career.</p>
        </div>
        <div class="nav-mega-column">
          <h3>Explore Academics</h3>
          <a href="/academics.html">All programs</a>
          <a href="/departments.html">Departments</a>
          <a href="/placements.html">Placements & careers</a>
        </div>
        <div class="nav-mega-column">
          <h3>Start Your Journey</h3>
          <a href="/admissions.html">Admissions</a>
          <a href="/facilities.html">Learning facilities</a>
          <a href="/contact.html">Talk to the college</a>
        </div>`;
      wrapper.append(trigger, panel);

      trigger.addEventListener("click", () => {
        const open = wrapper.classList.toggle("is-open");
        trigger.setAttribute("aria-expanded", String(open));
      });
    }

    const galleryDropdown = nav.querySelector(".nav-dropdown");
    const galleryTrigger = galleryDropdown?.querySelector(".nav-dropdown-trigger");
    galleryTrigger?.addEventListener("click", () => {
      const current = galleryDropdown.querySelector(".nav-dropdown-menu");
      if (current) {
        current.remove();
        galleryTrigger.setAttribute("aria-expanded", "false");
        return;
      }

      const menu = document.createElement("div");
      menu.className = "nav-dropdown-menu";
      menu.setAttribute("role", "menu");
      const items = [
        ["All Gallery", "/gallery.html"],
        ["Cultural", "/events.html?category=Cultural"],
        ["Technical", "/events.html?category=Technical"],
        ["Celebration", "/events.html?category=Celebration"],
        ["Sports", "/events.html?category=Sports"],
      ];
      items.forEach(([label, href]) => {
        const link = makeLink(href, label);
        link.className = "nav-dropdown-item";
        link.setAttribute("role", "menuitem");
        menu.append(link);
      });
      galleryDropdown.append(menu);
      galleryTrigger.setAttribute("aria-expanded", "true");
    });

    const searchTrigger = nav.querySelector('a[aria-label="Search"]');
    const overlay = document.createElement("div");
    overlay.className = "search-overlay";
    overlay.setAttribute("aria-hidden", "true");
    overlay.innerHTML = `
      <section class="search-dialog" role="dialog" aria-modal="true" aria-label="Search the college website">
        <div class="search-dialog-head">
          <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          <input type="search" placeholder="Search events, programs, departments..." aria-label="Search the website">
          <button type="button" aria-label="Close search">Esc</button>
        </div>
        <div class="search-dialog-results" aria-live="polite">
          <p class="search-dialog-hint">Start typing to search the college website.</p>
        </div>
      </section>`;
    document.body.append(overlay);
    const overlayInput = overlay.querySelector("input");
    const resultsContainer = overlay.querySelector(".search-dialog-results");

    function renderOverlayResults(query) {
      resultsContainer.replaceChildren();
      const term = query.trim().toLowerCase();
      if (!term) {
        const hint = document.createElement("p");
        hint.className = "search-dialog-hint";
        hint.textContent = "Start typing to search the college website.";
        resultsContainer.append(hint);
        return;
      }

      const results = [
        ...data.events
          .filter((item) => `${item.title} ${item.department} ${item.category}`.toLowerCase().includes(term))
          .map((item) => [item.title, `${item.category} event · ${item.date}`, `/events/${item.id}.html`]),
        ...data.programs
          .filter((item) => `${item.name} ${item.department}`.toLowerCase().includes(term))
          .map((item) => [item.name, `${item.level} program · ${item.department}`, "/academics.html"]),
        ...data.departments
          .filter((item) => item.toLowerCase().includes(term))
          .map((item) => [item, "Department", `/departments/${slug(item)}.html`]),
        ...data.announcements
          .filter((item) => `${item.title} ${item.tag} ${item.detail}`.toLowerCase().includes(term))
          .map((item) => [item.title, `Announcement · ${item.tag}`, "/announcements.html"]),
      ].slice(0, 8);

      if (!results.length) {
        const empty = document.createElement("p");
        empty.className = "search-dialog-empty";
        empty.textContent = "No matching pages found. Try a different search.";
        resultsContainer.append(empty);
        return;
      }
      results.forEach(([title, detail, href]) => resultsContainer.append(makeLink(href, title, detail)));
    }

    const openSearch = () => {
      overlay.classList.add("is-open");
      overlay.setAttribute("aria-hidden", "false");
      document.body.classList.add("has-open-overlay");
      window.setTimeout(() => overlayInput.focus(), 0);
    };
    const closeSearch = () => {
      overlay.classList.remove("is-open");
      overlay.setAttribute("aria-hidden", "true");
      document.body.classList.remove("has-open-overlay");
      searchTrigger?.focus();
    };
    searchTrigger?.addEventListener("click", (event) => {
      event.preventDefault();
      openSearch();
    });
    overlayInput.addEventListener("input", () => renderOverlayResults(overlayInput.value));
    overlay.querySelector("button").addEventListener("click", closeSearch);
    overlay.addEventListener("click", (event) => {
      if (event.target === overlay) closeSearch();
    });
    overlay.addEventListener("keydown", (event) => {
      if (event.key === "Escape") closeSearch();
    });
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape") {
        closeSearch();
        closeMenus();
      }
      if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === "k") {
        event.preventDefault();
        openSearch();
      }
    });
    document.addEventListener("click", (event) => {
      if (!nav.contains(event.target) && !menuToggle?.contains(event.target) && nav.classList.contains("open")) closeMenus();
      if (!galleryDropdown?.contains(event.target)) {
        galleryDropdown?.querySelector(".nav-dropdown-menu")?.remove();
        galleryTrigger?.setAttribute("aria-expanded", "false");
      }
      if (!event.target.closest(".nav-mega-wrap")) {
        document.querySelectorAll(".nav-mega-wrap.is-open").forEach((item) => {
          item.classList.remove("is-open");
          item.querySelector(".nav-mega-trigger")?.setAttribute("aria-expanded", "false");
        });
      }
    });
    nav.querySelectorAll('a[href]').forEach((link) => link.addEventListener("click", closeMenus));
  }

  function slug(value) {
    return value.toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/^-|-$/g, "");
  }

  function setupEventFilters() {
    const toolbar = document.querySelector(".events-toolbar");
    if (!toolbar) return;

    const search = toolbar.querySelector("input");
    const [statusSelect, categorySelect] = toolbar.querySelectorAll("select");
    const cards = [...document.querySelectorAll("main .event-card")];
    const count = document.querySelector(".results-count");
    const queryParams = new URLSearchParams(window.location.search);
    const department = queryParams.get("department") || "All";
    const initialCategory = queryParams.get("category") || "All";
    if ([...categorySelect.options].some((option) => option.value === initialCategory)) {
      categorySelect.value = initialCategory;
    }
    const empty = document.createElement("div");
    empty.className = "empty-state";
    empty.hidden = true;
    empty.innerHTML = "<h2>No events found</h2><p>Try adjusting your search or filters.</p>";
    document.querySelector(".events-toolbar").after(empty);

    const applyFilters = () => {
      const term = search.value.trim().toLowerCase();
      let visible = 0;
      cards.forEach((card) => {
        const status = card.querySelector(".event-card-image .tag")?.textContent.trim() || "";
        const category = card.querySelector(".event-card-footer .tag")?.textContent.trim() || "";
        const dept = card.querySelector(".event-dept")?.textContent.trim() || "";
        const title = card.querySelector("h3")?.textContent.trim() || "";
        const matches = title.toLowerCase().includes(term) &&
          (department === "All" || dept === department) &&
          (statusSelect.value === "All" || status === statusSelect.value) &&
          (categorySelect.value === "All" || category === categorySelect.value);
        card.hidden = !matches;
        if (matches) visible += 1;
      });
      empty.hidden = visible !== 0;
      if (count) {
        count.textContent = `Showing ${visible} of ${cards.length} events${department !== "All" ? ` in ${department}` : ""}`;
      }
    };
    search.addEventListener("input", applyFilters);
    statusSelect.addEventListener("change", applyFilters);
    categorySelect.addEventListener("change", applyFilters);
    applyFilters();
  }

  function setupPillFilters() {
    const main = document.querySelector("main");
    if (!main) return;
    const groups = [...main.querySelectorAll(".filter-pills")];
    groups.forEach((group) => {
      const buttons = [...group.querySelectorAll("button")];
      if (!buttons.length) return;

      if (group.closest(".faq")) {
        const items = [...group.parentElement.querySelectorAll(".faq-item")];
        items.forEach((item) => {
          const question = item.querySelector(".faq-question span")?.textContent.trim();
          item.dataset.category = data.faqItems.find((faq) => faq.question === question)?.category || "";
        });
        buttons.forEach((button) => button.addEventListener("click", () => {
          buttons.forEach((item) => item.classList.toggle("active", item === button));
          items.forEach((item) => {
            item.hidden = button.textContent.trim() !== "All" && item.dataset.category !== button.textContent.trim();
          });
        }));
        return;
      }

      const pageTitle = main.querySelector("h1")?.textContent.trim();
      const cardContainer = pageTitle === "Event Calendar"
        ? group.parentElement.querySelector(':scope > div[style*="max-width"]')
        : group.parentElement.querySelector(".grid");
      const cards = [...(cardContainer?.querySelectorAll(":scope > .card") || [])];
      if (!cards.length) return;
      const empty = document.createElement("div");
      empty.className = "empty-state";
      empty.hidden = true;
      empty.innerHTML = "<h2>No results</h2><p>No items match this category.</p>";
      cardContainer.after(empty);

      buttons.forEach((button) => button.addEventListener("click", () => {
        const selected = button.textContent.trim();
        buttons.forEach((item) => item.classList.toggle("active", item === button));
        let visible = 0;
        cards.forEach((card) => {
          let match = selected === "All";
          if (!match && pageTitle === "Academics") {
            match = card.querySelector(".tag")?.textContent.trim() === selected;
          } else if (!match && pageTitle === "Facilities") {
            const facility = data.facilities.find((item) => item.name === card.querySelector("h3")?.textContent.trim());
            match = facility?.category === selected;
          } else if (!match && pageTitle === "Event Calendar") {
            const title = card.querySelector("h3")?.textContent.trim();
            match = data.events.find((event) => event.title === title)?.category === selected;
          }
          card.hidden = !match;
          if (match) visible += 1;
        });
        empty.hidden = visible !== 0;
      }));
    });
  }

  function setupGallery() {
    const buttons = document.querySelectorAll(".gallery-item");
    buttons.forEach((button) => {
      button.addEventListener("click", () => {
        const title = button.querySelector(".gallery-item-title")?.textContent.trim();
        const event = data.events.find((item) => item.title === title);
        if (!event) return;
        const modal = document.createElement("div");
        modal.className = "gallery-modal";
        modal.setAttribute("role", "dialog");
        modal.setAttribute("aria-modal", "true");
        modal.setAttribute("aria-label", `${event.title} event details`);
        modal.innerHTML = `
          <button class="modal-close" type="button"><span aria-hidden="true">×</span> Close</button>
          <article class="modal-content">
            <img src="${event.image}" alt="">
            <div class="modal-info">
              <span class="modal-category"></span>
              <h2></h2>
              <div class="modal-meta"></div>
              <p class="modal-description"></p>
              <div class="modal-actions"></div>
            </div>
          </article>`;
        modal.querySelector("img").alt = event.title;
        modal.querySelector(".modal-category").textContent = event.category;
        modal.querySelector("h2").textContent = event.title;
        modal.querySelector(".modal-description").textContent = event.description;
        const meta = modal.querySelector(".modal-meta");
        [
          ["Date", event.date],
          ["Time", event.time],
          ["Venue", event.venue],
          ["Department", event.department],
          ["Status", event.status],
        ].forEach(([label, value]) => {
          const item = document.createElement("span");
          const strong = document.createElement("strong");
          strong.textContent = `${label}: `;
          item.append(strong, document.createTextNode(value));
          meta.append(item);
        });
        const actions = modal.querySelector(".modal-actions");
        const detailLink = makeLink(`/events/${event.id}.html`, "View Details →");
        detailLink.className = "btn btn--primary";
        const categoryLink = makeLink(`/events.html?category=${encodeURIComponent(event.category)}`, `View all ${event.category.toLowerCase()} events →`);
        categoryLink.className = "btn btn--outline";
        actions.append(detailLink, categoryLink);

        const close = () => {
          modal.remove();
          document.body.classList.remove("has-open-overlay");
          document.removeEventListener("keydown", onKeyDown);
          button.focus();
        };
        const onKeyDown = (eventKey) => {
          if (eventKey.key === "Escape") close();
        };
        modal.querySelector(".modal-close").addEventListener("click", close);
        modal.addEventListener("click", (eventClick) => {
          if (eventClick.target === modal) close();
        });
        document.addEventListener("keydown", onKeyDown);
        document.body.classList.add("has-open-overlay");
        document.body.append(modal);
        modal.querySelector(".modal-close").focus();
      });
    });
  }

  function setupSearchPage() {
    const main = document.querySelector("main");
    if (main?.querySelector("h1")?.textContent.trim() !== "Search") return;
    const input = main.querySelector('input[type="text"]');
    if (!input) return;
    const sections = [...main.querySelectorAll(".page-wrap > h2")];
    const eventsHeading = sections.find((heading) => heading.textContent.trim() === "Events");
    const programsHeading = sections.find((heading) => heading.textContent.trim() === "Programs");
    const createSection = (heading, records, hrefFor, detailFor) => {
      const title = document.createElement("h2");
      title.textContent = heading;
      title.style.cssText = "font-family:var(--font-serif);font-size:28px;margin-bottom:var(--space-4)";
      const grid = document.createElement("div");
      grid.className = "grid grid--3 search-extra-results";
      grid.style.marginBottom = "var(--space-6)";
      records.forEach((record) => {
        const card = document.createElement("a");
        card.className = "card";
        card.style.padding = "var(--space-4)";
        card.href = hrefFor(record);
        const name = document.createElement("h3");
        name.style.cssText = "font-size:18px;margin-top:var(--space-2)";
        name.textContent = record.title || record.name;
        const detail = document.createElement("p");
        detail.textContent = detailFor(record);
        card.append(name, detail);
        grid.append(card);
      });
      return [title, grid];
    };
    if (eventsHeading && programsHeading) {
      const announcements = createSection(
        "Announcements",
        data.announcements,
        () => "/announcements.html",
        (item) => `${item.tag} · ${item.detail}`,
      );
      const departments = createSection(
        "Departments",
        data.departments.map((name) => ({ name })),
        (item) => `/departments/${slug(item.name)}.html`,
        () => "Explore department information and events.",
      );
      programsHeading.after(...announcements);
      programsHeading.after(...departments);
    }
    const allHeadings = [...main.querySelectorAll(".page-wrap > h2")];
    const resultCount = document.createElement("p");
    resultCount.className = "results-count search-result-count";
    input.closest("div").after(resultCount);
    const update = () => {
      const term = input.value.trim().toLowerCase();
      let total = 0;
      allHeadings.forEach((heading) => {
        const grid = heading.nextElementSibling;
        if (!grid?.classList.contains("grid")) return;
        let visible = 0;
        [...grid.children].forEach((card) => {
          const matches = !term || card.textContent.toLowerCase().includes(term);
          card.hidden = !matches;
          if (matches) visible += 1;
        });
        heading.hidden = term.length > 0 && visible === 0;
        grid.hidden = term.length > 0 && visible === 0;
        total += visible;
      });
      resultCount.textContent = term ? `${total} result${total === 1 ? "" : "s"} for “${input.value.trim()}”` : "";
      resultCount.hidden = !term;
    };
    input.addEventListener("input", update);
    update();
  }

  function setupContactForm() {
    const form = document.querySelector(".contact-form");
    if (!form) return;
    form.addEventListener("submit", (event) => {
      event.preventDefault();
      if (!form.reportValidity()) return;
      const name = form.elements.namedItem("name").value.trim();
      const email = form.elements.namedItem("email").value.trim();
      const message = form.elements.namedItem("message").value.trim();
      const subject = encodeURIComponent(`Website Enquiry from ${name}`);
      const body = encodeURIComponent(
        `Name: ${name}\nEmail: ${email}\n\nMessage:\n${message}\n\n— Sent from Hindusthan College website`,
      );
      const composeUrl = `https://mail.google.com/mail/?view=cm&fs=1&to=info@hindusthan.net&su=${subject}&body=${body}`;
      const composeWindow = window.open(composeUrl, "_blank");
      if (composeWindow) composeWindow.opener = null;
      let messageNode = form.querySelector(".form-success");
      if (!messageNode) {
        messageNode = document.createElement("p");
        messageNode.className = "form-success";
        form.append(messageNode);
      }
      messageNode.textContent = composeWindow
        ? "Gmail compose window open aagiruchu — message ready-ah pre-filled. Send button click pannu."
        : "Your browser blocked the compose window. Allow pop-ups or email info@hindusthan.net directly.";
    });
  }

  function setupExpandableFaqs() {
    document.querySelectorAll(".faq-question").forEach((button) => {
      button.addEventListener("click", () => {
        const item = button.closest(".faq-item");
        const open = item.classList.toggle("is-open");
        button.setAttribute("aria-expanded", String(open));
        const toggle = button.querySelector(".faq-toggle");
        if (toggle) toggle.textContent = open ? "−" : "+";
      });
    });
  }

  setupBrandLoader();
  setupNavbar();
  setupEventFilters();
  setupPillFilters();
  setupGallery();
  setupSearchPage();
  setupContactForm();
  setupExpandableFaqs();
})();
