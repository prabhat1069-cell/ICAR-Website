/**
 * ICAR - National Mission on High Yielding Seeds
 * Global Application Controller
 * Handles Navigation, Site Search, Moving Ticker Control, and UI Interactions
 */

window.PORTAL_APP = {
  tickerRunning: true,
  tickerInterval: null,
  currentTickerIdx: 0,

  init() {
    this.bindNavigation();
    this.bindSearchModal();
    this.initNoticeTicker();
    this.injectMetadata();
    this.initHeritageParallax();
  },

  bindNavigation() {
    const navToggle = document.getElementById("btn-nav-toggle");
    const navMenu = document.getElementById("main-nav-menu");

    if (navToggle && navMenu) {
      navToggle.addEventListener("click", () => {
        const expanded = navToggle.getAttribute("aria-expanded") === "true";
        navToggle.setAttribute("aria-expanded", String(!expanded));
        navMenu.classList.toggle("nav-open");
        if (window.ACCESSIBILITY) {
          window.ACCESSIBILITY.announce(!expanded ? "Main navigation expanded" : "Main navigation collapsed");
        }
      });
    }

    // Dropdown keyboard handling
    document.querySelectorAll(".nav-item.has-dropdown").forEach(item => {
      const link = item.querySelector(".nav-link");
      const dropdown = item.querySelector(".dropdown-menu");

      if (link && dropdown) {
        link.addEventListener("keydown", (e) => {
          if (e.key === "Enter" || e.key === " ") {
            e.preventDefault();
            const isOpen = item.classList.contains("open");
            item.classList.toggle("open");
            link.setAttribute("aria-expanded", String(!isOpen));
          }
        });
      }
    });
  },

  bindSearchModal() {
    const openBtn = document.getElementById("btn-site-search-open");
    const closeBtn = document.getElementById("btn-search-close");
    const modal = document.getElementById("modal-site-search");
    const searchInput = document.getElementById("site-search-input");
    const resultsBox = document.getElementById("site-search-results");

    if (openBtn && modal) {
      openBtn.addEventListener("click", () => {
        modal.classList.add("active");
        if (searchInput) {
          searchInput.value = "";
          searchInput.focus();
        }
        if (resultsBox) resultsBox.innerHTML = '<p class="text-muted text-center py-3">Type at least 2 characters to search across varieties, publications, and notices...</p>';
        if (window.ACCESSIBILITY) window.ACCESSIBILITY.trapFocus(modal);
      });
    }

    if (closeBtn && modal) {
      closeBtn.addEventListener("click", () => {
        modal.classList.remove("active");
      });
    }

    if (searchInput && resultsBox) {
      searchInput.addEventListener("input", (e) => {
        const query = e.target.value.toLowerCase().trim();
        if (query.length < 2) {
          resultsBox.innerHTML = '<p class="text-muted text-center py-3">Type at least 2 characters to search...</p>';
          return;
        }

        const matches = this.performSiteSearch(query);
        this.renderSearchResults(matches, query, resultsBox);
      });
    }
  },

  performSiteSearch(query) {
    const results = [];
    const data = window.PORTAL_DATA;
    if (!data) return results;

    // Search varieties
    data.varieties.forEach(v => {
      const text = `${v.code} ${v.crop} ${v.variety} ${v.agroZone} ${v.breederInstitute} ${v.specialTraits}`.toLowerCase();
      if (text.includes(query)) {
        results.push({
          type: "Seed Variety (किस्म)",
          title: `${v.code} - ${v.crop}`,
          snippet: `Agro-Zone: ${v.agroZone} | Yield: ${v.yieldPotential} | ${v.specialTraits.substring(0, 100)}...`,
          link: `/varieties?search=${encodeURIComponent(v.code)}`
        });
      }
    });

    // Search circulars & updates
    data.latestUpdates.forEach(u => {
      const text = `${u.title} ${u.refNo} ${u.type}`.toLowerCase();
      if (text.includes(query)) {
        results.push({
          type: u.type,
          title: u.title,
          snippet: `Ref: ${u.refNo} | Dated: ${u.date} | Format: ${u.fileType}`,
          link: `/documents`
        });
      }
    });

    // Search documents
    data.documents.forEach(d => {
      const text = `${d.title} ${d.category} ${d.issuingAuthority} ${d.docRef}`.toLowerCase();
      if (text.includes(query)) {
        results.push({
          type: "Document / Report",
          title: d.title,
          snippet: `Authority: ${d.issuingAuthority} | Ref: ${d.docRef} | ${d.fileFormat} (${d.fileSize})`,
          link: `/documents`
        });
      }
    });

    return results;
  },

  renderSearchResults(matches, query, container) {
    if (matches.length === 0) {
      container.innerHTML = `
        <div class="py-4 text-center">
          <p>No matches found for "<strong>${this.escapeHtml(query)}</strong>".</p>
          <p class="small text-muted">Try searching for generic terms like "Wheat", "Mustard", "Kharif", "Circular", "Biofortified", or "IARI".</p>
        </div>
      `;
      return;
    }

    container.innerHTML = `
      <div class="search-result-count mb-2">Found ${matches.length} result(s) for "<strong>${this.escapeHtml(query)}</strong>":</div>
      <ul class="search-results-list" role="list">
        ${matches.map(m => `
          <li class="search-result-item">
            <span class="badge badge-sm badge-info">${this.escapeHtml(m.type)}</span>
            <a href="${m.link}" class="search-item-link">${this.highlightMatch(m.title, query)}</a>
            <p class="search-snippet">${this.highlightMatch(m.snippet, query)}</p>
          </li>
        `).join("")}
      </ul>
    `;
  },

  highlightMatch(text, query) {
    if (!text) return "";
    const safeText = this.escapeHtml(text);
    const regex = new RegExp(`(${this.escapeRegex(query)})`, "gi");
    return safeText.replace(regex, "<mark>$1</mark>");
  },

  escapeRegex(str) {
    return str.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
  },

  initNoticeTicker() {
    const tickerTrack = document.getElementById("notice-ticker-content");
    const pauseBtn = document.getElementById("btn-ticker-pause");
    if (!tickerTrack) return;

    const updates = window.PORTAL_DATA ? window.PORTAL_DATA.latestUpdates : [];
    if (!updates.length) return;

    const renderItem = (idx) => {
      const u = updates[idx];
      tickerTrack.innerHTML = `
        <span class="ticker-badge">${u.type}:</span>
        <a href="/documents" class="ticker-link">${this.escapeHtml(u.title)}</a>
        <span class="ticker-date">[${u.date}]</span>
      `;
    };

    renderItem(0);

    this.tickerInterval = setInterval(() => {
      if (this.tickerRunning) {
        this.currentTickerIdx = (this.currentTickerIdx + 1) % updates.length;
        renderItem(this.currentTickerIdx);
      }
    }, 4000);

    if (pauseBtn) {
      pauseBtn.addEventListener("click", () => {
        this.tickerRunning = !this.tickerRunning;
        pauseBtn.setAttribute("aria-pressed", String(!this.tickerRunning));
        pauseBtn.innerHTML = this.tickerRunning 
          ? '<span aria-hidden="true">⏸</span> Pause' 
          : '<span aria-hidden="true">▶</span> Play';
        if (window.ACCESSIBILITY) {
          window.ACCESSIBILITY.announce(this.tickerRunning ? "Ticker resumed" : "Ticker paused");
        }
      });
    }
  },

  injectMetadata() {
    const meta = window.PORTAL_DATA ? window.PORTAL_DATA.metadata : null;
    if (!meta) return;

    document.querySelectorAll(".dynamic-last-updated").forEach(el => {
      el.textContent = meta.lastUpdated;
    });

    document.querySelectorAll(".dynamic-content-owner").forEach(el => {
      el.textContent = meta.contentOwner;
    });

    document.querySelectorAll(".dynamic-nodal-officer").forEach(el => {
      el.textContent = meta.nodalOfficer;
    });

    document.querySelectorAll(".dynamic-helpline").forEach(el => {
      el.textContent = meta.helpline;
    });
  },

  initHeritageParallax() {
    const rightArt = document.getElementById("heritageParallaxRight");
    const leftArt = document.getElementById("heritageParallaxLeft");
    if (!rightArt && !leftArt) return;

    // Respect WCAG reduced motion preference
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
      return;
    }

    let ticking = false;

    const updateParallax = () => {
      const scrollY = window.pageYOffset || document.documentElement.scrollTop;
      // Elegant, smooth parallax translation factors
      const offsetRight = -Math.round(scrollY * 0.12);
      const offsetLeft = -Math.round(scrollY * 0.08);

      if (rightArt) {
        rightArt.style.transform = `translate3d(0, ${offsetRight}px, 0)`;
      }
      if (leftArt) {
        leftArt.style.transform = `scaleX(-1) translate3d(0, ${offsetLeft}px, 0)`;
      }
      ticking = false;
    };

    window.addEventListener("scroll", () => {
      if (!ticking) {
        window.requestAnimationFrame(updateParallax);
        ticking = true;
      }
    }, { passive: true });

    // Initial calculation on load
    updateParallax();
  },

  escapeHtml(str) {
    if (!str) return "";
    return String(str)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }
};

document.addEventListener("DOMContentLoaded", () => {
  window.PORTAL_APP.init();
});

/* =========================================================
   VISITOR COUNTER — localStorage-backed with daily increment
   ========================================================= */
(function initVisitorCounter() {
  var el = document.getElementById('visitorCount');
  if (!el) return;

  try {
    var today = new Date().toISOString().slice(0, 10);        // "2026-11-12"
    var stored = JSON.parse(localStorage.getItem('icarVisitorData') || '{}');

    // Seed a realistic base count if first time
    if (!stored.total) {
      stored.total = 184200 + Math.floor(Math.random() * 3000);
    }

    // Increment once per day per browser
    if (stored.lastDate !== today) {
      stored.total += Math.floor(Math.random() * 18) + 5;    // +5..22 per day
      stored.lastDate = today;
      localStorage.setItem('icarVisitorData', JSON.stringify(stored));
    }

    // Animate count-up
    var target = stored.total;
    var start  = Math.max(0, target - 420);
    var step   = Math.ceil((target - start) / 40);
    var current = start;
    el.textContent = current.toLocaleString('en-IN');

    var timer = setInterval(function () {
      current = Math.min(current + step, target);
      el.textContent = current.toLocaleString('en-IN');
      if (current >= target) clearInterval(timer);
    }, 28);

  } catch (e) {
    el.textContent = '1,84,200+';
  }
})();