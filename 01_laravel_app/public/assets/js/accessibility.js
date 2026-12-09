/**
 * ICAR - National Mission on High Yielding Seeds
 * Accessibility Engine (GIGW 3.0 & WCAG 2.1 AA / AAA Compliance)
 */

window.ACCESSIBILITY = {
  fontSizeLevels: [90, 100, 115, 125],
  currentFontIndex: 1, // default 100%
  speechActive: false,
  synth: window.speechSynthesis || null,

  init() {
    this.bindEvents();
    this.restorePreferences();
    this.setupExternalLinkInterceptors();
    this.setupAriaLiveRegion();
  },

  setupAriaLiveRegion() {
    if (!document.getElementById("aria-live-announcer")) {
      const live = document.createElement("div");
      live.id = "aria-live-announcer";
      live.setAttribute("aria-live", "polite");
      live.setAttribute("aria-atomic", "true");
      live.className = "sr-only";
      document.body.appendChild(live);
    }
  },

  announce(message) {
    const live = document.getElementById("aria-live-announcer");
    if (live) {
      live.textContent = "";
      setTimeout(() => {
        live.textContent = message;
      }, 50);
    }
  },

  bindEvents() {
    // Font resize buttons
    const btnDec = document.getElementById("btn-font-decrease");
    const btnReset = document.getElementById("btn-font-reset");
    const btnInc = document.getElementById("btn-font-increase");

    if (btnDec) btnDec.addEventListener("click", () => this.changeFontSize(-1));
    if (btnReset) btnReset.addEventListener("click", () => this.resetFontSize());
    if (btnInc) btnInc.addEventListener("click", () => this.changeFontSize(1));

    // Contrast buttons
    const btnThemeNormal = document.getElementById("btn-theme-normal");
    const btnThemeHigh = document.getElementById("btn-theme-high-contrast");
    const btnThemeDark = document.getElementById("btn-theme-dark");
    const btnDyslexic = document.getElementById("btn-dyslexic-toggle");
    const btnScreenReader = document.getElementById("btn-speech-toggle");

    if (btnThemeNormal) btnThemeNormal.addEventListener("click", () => this.setTheme("normal"));
    if (btnThemeHigh) btnThemeHigh.addEventListener("click", () => this.setTheme("high-contrast"));
    if (btnThemeDark) btnThemeDark.addEventListener("click", () => this.setTheme("dark"));
    if (btnDyslexic) btnDyslexic.addEventListener("click", () => this.toggleDyslexicFont());
    if (btnScreenReader) btnScreenReader.addEventListener("click", () => this.toggleSpeech());

    // Extra GIGW 3.0 accessibility tiles
    const toggleMap = [
      ["btn-highlight-links", "a11y-highlight-links", "icar_portal_highlight_links", "Link highlighting"],
      ["btn-invert-colors", "a11y-invert", "icar_portal_invert", "Color inversion"],
      ["btn-saturation", "a11y-low-saturation", "icar_portal_low_saturation", "Low saturation"],
      ["btn-text-spacing", "a11y-text-spacing", "icar_portal_text_spacing", "Text spacing"],
      ["btn-line-height", "a11y-line-height", "icar_portal_line_height", "Line height"],
      ["btn-hide-images", "a11y-hide-images", "icar_portal_hide_images", "Hide images"],
      ["btn-big-cursor", "a11y-big-cursor", "icar_portal_big_cursor", "Big cursor"],
    ];
    toggleMap.forEach(([id, cls, key, label]) => {
      const el = document.getElementById(id);
      if (el) {
        el.addEventListener("click", () => this.toggleClassFeature(cls, key, label));
      }
    });

    const btnResetAll = document.getElementById("btn-a11y-reset-all");
    if (btnResetAll) {
      btnResetAll.addEventListener("click", () => this.resetAll());
    }

    // Popover & Language dropdown toggles
    const a11yToggle = document.getElementById("btn-a11y-panel-toggle");
    const a11yPanel = document.getElementById("a11y-tools-panel");
    const langToggle = document.getElementById("btn-lang-panel-toggle");
    const langMenu = document.getElementById("lang-dropdown-menu");

    if (a11yToggle && a11yPanel) {
      a11yToggle.addEventListener("click", (e) => {
        e.stopPropagation();
        const willOpen = !a11yPanel.classList.contains("is-open");
        if (langMenu) langMenu.classList.remove("is-open");
        if (langToggle) langToggle.setAttribute("aria-expanded", "false");
        a11yPanel.classList.toggle("is-open", willOpen);
        a11yToggle.setAttribute("aria-expanded", willOpen ? "true" : "false");
      });
    }

    if (langToggle && langMenu) {
      langToggle.addEventListener("click", (e) => {
        e.stopPropagation();
        const willOpen = !langMenu.classList.contains("is-open");
        if (a11yPanel) a11yPanel.classList.remove("is-open");
        if (a11yToggle) a11yToggle.setAttribute("aria-expanded", "false");
        langMenu.classList.toggle("is-open", willOpen);
        langToggle.setAttribute("aria-expanded", willOpen ? "true" : "false");
      });
    }

    document.addEventListener("click", (e) => {
      if (a11yPanel && !a11yPanel.contains(e.target) && a11yToggle && !a11yToggle.contains(e.target)) {
        a11yPanel.classList.remove("is-open");
        a11yToggle.setAttribute("aria-expanded", "false");
      }
      if (langMenu && !langMenu.contains(e.target) && langToggle && !langToggle.contains(e.target)) {
        langMenu.classList.remove("is-open");
        langToggle.setAttribute("aria-expanded", "false");
      }
    });

    // Keyboard shortcuts
    document.addEventListener("keydown", (e) => {
      // Escape closes open modals or drawers
      if (e.key === "Escape") {
        this.closeAllModals();
        if (a11yPanel) a11yPanel.classList.remove("is-open");
        if (a11yToggle) a11yToggle.setAttribute("aria-expanded", "false");
        if (langMenu) langMenu.classList.remove("is-open");
        if (langToggle) langToggle.setAttribute("aria-expanded", "false");
      }
    });
  },

  toggleClassFeature(cls, storageKey, label) {
    document.documentElement.classList.toggle(cls);
    const isActive = document.documentElement.classList.contains(cls);
    localStorage.setItem(storageKey, isActive ? "true" : "false");
    this.syncActiveTiles();
    this.announce(`${label} ${isActive ? "enabled" : "disabled"}`);
  },

  resetAll() {
    this.resetFontSize();
    this.setTheme("normal");
    document.documentElement.classList.remove(
      "font-dyslexic",
      "a11y-highlight-links",
      "a11y-invert",
      "a11y-low-saturation",
      "a11y-text-spacing",
      "a11y-line-height",
      "a11y-hide-images",
      "a11y-big-cursor"
    );
    [
      "icar_portal_dyslexic",
      "icar_portal_highlight_links",
      "icar_portal_invert",
      "icar_portal_low_saturation",
      "icar_portal_text_spacing",
      "icar_portal_line_height",
      "icar_portal_hide_images",
      "icar_portal_big_cursor",
    ].forEach((k) => localStorage.removeItem(k));
    this.syncActiveTiles();
    this.announce("All accessibility settings reset to default");
  },

  syncActiveTiles() {
    const root = document.documentElement;
    const setTile = (id, active) => {
      const el = document.getElementById(id);
      if (el) el.classList.toggle("is-active", Boolean(active));
    };
    const theme = localStorage.getItem("icar_portal_theme") || "normal";
    setTile("btn-theme-normal", theme === "normal");
    setTile("btn-theme-high-contrast", theme === "high-contrast");
    setTile("btn-theme-dark", theme === "dark");
    setTile("btn-font-decrease", this.currentFontIndex === 0);
    setTile("btn-font-reset", this.currentFontIndex === 1);
    setTile("btn-font-increase", this.currentFontIndex > 1);
    setTile("btn-dyslexic-toggle", root.classList.contains("font-dyslexic"));
    setTile("btn-highlight-links", root.classList.contains("a11y-highlight-links"));
    setTile("btn-invert-colors", root.classList.contains("a11y-invert"));
    setTile("btn-saturation", root.classList.contains("a11y-low-saturation"));
    setTile("btn-text-spacing", root.classList.contains("a11y-text-spacing"));
    setTile("btn-line-height", root.classList.contains("a11y-line-height"));
    setTile("btn-hide-images", root.classList.contains("a11y-hide-images"));
    setTile("btn-big-cursor", root.classList.contains("a11y-big-cursor"));
    setTile("btn-speech-toggle", this.speechActive);
  },

  changeFontSize(delta) {
    const newIndex = this.currentFontIndex + delta;
    if (newIndex >= 0 && newIndex < this.fontSizeLevels.length) {
      this.currentFontIndex = newIndex;
      this.applyFontSize();
    }
  },

  resetFontSize() {
    this.currentFontIndex = 1;
    this.applyFontSize();
  },

  applyFontSize() {
    const size = this.fontSizeLevels[this.currentFontIndex];
    document.documentElement.style.fontSize = `${size}%`;
    localStorage.setItem("icar_portal_font_idx", this.currentFontIndex);
    this.syncActiveTiles();
    this.announce(`Text size adjusted to ${size} percent`);
  },

  setTheme(theme) {
    document.documentElement.classList.remove("theme-high-contrast", "theme-dark");
    if (theme === "high-contrast") {
      document.documentElement.classList.add("theme-high-contrast");
      this.announce("High contrast theme activated");
    } else if (theme === "dark") {
      document.documentElement.classList.add("theme-dark");
      this.announce("Dark theme activated");
    } else {
      this.announce("Standard institutional theme activated");
    }
    localStorage.setItem("icar_portal_theme", theme);
    this.syncActiveTiles();
  },

  toggleDyslexicFont() {
    document.documentElement.classList.toggle("font-dyslexic");
    const isActive = document.documentElement.classList.contains("font-dyslexic");
    localStorage.setItem("icar_portal_dyslexic", isActive ? "true" : "false");
    this.announce(isActive ? "Dyslexia friendly typography enabled" : "Default typography restored");
  },

  toggleSpeech() {
    if (!this.synth) {
      alert("Text-to-speech is not supported on this browser.");
      return;
    }

    const btn = document.getElementById("btn-speech-toggle");
    if (this.speechActive) {
      this.synth.cancel();
      this.speechActive = false;
      if (btn) btn.setAttribute("aria-pressed", "false");
      this.announce("Audio reading stopped");
    } else {
      this.speechActive = true;
      if (btn) btn.setAttribute("aria-pressed", "true");
      
      const mainContent = document.getElementById("main-content") || document.body;
      const textToRead = (mainContent.innerText || "").substring(0, 800); // Read introductory summary
      const utterance = new SpeechSynthesisUtterance(textToRead);
      utterance.rate = 0.95;
      utterance.pitch = 1.0;
      utterance.onend = () => {
        this.speechActive = false;
        if (btn) btn.setAttribute("aria-pressed", "false");
      };
      this.synth.speak(utterance);
      this.announce("Speech narration initiated");
    }
  },

  restorePreferences() {
    // Font
    const savedFont = localStorage.getItem("icar_portal_font_idx");
    if (savedFont !== null) {
      this.currentFontIndex = parseInt(savedFont, 10);
      if (this.currentFontIndex >= 0 && this.currentFontIndex < this.fontSizeLevels.length) {
        document.documentElement.style.fontSize = `${this.fontSizeLevels[this.currentFontIndex]}%`;
      }
    }

    // Theme
    const savedTheme = localStorage.getItem("icar_portal_theme") || "normal";
    this.setTheme(savedTheme);

    // Dyslexic
    if (localStorage.getItem("icar_portal_dyslexic") === "true") {
      document.documentElement.classList.add("font-dyslexic");
    }

    const restoreMap = [
      ["a11y-highlight-links", "icar_portal_highlight_links"],
      ["a11y-invert", "icar_portal_invert"],
      ["a11y-low-saturation", "icar_portal_low_saturation"],
      ["a11y-text-spacing", "icar_portal_text_spacing"],
      ["a11y-line-height", "icar_portal_line_height"],
      ["a11y-hide-images", "icar_portal_hide_images"],
      ["a11y-big-cursor", "icar_portal_big_cursor"],
    ];
    restoreMap.forEach(([cls, key]) => {
      if (localStorage.getItem(key) === "true") {
        document.documentElement.classList.add(cls);
      }
    });

    this.syncActiveTiles();
  },

  setupExternalLinkInterceptors() {
    document.addEventListener("click", (e) => {
      const link = e.target.closest("a");
      if (!link) return;

      const href = link.getAttribute("href");
      if (!href) return;

      // Check if external (starts with http, not matching current host)
      if (href.startsWith("http://") || href.startsWith("https://")) {
        const url = new URL(href, window.location.origin);
        if (url.hostname !== window.location.hostname && !href.includes("javascript:")) {
          e.preventDefault();
          this.showExternalLinkModal(href, link.textContent.trim());
        }
      }
    });
  },

  showExternalLinkModal(targetUrl, linkText) {
    let modal = document.getElementById("modal-external-link");
    if (!modal) {
      modal = document.createElement("div");
      modal.id = "modal-external-link";
      modal.className = "portal-modal-overlay";
      modal.setAttribute("role", "dialog");
      modal.setAttribute("aria-modal", "true");
      modal.setAttribute("aria-labelledby", "ext-link-title");
      modal.innerHTML = `
        <div class="portal-modal-card">
          <div class="modal-header">
            <h3 id="ext-link-title" class="modal-title">External Website Notice (बाह्य वेबसाइट सूचना)</h3>
            <button class="modal-close" aria-label="Close dialog" onclick="window.ACCESSIBILITY.closeAllModals()">&times;</button>
          </div>
          <div class="modal-body">
            <p><strong>You are exiting the official website of ICAR - National Mission on High Yielding Seeds.</strong></p>
            <p>आप भारतीय कृषि अनुसंधान परिषद (भा.कृ.अनु.प.) की आधिकारिक वेबसाइट से बाहर जा रहे हैं।</p>
            <p class="ext-link-dest">Destination URL: <code id="ext-link-target"></code></p>
            <div class="alert-box alert-info">
              <p>Following GIGW 3.0 hyperlinking policy, ICAR is not responsible for the contents, privacy policies, or reliability of external third-party websites.</p>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" onclick="window.ACCESSIBILITY.closeAllModals()">Cancel (रद्द करें)</button>
            <a id="ext-link-proceed-btn" class="btn btn-primary" target="_blank" rel="noopener noreferrer">Proceed to External Link (आगे बढ़ें)</a>
          </div>
        </div>
      `;
      document.body.appendChild(modal);
    }

    document.getElementById("ext-link-target").textContent = targetUrl;
    const proceedBtn = document.getElementById("ext-link-proceed-btn");
    proceedBtn.href = targetUrl;
    proceedBtn.onclick = () => {
      this.closeAllModals();
    };

    modal.classList.add("active");
    this.trapFocus(modal);
  },

  trapFocus(element) {
    const focusableEls = element.querySelectorAll('a[href], button:not([disabled]), textarea:not([disabled]), input:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])');
    if (!focusableEls.length) return;
    const first = focusableEls[0];
    const last = focusableEls[focusableEls.length - 1];

    first.focus();

    element.onkeydown = (e) => {
      if (e.key === 'Tab') {
        if (e.shiftKey) {
          if (document.activeElement === first) {
            last.focus();
            e.preventDefault();
          }
        } else {
          if (document.activeElement === last) {
            first.focus();
            e.preventDefault();
          }
        }
      }
    };
  },

  closeAllModals() {
    document.querySelectorAll(".portal-modal-overlay.active").forEach(m => {
      m.classList.remove("active");
    });
  }
};

document.addEventListener("DOMContentLoaded", () => {
  window.ACCESSIBILITY.init();
});
