/**
 * ICAR - National Mission on High Yielding Seeds
 * Admin Application Logic & Central Maize CMS Operations
 * Aligned with GIGW 3.0, CERT-In, and Direct Administrative Access Rules
 */

window.ADMIN_APP = {
  currentTab: "overview",
  currentUser: null,
  varietyItems: [],
  grievanceList: [
    {
      id: "GRV-MAZ-2026-40196",
      name: "Ramesh Kumar",
      contact: "9876543210",
      state: "Punjab",
      category: "Seed Quality / Germination Failure",
      subject: "Germination rate query for Pusa Vivek QPM 9 Kharif batch",
      date: "2026-09-17",
      status: "UNDER_INVESTIGATION",
      notes: "Assigned to ICAR-IIMR Ludhiana Seed Testing Lab."
    },
    {
      id: "GRV-MAZ-2026-38104",
      name: "Sukhwinder Singh",
      contact: "9812345678",
      state: "Haryana",
      category: "Breeder / Foundation Seed Availability",
      subject: "Request for breeder seed indent allocation for KVK demonstration (HQPM 1)",
      date: "2026-09-16",
      status: "RESOLVED",
      notes: "Breeder seed allocation order ICAR/SEED/MAIZE/2026/89 issued."
    },
    {
      id: "GRV-MAZ-2026-29155",
      name: "Bhikhu Bhai Patel",
      contact: "9426012345",
      state: "Gujarat",
      category: "Spurious / Counterfeit Seed Reporting",
      subject: "Suspected uncertified sweet corn seed packets in Anand local market",
      date: "2026-09-15",
      status: "UNDER_INVESTIGATION",
      notes: "State Seed Inspector notified for spot sample collection."
    }
  ],
  announcements: [
    {
      id: "NOT-MAZ-001",
      textEn: "ICAR-IIMR announces release of biofortified provitamin-A maize hybrids for Kharif 2026 season.",
      textHi: "भा.कृ.अनु.प.-आईआईएमआर ने खरीफ 2026 हेतु प्रोविटामिन-ए जैव-संवर्धित मक्का संकरों के विमोचन की घोषणा की।",
      category: "Variety Release",
      status: "ACTIVE",
      date: "2026-09-17"
    },
    {
      id: "NOT-MAZ-002",
      textEn: "Subsidized breeder seed indents open for state seed corporations and certified growers.",
      textHi: "राज्य बीज निगमों एवं प्रमाणित उत्पादकों हेतु अनुदानित प्रजनक बीज मांग पोर्टल खुला।",
      category: "Breeder Seed",
      status: "ACTIVE",
      date: "2026-09-15"
    }
  ],

  // Filter states for variety table
  varFilterSearch: "",
  varFilterCategory: "all",
  varFilterStatus: "all",

  init() {
    const session = window.ADMIN_AUTH.getCurrentSession();
    if (!session) return;

    this.currentUser = session.user;
    this.loadVarieties();
    this.loadAnnouncements();
    this.renderUserProfile();
    this.renderStats();
    this.renderKpiDisplay();
    this.renderVarietyTable();
    this.renderGrievanceTable();
    this.renderNoticesTable();
    this.renderAuditLogs();
    this.bindEvents();
  },

  loadVarieties() {
    // Check localStorage first, otherwise load from window.PORTAL_DATA.varieties
    try {
      const saved = localStorage.getItem("icar_maize_varieties");
      if (saved) {
        const parsed = JSON.parse(saved);
        if (Array.isArray(parsed) && parsed.length > 0) {
          this.varietyItems = parsed;
          return;
        }
      }
    } catch (e) {
      console.warn("Could not load from localStorage:", e);
    }

    if (window.PORTAL_DATA && Array.isArray(window.PORTAL_DATA.varieties)) {
      // Clone so we can mutate safely
      this.varietyItems = JSON.parse(JSON.stringify(window.PORTAL_DATA.varieties));
      this.saveVarietiesToStorage(false);
    }
  },

  saveVarietiesToStorage(notify = true) {
    try {
      localStorage.setItem("icar_maize_varieties", JSON.stringify(this.varietyItems));
      // Also update window.PORTAL_DATA.varieties in memory if loaded
      if (window.PORTAL_DATA) {
        window.PORTAL_DATA.varieties = this.varietyItems;
      }
      if (notify) {
        this.showToast("Database updated & synchronized with Public Portal!");
      }
    } catch (e) {
      console.error("Failed to save varieties to localStorage:", e);
    }
  },

  loadAnnouncements() {
    try {
      const saved = localStorage.getItem("icar_maize_announcements");
      if (saved) {
        const parsed = JSON.parse(saved);
        if (Array.isArray(parsed) && parsed.length > 0) {
          this.announcements = parsed;
        }
      }
    } catch (e) {
      console.warn("Could not load announcements:", e);
    }
  },

  saveAnnouncementsToStorage() {
    try {
      localStorage.setItem("icar_maize_announcements", JSON.stringify(this.announcements));
    } catch (e) {
      console.error("Failed to save announcements:", e);
    }
  },

  renderUserProfile() {
    const u = this.currentUser;
    const nameEl = document.getElementById("admin-user-name");
    const roleEl = document.getElementById("admin-user-role");

    if (nameEl) nameEl.textContent = u.name;
    if (roleEl) roleEl.textContent = u.role;
  },

  switchTab(tabId) {
    this.currentTab = tabId;
    document.querySelectorAll(".sidebar-item").forEach(item => {
      item.classList.remove("active");
      if (item.getAttribute("data-tab") === tabId) {
        item.classList.add("active");
      }
    });

    document.querySelectorAll(".admin-tab-pane").forEach(pane => {
      pane.classList.add("hidden");
    });

    const targetPane = document.getElementById(`pane-${tabId}`);
    if (targetPane) targetPane.classList.remove("hidden");
  },

  bindEvents() {
    // Tab links
    document.querySelectorAll(".sidebar-link[data-tab]").forEach(link => {
      link.addEventListener("click", (e) => {
        e.preventDefault();
        const tab = link.getAttribute("data-tab");
        this.switchTab(tab);
      });
    });

    // Variety search & filters
    const searchInput = document.getElementById("admin-var-search");
    if (searchInput) {
      searchInput.addEventListener("input", (e) => {
        this.varFilterSearch = e.target.value.toLowerCase().trim();
        this.renderVarietyTable();
      });
    }

    const catFilter = document.getElementById("admin-var-category-filter");
    if (catFilter) {
      catFilter.addEventListener("change", (e) => {
        this.varFilterCategory = e.target.value;
        this.renderVarietyTable();
      });
    }

    const statusFilter = document.getElementById("admin-var-status-filter");
    if (statusFilter) {
      statusFilter.addEventListener("change", (e) => {
        this.varFilterStatus = e.target.value;
        this.renderVarietyTable();
      });
    }

    // Form Edit Variety
    const editForm = document.getElementById("form-edit-variety");
    if (editForm) {
      editForm.addEventListener("submit", (e) => {
        e.preventDefault();
        this.handleSaveVarietyEdit();
      });
    }

    // Form Add Variety
    const addForm = document.getElementById("form-add-variety");
    if (addForm) {
      addForm.addEventListener("submit", (e) => {
        e.preventDefault();
        this.handleAddVariety();
      });
    }

    // Form Edit KPIs
    const kpiForm = document.getElementById("form-edit-kpis");
    if (kpiForm) {
      kpiForm.addEventListener("submit", (e) => {
        e.preventDefault();
        this.handleSaveKpis();
      });
    }

    // Form Add Notice
    const noticeForm = document.getElementById("form-add-notice");
    if (noticeForm) {
      noticeForm.addEventListener("submit", (e) => {
        e.preventDefault();
        this.handleAddNotice();
      });
    }
  },

  renderStats() {
    const totalEl = document.getElementById("stat-total-varieties");
    const pendingEl = document.getElementById("stat-pending-review");
    const publishedEl = document.getElementById("stat-published-items");
    const grvEl = document.getElementById("stat-active-grievances");

    if (totalEl) totalEl.textContent = this.varietyItems.length;
    if (pendingEl) pendingEl.textContent = this.varietyItems.filter(v => v.status === "IN_REVIEW" || v.status === "DRAFT").length;
    if (publishedEl) publishedEl.textContent = this.varietyItems.filter(v => v.status === "PUBLISHED" || !v.status || v.status.includes("Verified") || v.status === "APPROVED").length;
    if (grvEl) grvEl.textContent = this.grievanceList.filter(g => g.status !== "RESOLVED" && g.status !== "CLOSED").length;
  },

  renderKpiDisplay() {
    const s = window.PORTAL_DATA ? window.PORTAL_DATA.statistics : {
      certifiedSeedTargetLakhQuintals: 24.8,
      participatingInstitutes: 34,
      kvkCentres: 731,
      statesCovered: 26,
      farmersReachedLakh: 42.5
    };

    const targetEl = document.getElementById("kpi-display-target");
    const instEl = document.getElementById("kpi-display-institutes");
    const kvkEl = document.getElementById("kpi-display-kvk");
    const statesEl = document.getElementById("kpi-display-states");
    const farmersEl = document.getElementById("kpi-display-farmers");

    if (targetEl) targetEl.textContent = `${s.certifiedSeedTargetLakhQuintals} Lakh Quintals`;
    if (instEl) instEl.textContent = `${s.participatingInstitutes} Institutes`;
    if (kvkEl) kvkEl.textContent = `${s.kvkCentres} Hubs`;
    if (statesEl) statesEl.textContent = `${s.statesCovered} States`;
    if (farmersEl) farmersEl.textContent = `${s.farmersReachedLakh} Lakh`;
  },

  /* ==========================================================
     VARIETY MANAGEMENT & DIRECT EDITING
  ========================================================== */

  getFilteredVarieties() {
    return this.varietyItems.filter(v => {
      // Category
      if (this.varFilterCategory !== "all" && v.category !== this.varFilterCategory) {
        return false;
      }
      // Status
      if (this.varFilterStatus !== "all") {
        const normalized = this.normalizeStatus(v.status);
        if (normalized !== this.varFilterStatus) {
          return false;
        }
      }
      // Search
      if (this.varFilterSearch) {
        const text = `${v.id} ${v.code} ${v.category} ${v.agroZone || ''} ${v.breederInstitute || ''} ${v.specialTraits || ''} ${(v.recommendedStates || []).join(' ')}`.toLowerCase();
        if (!text.includes(this.varFilterSearch)) {
          return false;
        }
      }
      return true;
    });
  },

  normalizeStatus(st) {
    if (!st) return "PUBLISHED";
    const s = st.toUpperCase();
    if (s.includes("DRAFT")) return "DRAFT";
    if (s.includes("REVIEW")) return "IN_REVIEW";
    if (s.includes("APPROVED")) return "APPROVED";
    return "PUBLISHED";
  },

  renderVarietyTable() {
    const tbody = document.getElementById("admin-variety-tbody");
    const countBadge = document.getElementById("admin-var-count-badge");
    if (!tbody) return;

    const filtered = this.getFilteredVarieties();
    if (countBadge) countBadge.textContent = `${filtered.length} of ${this.varietyItems.length} Maize Cultivars`;

    if (filtered.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="6" style="text-align: center; padding: 24px; color: var(--admin-muted);">
            No Maize cultivars matched your search filters.
          </td>
        </tr>
      `;
      return;
    }

    tbody.innerHTML = filtered.map(item => {
      const statusKey = this.normalizeStatus(item.status);
      const catName = this.getCategoryLabel(item.category);

      return `
        <tr>
          <td>
            <strong>${item.id}</strong><br>
            ${item.biofortified ? '<span class="badge badge-approved" style="font-size:0.65rem; padding:2px 4px;">BIOFORTIFIED</span>' : ''}
          </td>
          <td>
            <div style="font-weight: 700; color: #0b3b60; font-size: 0.925rem;">${this.escapeHtml(item.code || item.variety)}</div>
            <div style="font-size: 0.775rem; color: #475569;">
              Type: <strong>${catName}</strong> &bull; Season: ${this.escapeHtml(item.season || "Kharif")}
            </div>
          </td>
          <td>
            <strong>${item.yieldPotential || "65.0 q/ha"}</strong><br>
            <small class="text-muted">Maturity: ${item.maturityDays || "90"} Days</small>
          </td>
          <td>${this.getStatusBadge(statusKey)}</td>
          <td><small class="text-muted">${item.notificationDate || "2026-09-15"}</small></td>
          <td>
            <div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
              <button class="btn-action-edit" onclick="window.ADMIN_APP.openEditVarietyModal('${item.id}')" title="Direct Edit all parameters">
                ✏️ Edit
              </button>
              
              <select onchange="window.ADMIN_APP.quickStatusChange('${item.id}', this.value)" style="font-size: 0.75rem; padding: 3px 6px; border-radius: 4px; border: 1px solid #cbd5e1; background: #f8fafc; font-weight: 600;">
                <option value="PUBLISHED" ${statusKey === 'PUBLISHED' ? 'selected' : ''}>Publish Live</option>
                <option value="APPROVED" ${statusKey === 'APPROVED' ? 'selected' : ''}>Approve</option>
                <option value="IN_REVIEW" ${statusKey === 'IN_REVIEW' ? 'selected' : ''}>In Review</option>
                <option value="DRAFT" ${statusKey === 'DRAFT' ? 'selected' : ''}>Draft</option>
              </select>

              <button class="btn-action-delete" onclick="window.ADMIN_APP.deleteVariety('${item.id}')" title="Delete cultivar">
                🗑️
              </button>
            </div>
          </td>
        </tr>
      `;
    }).join("");
  },

  getCategoryLabel(cat) {
    switch (cat) {
      case "biofortified_vitA": return "Biofortified Provitamin-A";
      case "qpm": return "Quality Protein Maize (QPM)";
      case "grain_hybrids": return "Grain / Field Hybrid";
      case "specialty_sweet": return "Sweet Corn";
      case "specialty_baby": return "Baby Corn";
      case "specialty_pop": return "Popcorn";
      default: return cat || "Single Cross Hybrid";
    }
  },

  getStatusBadge(statusKey) {
    switch (statusKey) {
      case "DRAFT": return `<span class="badge badge-draft">Draft (प्रारूप)</span>`;
      case "IN_REVIEW": return `<span class="badge badge-review">In Review (समीक्षाधीन)</span>`;
      case "APPROVED": return `<span class="badge badge-approved">Approved (स्वीकृत)</span>`;
      case "PUBLISHED": return `<span class="badge badge-published">Published Live</span>`;
      default: return `<span class="badge badge-published">Published Live</span>`;
    }
  },

  /* ==========================================================
     DIRECT EDIT MODAL
  ========================================================== */

  openEditVarietyModal(id) {
    const item = this.varietyItems.find(v => v.id === id);
    if (!item) {
      alert("Variety not found: " + id);
      return;
    }

    document.getElementById("edit-var-id-badge").textContent = item.id;
    document.getElementById("edit-var-id").value = item.id;
    document.getElementById("edit-var-code").value = item.code || item.variety || "";
    document.getElementById("edit-var-category").value = item.category || "grain_hybrids";
    document.getElementById("edit-var-season").value = item.season || "Kharif";
    document.getElementById("edit-var-yield").value = item.yieldPotential || "65.0 q/ha";
    document.getElementById("edit-var-avg-yield").value = item.averageYield || "";
    document.getElementById("edit-var-maturity").value = item.maturityDays || "90";
    document.getElementById("edit-var-maturity-cat").value = item.maturityCategory || "";
    document.getElementById("edit-var-status").value = this.normalizeStatus(item.status);
    document.getElementById("edit-var-zone").value = item.agroZone || "";
    document.getElementById("edit-var-states").value = Array.isArray(item.recommendedStates) ? item.recommendedStates.join(", ") : (item.recommendedStates || "");
    document.getElementById("edit-var-institute").value = item.breederInstitute || "ICAR-IIMR Ludhiana";
    document.getElementById("edit-var-disease").value = item.diseaseResistance || "";
    document.getElementById("edit-var-traits").value = item.specialTraits || "";
    document.getElementById("edit-var-biofortified").checked = Boolean(item.biofortified);

    this.openModal("modal-edit-variety");
  },

  handleSaveVarietyEdit() {
    const id = document.getElementById("edit-var-id").value;
    const item = this.varietyItems.find(v => v.id === id);
    if (!item) return;

    const rawStates = document.getElementById("edit-var-states").value.trim();
    const statesArr = rawStates ? rawStates.split(",").map(s => s.trim()).filter(Boolean) : [];

    // Direct in-place updates
    item.code = document.getElementById("edit-var-code").value.trim();
    item.variety = item.code;
    item.category = document.getElementById("edit-var-category").value;
    item.season = document.getElementById("edit-var-season").value.trim();
    item.yieldPotential = document.getElementById("edit-var-yield").value.trim();
    item.averageYield = document.getElementById("edit-var-avg-yield").value.trim();
    item.maturityDays = document.getElementById("edit-var-maturity").value.trim();
    item.maturityCategory = document.getElementById("edit-var-maturity-cat").value.trim();
    item.status = document.getElementById("edit-var-status").value;
    item.agroZone = document.getElementById("edit-var-zone").value.trim();
    item.recommendedStates = statesArr;
    item.breederInstitute = document.getElementById("edit-var-institute").value.trim();
    item.diseaseResistance = document.getElementById("edit-var-disease").value.trim();
    item.specialTraits = document.getElementById("edit-var-traits").value.trim();
    item.biofortified = document.getElementById("edit-var-biofortified").checked;
    item.notificationDate = new Date().toISOString().split("T")[0];

    this.closeModal("modal-edit-variety");
    this.saveVarietiesToStorage(true);
    this.renderStats();
    this.renderVarietyTable();

    this.logAuditEvent("VARIETY_DIRECT_EDIT", item.id, "SUCCESS");
  },

  /* ==========================================================
     ADD VARIETY (DIRECT REGISTER)
  ========================================================== */

  openAddVarietyModal() {
    document.getElementById("form-add-variety").reset();
    this.openModal("modal-add-variety");
  },

  handleAddVariety() {
    const code = document.getElementById("new-var-code").value.trim();
    const category = document.getElementById("new-var-category").value;
    const season = document.getElementById("new-var-season").value.trim();
    const yieldPotential = document.getElementById("new-var-yield").value.trim();
    const avgYield = document.getElementById("new-var-avg-yield").value.trim();
    const maturity = document.getElementById("new-var-maturity").value.trim();
    const maturityCat = document.getElementById("new-var-maturity-cat").value.trim();
    const status = document.getElementById("new-var-status").value;
    const zone = document.getElementById("new-var-zone").value.trim();
    const rawStates = document.getElementById("new-var-states").value.trim();
    const institute = document.getElementById("new-var-institute").value.trim();
    const disease = document.getElementById("new-var-disease").value.trim();
    const traits = document.getElementById("new-var-traits").value.trim();
    const biofortified = document.getElementById("new-var-biofortified").checked;

    if (!code) {
      alert("Please enter Cultivar Code & Name.");
      return;
    }

    const nextIndex = this.varietyItems.length + 1;
    const newId = "VAR-MAZ-" + String(nextIndex).padStart(3, "0");

    const newVariety = {
      id: newId,
      code: code,
      variety: code,
      crop: "Maize / Corn (मक्का)",
      category: category,
      season: season || "Kharif & Spring",
      yieldPotential: yieldPotential || "70.0 q/ha",
      averageYield: avgYield || yieldPotential,
      maturityDays: maturity || "90",
      maturityCategory: maturityCat || "Medium",
      agroZone: zone || "National Recommendation",
      recommendedStates: rawStates ? rawStates.split(",").map(s => s.trim()).filter(Boolean) : ["All India"],
      breederInstitute: institute || "ICAR-Indian Institute of Maize Research (IIMR)",
      diseaseResistance: disease || "Moderately resistant to TLB",
      specialTraits: traits || "High-yielding single cross hybrid.",
      biofortified: biofortified,
      status: status,
      notificationDate: new Date().toISOString().split("T")[0]
    };

    this.varietyItems.unshift(newVariety);
    this.closeModal("modal-add-variety");
    this.saveVarietiesToStorage(true);
    this.renderStats();
    this.renderVarietyTable();

    this.logAuditEvent("VARIETY_DIRECT_CREATE", newId, "SUCCESS");
  },

  deleteVariety(id) {
    const item = this.varietyItems.find(v => v.id === id);
    if (!item) return;

    if (confirm(`Are you sure you want to delete Maize cultivar [${item.code || id}] from the national registry? This action cannot be undone.`)) {
      this.varietyItems = this.varietyItems.filter(v => v.id !== id);
      this.saveVarietiesToStorage(true);
      this.renderStats();
      this.renderVarietyTable();
      this.logAuditEvent("VARIETY_DIRECT_DELETE", id, "SUCCESS");
    }
  },

  quickStatusChange(id, nextStatus) {
    const item = this.varietyItems.find(v => v.id === id);
    if (!item) return;

    const prev = item.status;
    item.status = nextStatus;
    this.saveVarietiesToStorage(false);
    this.renderStats();
    this.renderVarietyTable();
    this.showToast(`Status updated: [${item.code}] is now ${nextStatus}`);
    this.logAuditEvent("WORKFLOW_STATUS_OVERRIDE", `${id} (${prev} -> ${nextStatus})`, "SUCCESS");
  },

  resetToDefaultVarieties() {
    if (confirm("Reset the variety database to authentic ICAR default Maize catalog? Any test edits will be replaced.")) {
      localStorage.removeItem("icar_maize_varieties");
      if (window.PORTAL_DATA && Array.isArray(window.PORTAL_DATA.varieties)) {
        this.varietyItems = JSON.parse(JSON.stringify(window.PORTAL_DATA.varieties));
      }
      this.renderStats();
      this.renderVarietyTable();
      this.showToast("Maize catalog reset to official defaults.");
    }
  },

  /* ==========================================================
     MISSION KPIS DIRECT EDIT
  ========================================================== */

  openKpisModal() {
    const s = (window.PORTAL_DATA && window.PORTAL_DATA.statistics) ? window.PORTAL_DATA.statistics : {
      totalVarieties: 245,
      certifiedSeedTargetLakhQuintals: 24.8,
      participatingInstitutes: 34,
      kvkCentres: 731,
      statesCovered: 26,
      farmersReachedLakh: 42.5
    };

    document.getElementById("kpi-input-varieties").value = s.totalVarieties || this.varietyItems.length;
    document.getElementById("kpi-input-target").value = s.certifiedSeedTargetLakhQuintals || 24.8;
    document.getElementById("kpi-input-institutes").value = s.participatingInstitutes || 34;
    document.getElementById("kpi-input-kvk").value = s.kvkCentres || 731;
    document.getElementById("kpi-input-states").value = s.statesCovered || 26;
    document.getElementById("kpi-input-farmers").value = s.farmersReachedLakh || 42.5;

    this.openModal("modal-edit-kpis");
  },

  handleSaveKpis() {
    const s = {
      totalVarieties: parseInt(document.getElementById("kpi-input-varieties").value, 10) || 245,
      certifiedSeedTargetLakhQuintals: parseFloat(document.getElementById("kpi-input-target").value) || 24.8,
      participatingInstitutes: parseInt(document.getElementById("kpi-input-institutes").value, 10) || 34,
      kvkCentres: parseInt(document.getElementById("kpi-input-kvk").value, 10) || 731,
      statesCovered: parseInt(document.getElementById("kpi-input-states").value, 10) || 26,
      farmersReachedLakh: parseFloat(document.getElementById("kpi-input-farmers").value) || 42.5
    };

    if (window.PORTAL_DATA) {
      window.PORTAL_DATA.statistics = Object.assign(window.PORTAL_DATA.statistics, s);
    }
    try {
      localStorage.setItem("icar_maize_statistics", JSON.stringify(s));
    } catch (e) {
      console.error(e);
    }

    this.closeModal("modal-edit-kpis");
    this.renderKpiDisplay();
    this.showToast("National Mission KPIs updated live across all portals!");
    this.logAuditEvent("MISSION_KPIS_UPDATED", "SYSTEM_METRICS", "SUCCESS");
  },

  /* ==========================================================
     ANNOUNCEMENTS / TICKER MANAGEMENT
  ========================================================== */

  renderNoticesTable() {
    const tbody = document.getElementById("admin-notices-tbody");
    if (!tbody) return;

    if (this.announcements.length === 0) {
      tbody.innerHTML = `<tr><td colspan="5" style="text-align: center; color: var(--admin-muted); padding: 20px;">No announcements configured.</td></tr>`;
      return;
    }

    tbody.innerHTML = this.announcements.map(n => `
      <tr>
        <td><strong>${n.id}</strong></td>
        <td>
          <div style="font-weight: 600;">${this.escapeHtml(n.textEn)}</div>
          ${n.textHi ? `<div style="font-size: 0.8rem; color: #475569;">${this.escapeHtml(n.textHi)}</div>` : ''}
        </td>
        <td><span class="badge badge-info">${n.category}</span></td>
        <td>
          <span class="badge ${n.status === 'ACTIVE' ? 'badge-published' : 'badge-draft'}">
            ${n.status}
          </span>
        </td>
        <td>
          <div style="display: flex; gap: 6px;">
            <button class="btn btn-sm btn-secondary" onclick="window.ADMIN_APP.toggleNoticeStatus('${n.id}')">
              ${n.status === 'ACTIVE' ? 'Pause' : 'Activate'}
            </button>
            <button class="btn-action-delete" onclick="window.ADMIN_APP.deleteNotice('${n.id}')">
              🗑️
            </button>
          </div>
        </td>
      </tr>
    `).join("");
  },

  openAddNoticeModal() {
    document.getElementById("form-add-notice").reset();
    this.openModal("modal-add-notice");
  },

  handleAddNotice() {
    const en = document.getElementById("notice-text-en").value.trim();
    const hi = document.getElementById("notice-text-hi").value.trim();
    const cat = document.getElementById("notice-category").value;
    const status = document.getElementById("notice-status").value;

    if (!en) return;

    const nextId = "NOT-MAZ-" + String(this.announcements.length + 1).padStart(3, "0");
    this.announcements.unshift({
      id: nextId,
      textEn: en,
      textHi: hi,
      category: cat,
      status: status,
      date: new Date().toISOString().split("T")[0]
    });

    this.saveAnnouncementsToStorage();
    this.closeModal("modal-add-notice");
    this.renderNoticesTable();
    this.showToast("New announcement published live!");
    this.logAuditEvent("TICKER_ANNOUNCEMENT_CREATE", nextId, "SUCCESS");
  },

  toggleNoticeStatus(id) {
    const n = this.announcements.find(x => x.id === id);
    if (!n) return;
    n.status = n.status === "ACTIVE" ? "PAUSED" : "ACTIVE";
    this.saveAnnouncementsToStorage();
    this.renderNoticesTable();
    this.showToast(`Notice ${id} is now ${n.status}`);
  },

  deleteNotice(id) {
    if (confirm("Delete this announcement?")) {
      this.announcements = this.announcements.filter(x => x.id !== id);
      this.saveAnnouncementsToStorage();
      this.renderNoticesTable();
      this.showToast("Announcement removed.");
    }
  },

  /* ==========================================================
     GRIEVANCE DESK
  ========================================================== */

  renderGrievanceTable() {
    const tbody = document.getElementById("admin-grievance-tbody");
    if (!tbody) return;

    tbody.innerHTML = this.grievanceList.map(g => `
      <tr>
        <td><strong>${g.id}</strong></td>
        <td>
          <strong>${this.escapeHtml(g.name)}</strong> (${g.contact})<br>
          <small class="text-muted">State: ${g.state} | Filed: ${g.date}</small>
        </td>
        <td>
          <strong>${g.category}</strong><br>
          <small>${this.escapeHtml(g.subject)}</small>
        </td>
        <td>
          <span class="badge ${g.status === 'RESOLVED' ? 'badge-published' : 'badge-review'}">
            ${g.status}
          </span>
        </td>
        <td>
          <button class="btn btn-sm btn-secondary" onclick="window.ADMIN_APP.openGrievanceModal('${g.id}')">
            Resolve
          </button>
        </td>
      </tr>
    `).join("");
  },

  openGrievanceModal(id) {
    const g = this.grievanceList.find(x => x.id === id);
    if (!g) return;

    document.getElementById("mgrv-id").textContent = g.id;
    document.getElementById("mgrv-details").innerHTML = `
      <strong>Complainant:</strong> ${this.escapeHtml(g.name)} (${g.contact}, ${g.state})<br>
      <strong>Category:</strong> ${g.category}<br>
      <strong>Subject:</strong> ${this.escapeHtml(g.subject)}<br>
      <strong>Filed On:</strong> ${g.date}
    `;
    document.getElementById("mgrv-status-select").value = g.status;
    document.getElementById("mgrv-notes-input").value = g.notes || "";

    document.getElementById("btn-save-grievance").onclick = () => {
      g.status = document.getElementById("mgrv-status-select").value;
      g.notes = document.getElementById("mgrv-notes-input").value.trim();
      this.closeModal("modal-manage-grievance");
      this.renderStats();
      this.renderGrievanceTable();
      this.showToast(`Grievance ${g.id} updated to ${g.status}`);
      this.logAuditEvent("GRIEVANCE_STATUS_UPDATE", `${g.id} (${g.status})`, "SUCCESS");
    };

    this.openModal("modal-manage-grievance");
  },

  /* ==========================================================
     AUDIT TRAIL LOGGING (CERT-In Compliance)
  ========================================================== */

  renderAuditLogs() {
    const tbody = document.getElementById("admin-audit-table-body");
    if (!tbody) return;

    fetch("/api/audit-logs")
      .then(res => res.json())
      .then(logs => {
        tbody.innerHTML = logs.map(l => `
          <tr>
            <td><small>${l.timestamp}</small></td>
            <td><code>${l.user}</code> (${l.role})</td>
            <td><span class="badge ${l.action.includes('FAIL') || l.action.includes('BLOCK') ? 'badge-danger' : 'badge-approved'}">${l.action}</span></td>
            <td><code>${l.target}</code></td>
            <td><small>${l.ip}</small></td>
            <td><span class="badge badge-sm ${l.status === 'SUCCESS' ? 'badge-published' : 'badge-danger'}">${l.status}</span></td>
          </tr>
        `).join("");
      })
      .catch(() => {
        tbody.innerHTML = `
          <tr>
            <td>${new Date().toISOString().replace('T', ' ').substring(0, 19)} IST</td>
            <td><code>${this.currentUser ? this.currentUser.email : 'admin@icar.gov.in'}</code> (${this.currentUser ? this.currentUser.role : 'Super Admin'})</td>
            <td><span class="badge badge-approved">PORTAL_SESSION_ACTIVE</span></td>
            <td><code>MAIZE_REGISTRY_CMS</code></td>
            <td>127.0.0.1 (NICNET)</td>
            <td><span class="badge badge-published">SUCCESS</span></td>
          </tr>
        `;
      });
  },

  logAuditEvent(action, target, status) {
    const logItem = {
      timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19) + " IST",
      user: this.currentUser ? this.currentUser.email : "admin@icar.gov.in",
      role: this.currentUser ? this.currentUser.role : "Super Admin",
      action: action,
      target: target,
      ip: "127.0.0.1 (NICNET)",
      status: status
    };

    // Prepend to audit UI table immediately
    const tbody = document.getElementById("admin-audit-table-body");
    if (tbody) {
      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td><small>${logItem.timestamp}</small></td>
        <td><code>${logItem.user}</code> (${logItem.role})</td>
        <td><span class="badge badge-approved">${logItem.action}</span></td>
        <td><code>${logItem.target}</code></td>
        <td><small>${logItem.ip}</small></td>
        <td><span class="badge badge-sm badge-published">${logItem.status}</span></td>
      `;
      tbody.insertBefore(tr, tbody.firstChild);
    }
  },

  /* ==========================================================
     UI HELPERS & MODALS
  ========================================================== */

  openModal(id) {
    const m = document.getElementById(id);
    if (m) m.classList.add("active");
  },

  closeModal(id) {
    const m = document.getElementById(id);
    if (m) m.classList.remove("active");
  },

  showToast(message) {
    const existing = document.querySelector(".toast-notification");
    if (existing) existing.remove();

    const toast = document.createElement("div");
    toast.className = "toast-notification";
    toast.innerHTML = `<span style="font-size:1.2rem;">✓</span> ${this.escapeHtml(message)}`;
    document.body.appendChild(toast);

    setTimeout(() => {
      toast.style.opacity = "0";
      toast.style.transition = "opacity 0.4s";
      setTimeout(() => toast.remove(), 400);
    }, 3500);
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
  if (document.getElementById("admin-user-name")) {
    window.ADMIN_APP.init();
  }
});
