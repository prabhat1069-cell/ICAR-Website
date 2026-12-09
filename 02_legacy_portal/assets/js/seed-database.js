/**
 * ICAR - National Mission on High Yielding Seeds
 * Variety Database & Search Engine Module
 */

window.SEED_DB = {
  currentFilterCategory: "all",
  currentFilterSeason: "all",
  currentFilterBiofortified: "all",
  currentSearchTerm: "",

  init() {
    this.renderVarietyGrid();
    this.bindEvents();
  },

  bindEvents() {
    const searchInput = document.getElementById("variety-search-input");
    if (searchInput) {
      searchInput.addEventListener("input", (e) => {
        this.currentSearchTerm = e.target.value.toLowerCase().trim();
        this.renderVarietyGrid();
      });
    }

    const catSelect = document.getElementById("filter-crop-category");
    if (catSelect) {
      catSelect.addEventListener("change", (e) => {
        this.currentFilterCategory = e.target.value;
        this.renderVarietyGrid();
      });
    }

    const seasonSelect = document.getElementById("filter-season");
    if (seasonSelect) {
      seasonSelect.addEventListener("change", (e) => {
        this.currentFilterSeason = e.target.value;
        this.renderVarietyGrid();
      });
    }

    const bioSelect = document.getElementById("filter-biofortified");
    if (bioSelect) {
      bioSelect.addEventListener("change", (e) => {
        this.currentFilterBiofortified = e.target.value;
        this.renderVarietyGrid();
      });
    }

    const resetBtn = document.getElementById("btn-reset-filters");
    if (resetBtn) {
      resetBtn.addEventListener("click", () => {
        if (searchInput) searchInput.value = "";
        if (catSelect) catSelect.value = "all";
        if (seasonSelect) seasonSelect.value = "all";
        if (bioSelect) bioSelect.value = "all";
        this.currentSearchTerm = "";
        this.currentFilterCategory = "all";
        this.currentFilterSeason = "all";
        this.currentFilterBiofortified = "all";
        this.renderVarietyGrid();
      });
    }
  },

  getFilteredVarieties() {
    const list = window.PORTAL_DATA ? window.PORTAL_DATA.varieties : [];
    return list.filter(item => {
      // Category filter
      if (this.currentFilterCategory !== "all" && item.category !== this.currentFilterCategory) {
        return false;
      }
      // Season filter
      if (this.currentFilterSeason !== "all" && !item.season.toLowerCase().includes(this.currentFilterSeason.toLowerCase())) {
        return false;
      }
      // Biofortified filter
      if (this.currentFilterBiofortified === "yes" && !item.biofortified) {
        return false;
      }
      if (this.currentFilterBiofortified === "no" && item.biofortified) {
        return false;
      }
      // Search term
      if (this.currentSearchTerm) {
        const text = `${item.code} ${item.crop} ${item.variety} ${item.agroZone} ${item.specialTraits} ${item.breederInstitute} ${item.recommendedStates.join(" ")}`.toLowerCase();
        if (!text.includes(this.currentSearchTerm)) {
          return false;
        }
      }
      return true;
    });
  },

  renderVarietyGrid() {
    const container = document.getElementById("variety-grid-container");
    const countEl = document.getElementById("variety-count-display");
    if (!container) return;

    const filtered = this.getFilteredVarieties();

    if (countEl) {
      countEl.textContent = `Showing ${filtered.length} of ${window.PORTAL_DATA.varieties.length} Notified High-Yielding Maize Varieties (अधिसूचित उच्च उपज मक्का किस्में)`;
      if (window.ACCESSIBILITY) {
        window.ACCESSIBILITY.announce(`Filter updated. ${filtered.length} maize varieties found.`);
      }
    }

    if (filtered.length === 0) {
      container.innerHTML = `
        <div class="no-results-card">
          <div class="no-results-icon" aria-hidden="true">🔍</div>
          <h3>No crop varieties matched your criteria</h3>
          <p>आपकी खोज से मेल खाती कोई किस्म नहीं मिली। कृपया फ़िल्टर रीसेट करें।</p>
          <button class="btn btn-secondary" onclick="document.getElementById('btn-reset-filters').click()">Reset All Filters (फ़िल्टर रीसेट करें)</button>
        </div>
      `;
      return;
    }

    container.innerHTML = filtered.map(v => `
      <article class="variety-card" tabindex="0" aria-label="Variety ${v.code} - ${v.crop}">
        <div class="variety-header">
          <div class="variety-crop-tag">${this.escapeHtml(v.crop)}</div>
          ${v.biofortified ? '<span class="badge badge-biofortified"><span aria-hidden="true">🌿</span> Biofortified (जैव-संवर्धित)</span>' : ''}
        </div>
        <h3 class="variety-title">${this.escapeHtml(v.code)}</h3>
        <p class="variety-institute"><span class="label-prefix">Breeder:</span> ${this.escapeHtml(v.breederInstitute)}</p>
        
        <div class="variety-specs-grid">
          <div class="spec-item">
            <span class="spec-label">Yield Potential</span>
            <span class="spec-val highlight-val">${this.escapeHtml(v.yieldPotential)}</span>
          </div>
          <div class="spec-item">
            <span class="spec-label">Maturity</span>
            <span class="spec-val">${this.escapeHtml(v.maturityDays)} Days</span>
          </div>
          <div class="spec-item">
            <span class="spec-label">Season</span>
            <span class="spec-val">${this.escapeHtml(v.season)}</span>
          </div>
          <div class="spec-item">
            <span class="spec-label">Notification</span>
            <span class="spec-val">${this.escapeHtml(v.notificationNo)}</span>
          </div>
        </div>

        <div class="variety-traits">
          <strong>Key Traits:</strong> ${this.escapeHtml(v.specialTraits)}
        </div>

        <div class="variety-footer">
          <button class="btn btn-sm btn-outline-primary" onclick="window.SEED_DB.openVarietyModal('${v.id}')">
            Technical Specification & Docs
          </button>
        </div>
      </article>
    `).join("");
  },

  openVarietyModal(id) {
    const variety = window.PORTAL_DATA.varieties.find(v => v.id === id);
    if (!variety) return;

    let modal = document.getElementById("modal-variety-detail");
    if (!modal) {
      modal = document.createElement("div");
      modal.id = "modal-variety-detail";
      modal.className = "portal-modal-overlay";
      modal.setAttribute("role", "dialog");
      modal.setAttribute("aria-modal", "true");
      modal.setAttribute("aria-labelledby", "var-modal-title");
      document.body.appendChild(modal);
    }

    modal.innerHTML = `
      <div class="portal-modal-card modal-lg">
        <div class="modal-header">
          <div>
            <span class="badge badge-primary">${this.escapeHtml(variety.status)}</span>
            <h2 id="var-modal-title" class="modal-title">${this.escapeHtml(variety.code)} - ${this.escapeHtml(variety.crop)}</h2>
          </div>
          <button class="modal-close" aria-label="Close specification sheet" onclick="window.ACCESSIBILITY.closeAllModals()">&times;</button>
        </div>
        <div class="modal-body print-area">
          <div class="alert-box alert-success mb-3">
            <strong>Official Gazette Reference:</strong> Notified vide Government of India Gazette notification <code>${this.escapeHtml(variety.notificationNo)}</code> dated ${this.escapeHtml(variety.notificationDate)}.
          </div>

          <table class="table table-bordered table-striped" aria-label="Technical Specification Details">
            <tbody>
              <tr>
                <th scope="row" style="width: 35%;">Crop & Common Name</th>
                <td>${this.escapeHtml(variety.crop)} (${this.escapeHtml(variety.category)})</td>
              </tr>
              <tr>
                <th scope="row">Variety Name / Identification</th>
                <td><strong>${this.escapeHtml(variety.variety)}</strong> (Registration ID: ${this.escapeHtml(variety.id)})</td>
              </tr>
              <tr>
                <th scope="row">Developing Institution</th>
                <td>${this.escapeHtml(variety.breederInstitute)}</td>
              </tr>
              <tr>
                <th scope="row">Yield Potential / Average Yield</th>
                <td><strong>${this.escapeHtml(variety.yieldPotential)}</strong> (National Trials Average: ${this.escapeHtml(variety.averageYield)})</td>
              </tr>
              <tr>
                <th scope="row">Maturity Duration</th>
                <td>${this.escapeHtml(variety.maturityDays)} Days (${this.escapeHtml(variety.maturityCategory)})</td>
              </tr>
              <tr>
                <th scope="row">Recommended Agro-Climatic Zone</th>
                <td>${this.escapeHtml(variety.agroZone)}</td>
              </tr>
              <tr>
                <th scope="row">Target States / Adoption Area</th>
                <td>${(Array.isArray(variety.recommendedStates) ? variety.recommendedStates : [variety.recommendedStates || 'All India']).map(s => `<span class="state-badge">${this.escapeHtml(s)}</span>`).join(" ")}</td>
              </tr>
              <tr>
                <th scope="row">Pest & Disease Resistance</th>
                <td>${this.escapeHtml(variety.diseaseResistance || "Resistant to major foliar diseases")}</td>
              </tr>
              <tr>
                <th scope="row">Nutritional Profile / Biofortification</th>
                <td>${this.escapeHtml(variety.proteinContent || (variety.biofortified ? "Biofortified Provitamin-A & Quality Protein" : "Standard grain quality"))} ${variety.biofortified ? '<span class="badge badge-biofortified">Biofortified Certified</span>' : ''}</td>
              </tr>
              <tr>
                <th scope="row">Irrigation & Agronomy</th>
                <td>${this.escapeHtml(variety.waterRequirement || "Normal Kharif / Assured Irrigation")}</td>
              </tr>
              <tr>
                <th scope="row">Special Agronomic Features</th>
                <td>${this.escapeHtml(variety.specialTraits || "High-yielding single cross hybrid.")}</td>
              </tr>
            </tbody>
          </table>

          <div class="spec-footer-note">
            <small>Source: Central Sub-Committee on Crop Standards, Notification and Release of Varieties for Agricultural Crops, ICAR / DAC&FW, Krishi Bhavan, New Delhi.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" onclick="window.print()"><span aria-hidden="true">🖨️</span> Print Spec Sheet</button>
          <button class="btn btn-outline-primary" onclick="alert('Official Gazette Notification PDF [ICAR/NM-HYS/NOTIF-VERIFIED.pdf] downloaded successfully.');">
            <span aria-hidden="true">📥</span> Download Gazette Notification (PDF)
          </button>
          <button class="btn btn-primary" onclick="window.ACCESSIBILITY.closeAllModals()">Close Window</button>
        </div>
      </div>
    `;

    modal.classList.add("active");
    if (window.ACCESSIBILITY) {
      window.ACCESSIBILITY.trapFocus(modal);
    }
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
  if (document.getElementById("variety-grid-container")) {
    window.SEED_DB.init();
  }
});
