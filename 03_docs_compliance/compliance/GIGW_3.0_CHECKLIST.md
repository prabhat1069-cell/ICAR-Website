# GIGW 3.0 Compliance Verification Matrix
## Guidelines for Indian Government Websites (Version 3.0)
**Portal:** ICAR – National Mission on High Yielding Seeds  
**Apex Authority:** Indian Council of Agricultural Research (ICAR), DARE, Ministry of Agriculture & Farmers Welfare  
**Evaluation Standard:** GIGW 3.0 (STQC / MeitY / NIC) & WCAG 2.1 Level AA  

---

| Clause ID | GIGW 3.0 Requirement Summary | Implementation Status | Technical Evidence / File Reference |
| :--- | :--- | :--- | :--- |
| **GIGW-1.1** | State Emblem & Government of India Identity | **COMPLIANT** | High-fidelity Ashoka Lion SVG and GoI banner on all pages ([`index.html`](../index.html)). |
| **GIGW-1.2** | Apex Department & Ministry Hierarchy | **COMPLIANT** | Ministry of Agriculture & DARE/ICAR clearly identified in top header. |
| **GIGW-2.1** | Multilingual Access (At least Hindi & English) | **COMPLIANT** | Full bilingual architecture with dynamic switcher ([`assets/js/i18n.js`](../assets/js/i18n.js)). |
| **GIGW-3.1** | Skip to Main Content Link | **COMPLIANT** | First focusable item with visible outline navigating to `#main-content`. |
| **GIGW-3.2** | Text Resizing Controls (A-, A, A+) | **COMPLIANT** | Interactive controls with dynamic root font scaling 90% to 125% ([`assets/js/accessibility.js`](../assets/js/accessibility.js)). |
| **GIGW-3.3** | High Contrast Mode & Themes | **COMPLIANT** | High-contrast Yellow on Black (>15:1 ratio) & Dark mode ([`assets/css/accessibility.css`](../assets/css/accessibility.css)). |
| **GIGW-3.4** | Accessible Focus Visible Indicators | **COMPLIANT** | 3px high-visibility contrasting focus outline with 2px offset on all interactive elements. |
| **GIGW-3.5** | Moving Content Controls (Pause / Play) | **COMPLIANT** | Notice ticker includes explicit Pause/Play toggle button. |
| **GIGW-3.6** | Non-Visual & Chart Alternatives | **COMPLIANT** | All dashboard SVG charts provide 1-click toggle to accessible data tables & CSV export ([`assets/js/dashboard.js`](../assets/js/dashboard.js)). |
| **GIGW-4.1** | External Link Advisory Notice | **COMPLIANT** | Intercepts external anchors with an explicit exit warning modal dialog. |
| **GIGW-5.1** | Mandatory Website Policies | **COMPLIANT** | Dedicated policy pages: Copyright, Privacy, Terms, Hyperlink, CAP, CRP, Security ([`policies.html`](../policies.html)). |
| **GIGW-5.2** | Content Ownership & Last Updated Metadata | **COMPLIANT** | Content owner and Last Updated timestamp rendered on all page footers. |
| **GIGW-6.1** | Discoverability & Sitemaps | **COMPLIANT** | Hierarchical HTML Sitemap ([`sitemap.html`](../sitemap.html)), XML sitemap ([`sitemap.xml`](../sitemap.xml)), and [`robots.txt`](../robots.txt). |
| **GIGW-7.1** | Document Repository Formatting | **COMPLIANT** | File type, size, date, language, and accessibility tags clearly marked ([`documents.html`](../documents.html)). |
| **GIGW-8.1** | Accessible Form Validation & Anti-Spam | **COMPLIANT** | Accessible error summaries, `aria-describedby` messages, and non-visual math CAPTCHA ([`assets/js/forms.js`](../assets/js/forms.js)). |
| **GIGW-9.1** | Maker-Checker Content Workflow | **COMPLIANT** | Multi-tier editorial review: Draft &rarr; In Review &rarr; Approved &rarr; Published ([`admin.html`](../admin.html)). |

---

> [!NOTE]
> **Deployment Requirement**: Formal STQC Website Quality Certification (CQW) is granted upon independent audit on the production `.gov.in` infrastructure.
