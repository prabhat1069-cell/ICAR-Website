/**
 * ICAR - National Mission on High Yielding Seeds
 * Government CMS & Content Approval Workflow (Maker-Checker Architecture)
 * RBAC & Audit Trail Logging Aligned with CERT-In & GIGW 3.0
 */

window.PORTAL_ADMIN = {
  currentRole: "Editor", // Editor, Reviewer, Publisher, SuperAdmin
  currentUser: "rajesh.sharma@icar.gov.in (Content Editor)",

  workflowItems: [
    {
      id: "ITEM-MAZ-2026-089",
      title: "Notification of Biofortified Provitamin-A Maize Hybrid Pusa Vivek QPM 9",
      category: "Seed Variety",
      author: "Dr. K. S. Verma (Maize Breeder, ICAR-IARI)",
      createdDate: "2026-09-15 11:30 IST",
      currentStatus: "Draft",
      version: "1.0",
      history: [
        { status: "Draft", by: "Dr. K. S. Verma", date: "2026-09-15 11:30 IST", remarks: "Initial variety dossier prepared from AICRP Maize field trials." }
      ]
    },
    {
      id: "ITEM-MAZ-2026-088",
      title: "Office Memorandum: Revised Hybrid Maize Seed Subsidies for Hill & Tribal States 2026-27",
      category: "Circular / OM",
      author: "P. R. Nair (Section Officer, DARE)",
      createdDate: "2026-09-14 15:45 IST",
      currentStatus: "In Review",
      version: "1.1",
      history: [
        { status: "Draft", by: "P. R. Nair", date: "2026-09-14 15:45 IST", remarks: "Drafted per Maize Mission Steering Committee minutes." },
        { status: "In Review", by: "S. K. Gupta (Reviewer)", date: "2026-09-15 09:20 IST", remarks: "Under review with ICAR Finance Division." }
      ]
    },
    {
      id: "ITEM-MAZ-2026-087",
      title: "Annual Breeder Maize Seed Indent Allocation Schedule for Kharif 2027",
      category: "Circular",
      author: "Dr. Ananya Roy (Project Coordinator - Maize, ICAR-IIMR)",
      createdDate: "2026-09-12 10:15 IST",
      currentStatus: "Approved",
      version: "1.2",
      history: [
        { status: "Draft", by: "Dr. Ananya Roy", date: "2026-09-12 10:15 IST", remarks: "Uploaded compilation from 26 maize producing states." },
        { status: "In Review", by: "S. K. Gupta (Reviewer)", date: "2026-09-13 14:10 IST", remarks: "Verified state allocations against ICAR-IIMR breeder capacity." },
        { status: "Approved", by: "Dr. S. Ayyappan (Director General / Publisher)", date: "2026-09-14 11:00 IST", remarks: "Approved for public notification." }
      ]
    },
    {
      id: "ITEM-MAZ-2026-084",
      title: "Gazette Notification: Release of 12 New Single Cross Hybrid & Specialty Sweet Corn Cultivars",
      category: "Gazette Notification",
      author: "Maize Science Division, ICAR HQ",
      createdDate: "2026-09-10 09:00 IST",
      currentStatus: "Published",
      version: "2.0",
      history: [
        { status: "Draft", by: "Maize Science Division", date: "2026-09-10 09:00 IST", remarks: "Central Sub-Committee on Crop Standards draft submitted." },
        { status: "In Review", by: "ADG (Seeds)", date: "2026-09-11 10:30 IST", remarks: "Concurrence of Legal Cell obtained." },
        { status: "Approved", by: "Deputy Director General (Crop Science)", date: "2026-09-11 16:00 IST", remarks: "Signed off." },
        { status: "Published", by: "Govt Press / Super Admin", date: "2026-09-12 10:00 IST", remarks: "Live on portal and Gazette archive." }
      ]
    }
  ],

  auditLogs: [
    { timestamp: "2026-09-17 11:42:15 IST", user: "rajesh.sharma@icar.gov.in", role: "Editor", action: "CONTENT_DRAFT_SAVED", target: "ITEM-2026-089", ip: "10.24.112.5 (NICNET)", status: "SUCCESS" },
    { timestamp: "2026-09-17 11:30:02 IST", user: "s.k.gupta@icar.gov.in", role: "Reviewer", action: "WORKFLOW_STATUS_CHANGE", target: "ITEM-2026-088", ip: "10.24.112.9 (NICNET)", status: "SUCCESS" },
    { timestamp: "2026-09-17 10:15:20 IST", user: "unauthorized_probe", role: "Anonymous", action: "FAILED_LOGIN_ATTEMPT", target: "AUTH_SERVICE", ip: "192.168.1.104", status: "BLOCKED_RATE_LIMIT" },
    { timestamp: "2026-09-17 09:00:10 IST", user: "superadmin@icar.gov.in", role: "SuperAdmin", action: "SECURITY_POLICY_VERIFIED", target: "SYSTEM_CONFIG", ip: "10.24.110.1 (NICNET)", status: "SUCCESS" }
  ],

  init() {
    this.renderRoleSelector();
    this.renderWorkflowTable();
    this.renderAuditLogs();
    this.bindEvents();
  },

  bindEvents() {
    const roleSelect = document.getElementById("admin-role-switcher");
    if (roleSelect) {
      roleSelect.addEventListener("change", (e) => {
        this.setRole(e.target.value);
      });
    }

    const newDraftForm = document.getElementById("form-new-cms-item");
    if (newDraftForm) {
      newDraftForm.addEventListener("submit", (e) => {
        e.preventDefault();
        this.handleCreateDraft(newDraftForm);
      });
    }
  },

  setRole(role) {
    this.currentRole = role;
    const roleProfiles = {
      Editor: "rajesh.sharma@icar.gov.in (Content Editor)",
      Reviewer: "s.k.gupta@icar.gov.in (Nodal Reviewer)",
      Publisher: "dg.icar@gov.in (Director General / Publisher)",
      SuperAdmin: "admin.sec@icar.gov.in (Super Administrator)"
    };
    this.currentUser = roleProfiles[role] || "officer@icar.gov.in";

    const badge = document.getElementById("admin-current-role-badge");
    if (badge) {
      badge.textContent = `Active Role: ${role} (${this.currentUser.split(" ")[0]})`;
    }

    this.renderWorkflowTable();
    if (window.ACCESSIBILITY) {
      window.ACCESSIBILITY.announce(`Switched admin perspective to ${role}`);
    }
  },

  renderRoleSelector() {
    const sel = document.getElementById("admin-role-switcher");
    if (sel) sel.value = this.currentRole;
    this.setRole(this.currentRole);
  },

  renderWorkflowTable() {
    const tbody = document.getElementById("cms-workflow-tbody");
    if (!tbody) return;

    tbody.innerHTML = this.workflowItems.map(item => {
      const allowedActions = this.getAllowedActions(item.currentStatus);

      return `
        <tr>
          <td><strong>${item.id}</strong></td>
          <td>
            <div class="cms-item-title">${this.escapeHtml(item.title)}</div>
            <small class="text-muted">${item.category} | Created by ${this.escapeHtml(item.author)} | Ver ${item.version}</small>
          </td>
          <td>${this.getStatusBadge(item.currentStatus)}</td>
          <td>${item.createdDate}</td>
          <td>
            <div class="cms-actions-group">
              ${allowedActions.map(act => `
                <button class="btn btn-sm ${act.btnClass}" onclick="window.PORTAL_ADMIN.triggerWorkflowAction('${item.id}', '${act.nextStatus}')">
                  ${act.label}
                </button>
              `).join(" ")}
              <button class="btn btn-sm btn-outline-secondary" onclick="window.PORTAL_ADMIN.viewHistory('${item.id}')">
                History
              </button>
            </div>
          </td>
        </tr>
      `;
    }).join("");
  },

  getStatusBadge(status) {
    switch (status) {
      case "Draft": return `<span class="badge badge-warning">Draft (प्रारूप)</span>`;
      case "In Review": return `<span class="badge badge-info">In Review (समीक्षाधीन)</span>`;
      case "Approved": return `<span class="badge badge-primary">Approved (स्वीकृत)</span>`;
      case "Published": return `<span class="badge badge-success">Published (प्रकाशित)</span>`;
      default: return `<span class="badge">${status}</span>`;
    }
  },

  getAllowedActions(status) {
    const actions = [];

    if (this.currentRole === "Editor") {
      if (status === "Draft") {
        actions.push({ nextStatus: "In Review", label: "Submit for Review (समीक्षा हेतु भेजें)", btnClass: "btn-primary" });
      }
    } else if (this.currentRole === "Reviewer") {
      if (status === "In Review") {
        actions.push({ nextStatus: "Approved", label: "Approve (स्वीकार करें)", btnClass: "btn-success" });
        actions.push({ nextStatus: "Draft", label: "Send Back for Revision", btnClass: "btn-outline-danger" });
      }
    } else if (this.currentRole === "Publisher" || this.currentRole === "SuperAdmin") {
      if (status === "Approved") {
        actions.push({ nextStatus: "Published", label: "Publish Live (सार्वजनिक करें)", btnClass: "btn-success" });
      }
      if (status === "Published") {
        actions.push({ nextStatus: "Archived", label: "Archive (संग्रहित करें)", btnClass: "btn-outline-secondary" });
      }
    }

    return actions;
  },

  triggerWorkflowAction(itemId, nextStatus) {
    const item = this.workflowItems.find(i => i.id === itemId);
    if (!item) return;

    const oldStatus = item.currentStatus;
    item.currentStatus = nextStatus;
    item.history.push({
      status: nextStatus,
      by: this.currentUser,
      date: new Date().toLocaleString("en-IN", { timeZone: "Asia/Kolkata" }) + " IST",
      remarks: `Workflow transition from ${oldStatus} to ${nextStatus} authorized by ${this.currentRole}.`
    });

    // Add to audit trail
    this.auditLogs.unshift({
      timestamp: new Date().toLocaleString("en-IN", { timeZone: "Asia/Kolkata" }) + " IST",
      user: this.currentUser.split(" ")[0],
      role: this.currentRole,
      action: `WORKFLOW_TRANSITION_${nextStatus.toUpperCase()}`,
      target: itemId,
      ip: "10.24.112.44 (NICNET)",
      status: "SUCCESS"
    });

    this.renderWorkflowTable();
    this.renderAuditLogs();
    alert(`Status for ${itemId} updated from [${oldStatus}] to [${nextStatus}] successfully.`);
  },

  viewHistory(itemId) {
    const item = this.workflowItems.find(i => i.id === itemId);
    if (!item) return;

    let modal = document.getElementById("modal-cms-history");
    if (!modal) {
      modal = document.createElement("div");
      modal.id = "modal-cms-history";
      modal.className = "portal-modal-overlay";
      modal.setAttribute("role", "dialog");
      modal.setAttribute("aria-modal", "true");
      modal.setAttribute("aria-labelledby", "hist-modal-title");
      document.body.appendChild(modal);
    }

    modal.innerHTML = `
      <div class="portal-modal-card">
        <div class="modal-header">
          <h3 id="hist-modal-title" class="modal-title">Governance Audit History: ${item.id}</h3>
          <button class="modal-close" onclick="window.ACCESSIBILITY.closeAllModals()">&times;</button>
        </div>
        <div class="modal-body">
          <p><strong>Document Title:</strong> ${this.escapeHtml(item.title)}</p>
          <ul class="workflow-timeline">
            ${item.history.map(h => `
              <li>
                <div class="timeline-status">${this.getStatusBadge(h.status)}</div>
                <div class="timeline-meta">By: <strong>${this.escapeHtml(h.by)}</strong> on ${h.date}</div>
                <div class="timeline-remarks">${this.escapeHtml(h.remarks)}</div>
              </li>
            `).join("")}
          </ul>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" onclick="window.ACCESSIBILITY.closeAllModals()">Close History</button>
        </div>
      </div>
    `;

    modal.classList.add("active");
    if (window.ACCESSIBILITY) window.ACCESSIBILITY.trapFocus(modal);
  },

  handleCreateDraft(form) {
    const title = document.getElementById("draft-title").value.trim();
    const cat = document.getElementById("draft-category").value;
    const content = document.getElementById("draft-content").value.trim();

    if (!title || !content) {
      alert("Please enter title and content.");
      return;
    }

    const newId = "ITEM-2026-0" + Math.floor(90 + Math.random() * 9);
    this.workflowItems.unshift({
      id: newId,
      title: title,
      category: cat,
      author: this.currentUser,
      createdDate: new Date().toLocaleString("en-IN", { timeZone: "Asia/Kolkata" }) + " IST",
      currentStatus: "Draft",
      version: "1.0",
      history: [
        { status: "Draft", by: this.currentUser, date: new Date().toLocaleString("en-IN", { timeZone: "Asia/Kolkata" }) + " IST", remarks: "Created new content item draft." }
      ]
    });

    this.auditLogs.unshift({
      timestamp: new Date().toLocaleString("en-IN", { timeZone: "Asia/Kolkata" }) + " IST",
      user: this.currentUser.split(" ")[0],
      role: this.currentRole,
      action: "CONTENT_DRAFT_CREATED",
      target: newId,
      ip: "10.24.112.44 (NICNET)",
      status: "SUCCESS"
    });

    form.reset();
    this.renderWorkflowTable();
    this.renderAuditLogs();
    alert(`Draft ${newId} created successfully. Following GIGW Maker-Checker rules, it must be submitted for review prior to publishing.`);
  },

  renderAuditLogs() {
    const tbody = document.getElementById("admin-audit-tbody");
    if (!tbody) return;

    tbody.innerHTML = this.auditLogs.slice(0, 10).map(log => `
      <tr>
        <td><small>${log.timestamp}</small></td>
        <td><code>${log.user}</code> (${log.role})</td>
        <td><span class="badge ${log.action.includes('BLOCKED') ? 'badge-danger' : 'badge-info'}">${log.action}</span></td>
        <td><code>${log.target}</code></td>
        <td><small>${log.ip}</small></td>
        <td><span class="badge badge-sm ${log.status === 'SUCCESS' ? 'badge-success' : 'badge-danger'}">${log.status}</span></td>
      </tr>
    `).join("");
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
  if (document.getElementById("cms-workflow-tbody")) {
    window.PORTAL_ADMIN.init();
  }
});
