# ICAR National Seed Mission — Conversation & Integration Summary

**Date:** 28 September 2026  
**Project:** ICAR – National Mission on High Yielding Seeds (Government of India)  
**Location:** `d:\ICAR`  

---

## 📌 1. Work Completed in This Session

### A. Integrated "Collaborating ICAR Centres & SAUs" GIS Map Section
- **Placement:** Positioned directly after the **Featured High-Yielding & Biofortified Maize Cultivars** section on both:
  - [`index.php`](file:///d:/ICAR/index.php#L192-L524) (Dynamic PHP Home Page)
  - [`index.html`](file:///d:/ICAR/index.html#L299-L550) (Static Fallback Home Page)
- **Feature Highlights:**
  1. **SVG India Vector Map:** State path boundaries (`STATES` array) with smooth hover illumination and state highlight states (`.st.has`, `.st.on`).
  2. **34 NARS Research Sites (`SITES` array):** Accurate latitude/longitude pixel offsets across 26 States & UTs.
  3. **Interactive Crop Filter Pills:** Buttons for filtering pins by crop mandates:
     - 🌟 *All Components*
     - 🌽 *Maize & DH Facilities*
     - 🫘 *Pulses (Chickpea, Lentil, Pigeonpea...)*
     - 🌻 *Oilseeds (Mustard, Groundnut, Soybean...)*
     - 🥦 *Vegetables & Fruits*
     - ⭐ *Lead PIs Only*
  4. **State Jump Dropdown Selector:** Quick dropdown list enabling users to select any state and focus map pins instantly.
  5. **Floating Detail Popover Card:** Displays ICAR centre names, clickable official web page links (`target="_blank"`), Principal Investigator names, and tagged component chips (highlighting Lead Nodal PIs with ★ gold badges).
  6. **Live Stats & Map Legend:** Real-time counters for States (36), Centres (34+), and Components (19).

### B. Custom Design System & CSS Styling
Added modular CSS rules into [`assets/css/style.css`](file:///d:/ICAR/assets/css/style.css):
- `.icar-centres-section`: Gradient background (`linear-gradient(135deg, #f8fafc 0%, #edf4fc 100%)`).
- `.map-filter-bar` & `.map-pill`: Modern pill buttons with hover and active state styles.
- `.pin .ring` & `@keyframes pinPulse`: Pulsating location rings with distinct gold styling (`.pin.is-lead`) for Lead Nodal Institutions.
- `.tip` & `.card`: Glassmorphic tooltips (`backdrop-filter: blur(6px)`) and responsive details card.

### C. Webpage Architecture Documented
- Explained technical stack: Native PHP 8.2 with PDO database abstraction (`config/db.php`), vanilla JavaScript (`assets/js/`), custom CSS3 (`assets/css/style.css`), GIGW 3.0 & WCAG 2.1 AA accessibility compliance.
- Section-by-section breakdown from Government Identity Bar down to GIGW 3.0 Footer.

---

## 🏗️ 2. Core Architecture Summary

| Layer | Technology / File | Description |
| :--- | :--- | :--- |
| **Backend & Config** | [`config/db.php`](file:///d:/ICAR/config/db.php), [`config/config.php`](file:///d:/ICAR/config/config.php) | PDO MySQL connection pool, environment fallback, helpers |
| **Home Pages** | [`index.php`](file:///d:/ICAR/index.php), [`index.html`](file:///d:/ICAR/index.html) | Main mission home page with dynamic ticker, milestones, map & advisory |
| **Database Registry** | [`varieties.php`](file:///d:/ICAR/varieties.php), [`assets/js/seed-database.js`](file:///d:/ICAR/assets/js/seed-database.js) | Full ICAR-IIMR variety registry with biofortified & QPM filters |
| **Design System** | [`assets/css/style.css`](file:///d:/ICAR/assets/css/style.css) | GIGW 3.0 palette (`--gov-blue`, `--agri-green`, `--saffron`), grid & cards |
| **Print Compliance** | [`assets/css/print.css`](file:///d:/ICAR/assets/css/print.css) | `@media print` rules hiding non-content UI during page printing |
| **Accessibility** | [`assets/js/accessibility.js`](file:///d:/ICAR/assets/js/accessibility.js), [`assets/css/accessibility.css`](file:///d:/ICAR/assets/css/accessibility.css) | Text scaling (`A- / A / A+`), high-contrast dark mode, ARIA keyboard navigation |

---

## 🚀 3. How to Run & Test the Application

To launch the local development server on Windows:

```powershell
C:\xampp\php\php.exe -S localhost:8088 -t d:\ICAR
```

Then access the web app at:
- **Home Page (PHP):** `http://localhost:8088/index.php`
- **Home Page (Static HTML):** `http://localhost:8088/index.html`
- **Varieties Registry:** `http://localhost:8088/varieties.php`
- **Mission Dashboard:** `http://localhost:8088/dashboard.php`
- **Admin CMS Portal:** `http://localhost:8088/admin-portal/index.php`

---

## 📝 4. Next Steps & Ideas for Future Enhancements

1. **GIS Map GeoJSON Upgrade:** Optionally integrate a Leaflet / MapLibre vector map tile set if high-resolution district-level zooming is needed.
2. **Database-Driven Map Sites:** Connect the map pins directly to a MySQL database table (`icar_centres`) so admins can manage PIs and centre links via the Admin CMS portal.
3. **Downloadable PDF Summary:** Add an automated PDF export button for state-wise research station reports.
