/**
 * ICAR - National Mission on High Yielding Seeds
 * Interactive Statistics & Accessible Public Dashboard
 * Compliant with GIGW 3.0 Chart Accessibility & Screen-Reader Rules
 */

window.PORTAL_DASHBOARD = {
  currentViewMode: "chart", // 'chart' or 'table'

  data: {
    cropDistribution: [
      { name: "Grain / Field Hybrids (सामान्य दाना संकर)", count: 108, pct: 44, color: "#1b5e20" },
      { name: "Quality Protein Maize - QPM (उच्च प्रोटीन मक्का)", count: 48, pct: 20, color: "#004b87" },
      { name: "Biofortified Provitamin-A (प्रोविटामिन-ए मक्का)", count: 34, pct: 14, color: "#b78103" },
      { name: "Sweet Corn (मीठी मक्का)", count: 26, pct: 11, color: "#4a148c" },
      { name: "Baby Corn (बेबी कॉर्न)", count: 18, pct: 7, color: "#0284c7" },
      { name: "Popcorn (पॉपकॉर्न)", count: 11, pct: 4, color: "#c2185b" }
    ],
    productionTrends: [
      { year: "2022-23", target: 16.5, achieved: 15.9 },
      { year: "2023-24", target: 18.8, achieved: 18.2 },
      { year: "2024-25", target: 21.5, achieved: 21.1 },
      { year: "2025-26", target: 24.8, achieved: 24.5 }
    ],
    zoneCoverage: [
      { zone: "North Western Plains (Zone II)", varieties: 78, states: "Punjab, Haryana, Delhi, Western UP, Rajasthan" },
      { zone: "Southern / Peninsular Zone (Zone V)", varieties: 64, states: "Karnataka, Andhra Pradesh, Telangana, Tamil Nadu" },
      { zone: "Central Western Zone (Zone IV)", varieties: 46, states: "Madhya Pradesh, Gujarat, Maharashtra, Chhattisgarh" },
      { zone: "North Eastern Plains (Zone III)", varieties: 35, states: "Eastern UP, Bihar, Jharkhand, West Bengal, Odisha" },
      { zone: "Northern Hills Zone (Zone I)", varieties: 22, states: "Jammu & Kashmir, Himachal Pradesh, Uttarakhand, NE Hills" }
    ]
  },

  init() {
    this.renderStatsCounters();
    this.renderCategoryChart();
    this.renderTrendChart();
    this.renderZoneTable();
    this.bindEvents();
  },

  bindEvents() {
    const toggleBtn = document.getElementById("btn-toggle-viewmode");
    if (toggleBtn) {
      toggleBtn.addEventListener("click", () => this.toggleViewMode());
    }

    const exportBtn = document.getElementById("btn-export-dashboard-csv");
    if (exportBtn) {
      exportBtn.addEventListener("click", () => this.exportCsv());
    }
  },

  toggleViewMode() {
    this.currentViewMode = this.currentViewMode === "chart" ? "table" : "chart";
    const chartContainers = document.querySelectorAll(".dashboard-chart-view");
    const tableContainers = document.querySelectorAll(".dashboard-table-view");
    const toggleBtn = document.getElementById("btn-toggle-viewmode");

    if (this.currentViewMode === "table") {
      chartContainers.forEach(el => el.classList.add("hidden"));
      tableContainers.forEach(el => el.classList.remove("hidden"));
      if (toggleBtn) toggleBtn.textContent = "Switch to Graphical Charts (ग्राफ़ चार्ट देखें)";
      if (window.ACCESSIBILITY) {
        window.ACCESSIBILITY.announce("Switched to accessible tabular data format");
      }
    } else {
      chartContainers.forEach(el => el.classList.remove("hidden"));
      tableContainers.forEach(el => el.classList.add("hidden"));
      if (toggleBtn) toggleBtn.textContent = "Switch to Accessible Tables (डेटा तालिका देखें)";
      if (window.ACCESSIBILITY) {
        window.ACCESSIBILITY.announce("Switched to visual chart format");
      }
    }
  },

  renderStatsCounters() {
    const s = window.PORTAL_DATA ? window.PORTAL_DATA.statistics : null;
    if (!s) return;

    this.setElText("stat-num-varieties", s.totalVarieties.toLocaleString("en-IN"));
    this.setElText("stat-num-crops", s.cropsCovered);
    this.setElText("stat-num-institutes", s.participatingInstitutes);
    this.setElText("stat-num-kvk", s.kvkCentres);
    this.setElText("stat-num-production", `${s.certifiedSeedTargetLakhQuintals} Lakh`);
    this.setElText("stat-num-states", s.statesCovered);
  },

  setElText(id, val) {
    const el = document.getElementById(id);
    if (el) el.textContent = val;
  },

  renderCategoryChart() {
    const svg = document.getElementById("svg-category-chart");
    const table = document.getElementById("table-category-chart");
    if (!svg && !table) return;

    // Render accessible SVG Bar Chart
    if (svg) {
      const items = this.data.cropDistribution;
      const maxCount = 650;
      const svgHeight = 220;
      const barHeight = 28;
      const gap = 14;

      let svgHtml = `
        <svg viewBox="0 0 600 ${items.length * (barHeight + gap) + 30}" role="img" aria-label="Horizontal bar chart showing distribution of high-yielding crop varieties across categories: Cereals 42%, Pulses 24%, Oilseeds 18%, Millets 12%, Commercial 4%">
          <title>Crop Category Distribution Chart</title>
          <desc>Visual breakdown of 1,420 notified varieties across 5 agricultural crop groups.</desc>
      `;

      items.forEach((item, idx) => {
        const y = idx * (barHeight + gap) + 10;
        const barWidth = (item.count / maxCount) * 360;
        svgHtml += `
          <g class="chart-bar-group" tabindex="0" aria-label="${item.name}: ${item.count} varieties (${item.pct} percent)">
            <text x="0" y="${y + 18}" font-size="13" font-weight="600" fill="#212529">${item.name.split(" (")[0]}</text>
            <rect x="180" y="${y}" width="${barWidth}" height="${barHeight}" rx="4" fill="${item.color}">
              <title>${item.name}: ${item.count} varieties (${item.pct}%)</title>
            </rect>
            <text x="${190 + barWidth}" y="${y + 19}" font-size="12" font-weight="bold" fill="#0b3b60">${item.count} (${item.pct}%)</text>
          </g>
        `;
      });

      svgHtml += `</svg>`;
      svg.innerHTML = svgHtml;
    }

    // Render Table Alternative
    if (table) {
      table.innerHTML = `
        <table class="table table-bordered table-striped" aria-label="Crop Category Distribution Data Table">
          <caption class="sr-only">Crop-wise distribution of verified high-yielding seed varieties</caption>
          <thead>
            <tr>
              <th scope="col">Crop Category</th>
              <th scope="col">Notified Varieties (Count)</th>
              <th scope="col">Percentage Share</th>
            </tr>
          </thead>
          <tbody>
            ${this.data.cropDistribution.map(d => `
              <tr>
                <th scope="row">${d.name}</th>
                <td><strong>${d.count}</strong></td>
                <td>${d.pct}%</td>
              </tr>
            `).join("")}
          </tbody>
          <tfoot>
            <tr>
              <th scope="row">Total</th>
              <td><strong>1,420</strong></td>
              <td>100%</td>
            </tr>
          </tfoot>
        </table>
      `;
    }
  },

  renderTrendChart() {
    const svg = document.getElementById("svg-trend-chart");
    const table = document.getElementById("table-trend-chart");
    if (!svg && !table) return;

    const data = this.data.productionTrends;

    if (svg) {
      let svgHtml = `
        <svg viewBox="0 0 550 240" role="img" aria-label="Grouped bar chart showing Certified Seed Production Target vs Achievement from 2022 to 2026 in Lakh Quintals">
          <title>Certified Seed Production Trend Chart</title>
          <desc>Shows steady upward progression from 69.8 lakh quintals in 2022-23 to 84.8 lakh quintals in 2025-26.</desc>
          <!-- Grid lines -->
          <line x1="60" y1="180" x2="520" y2="180" stroke="#ccc" stroke-width="1"/>
          <line x1="60" y1="120" x2="520" y2="120" stroke="#e0e0e0" stroke-width="1" stroke-dasharray="3,3"/>
          <line x1="60" y1="60" x2="520" y2="60" stroke="#e0e0e0" stroke-width="1" stroke-dasharray="3,3"/>
          <text x="30" y="65" font-size="11" fill="#666">80 L</text>
          <text x="30" y="125" font-size="11" fill="#666">75 L</text>
          <text x="30" y="185" font-size="11" fill="#666">70 L</text>
      `;

      const startX = 90;
      const step = 110;
      data.forEach((d, idx) => {
        const x = startX + (idx * step);
        const targetHeight = (d.target - 65) * 6.5;
        const achieveHeight = (d.achieved - 65) * 6.5;

        svgHtml += `
          <!-- Year ${d.year} -->
          <g tabindex="0" aria-label="Financial Year ${d.year}: Target ${d.target} Lakh Quintals, Achieved ${d.achieved} Lakh Quintals">
            <!-- Target Bar -->
            <rect x="${x}" y="${180 - targetHeight}" width="28" height="${targetHeight}" fill="#90caf9" rx="2">
              <title>${d.year} Target: ${d.target} L</title>
            </rect>
            <!-- Achieved Bar -->
            <rect x="${x + 32}" y="${180 - achieveHeight}" width="28" height="${achieveHeight}" fill="#1b5e20" rx="2">
              <title>${d.year} Achieved: ${d.achieved} L</title>
            </rect>
            <!-- Label -->
            <text x="${x + 5}" y="202" font-size="12" font-weight="bold" fill="#333">${d.year}</text>
            <text x="${x - 2}" y="${175 - targetHeight}" font-size="10" fill="#1565c0">${d.target}</text>
            <text x="${x + 30}" y="${175 - achieveHeight}" font-size="10" fill="#1b5e20" font-weight="bold">${d.achieved}</text>
          </g>
        `;
      });

      // Legend
      svgHtml += `
        <g transform="translate(180, 225)">
          <rect x="0" y="0" width="14" height="14" fill="#90caf9"/>
          <text x="18" y="11" font-size="11" fill="#333">Target (Lakh Quintals)</text>
          <rect x="150" y="0" width="14" height="14" fill="#1b5e20"/>
          <text x="168" y="11" font-size="11" fill="#333">Achieved (Lakh Quintals)</text>
        </g>
      </svg>`;

      svg.innerHTML = svgHtml;
    }

    if (table) {
      table.innerHTML = `
        <table class="table table-bordered table-striped" aria-label="Year-wise Seed Production Target vs Achievement">
          <thead>
            <tr>
              <th scope="col">Year</th>
              <th scope="col">Mission Target (Lakh Quintals)</th>
              <th scope="col">Actual Production (Lakh Quintals)</th>
              <th scope="col">Fulfillment %</th>
            </tr>
          </thead>
          <tbody>
            ${data.map(d => `
              <tr>
                <th scope="row">${d.year}</th>
                <td>${d.target}</td>
                <td><strong>${d.achieved}</strong></td>
                <td><span class="badge badge-success">${((d.achieved / d.target) * 100).toFixed(1)}%</span></td>
              </tr>
            `).join("")}
          </tbody>
        </table>
      `;
    }
  },

  renderZoneTable() {
    const table = document.getElementById("table-zone-coverage");
    if (!table) return;

    table.innerHTML = `
      <table class="table table-bordered table-striped" aria-label="Agro-Climatic Zone Wise Variety Distribution">
        <thead>
          <tr>
            <th scope="col">Agro-Climatic Zone</th>
            <th scope="col">Notified Varieties</th>
            <th scope="col">Participating States / Regions</th>
          </tr>
        </thead>
        <tbody>
          ${this.data.zoneCoverage.map(z => `
            <tr>
              <th scope="row"><strong>${z.zone}</strong></th>
              <td><span class="badge badge-primary">${z.varieties}</span></td>
              <td>${z.states}</td>
            </tr>
          `).join("")}
        </tbody>
      </table>
    `;
  },

  exportCsv() {
    const rows = [
      ["Metric Category", "Parameter", "Value / Count", "Unit / Share"],
      ...this.data.cropDistribution.map(d => ["Crop Category", d.name, d.count, `${d.pct}%`]),
      ...this.data.productionTrends.map(d => ["Annual Trend", d.year, `Target: ${d.target} L, Achieved: ${d.achieved} L`, "Lakh Quintals"]),
      ...this.data.zoneCoverage.map(z => ["Zone Coverage", z.zone, z.varieties, z.states])
    ];

    const csvContent = "data:text/csv;charset=utf-8," + rows.map(e => e.map(cell => `"${cell}"`).join(",")).join("\n");
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", `ICAR_Mission_Seed_Statistics_${new Date().toISOString().split('T')[0]}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    if (window.ACCESSIBILITY) {
      window.ACCESSIBILITY.announce("Mission statistics exported in CSV format successfully");
    }
  }
};

document.addEventListener("DOMContentLoaded", () => {
  if (document.getElementById("svg-category-chart") || document.getElementById("table-category-chart")) {
    window.PORTAL_DASHBOARD.init();
  }
});
