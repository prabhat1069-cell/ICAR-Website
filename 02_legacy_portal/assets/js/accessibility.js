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

    // Keyboard shortcuts
    document.addEventListener("keydown", (e) => {
      // Escape closes open modals or drawers
      if (e.key === "Escape") {
        this.closeAllModals();
      }
    });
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
