# ICAR National Seed Mission — Laravel Migration Guide

**Project:** ICAR – National Mission on High Yielding Seeds (Government of India)  
**Location:** `d:\ICAR\laravel-app`  
**Framework:** Laravel 12 (PHP 8.2+)  
**Compliance Standard:** GIGW 3.0 & CERT-In Cybersecurity Mandates  

---

## 🏗️ 1. Architecture Overview

The ICAR National Mission portal has been transitioned into an enterprise Laravel 12 application under `d:\ICAR\laravel-app`.

| Layer | Component | Location / File | Purpose |
| :--- | :--- | :--- | :--- |
| **Security Middleware** | `SecurityHeaders` | [`app/Http/Middleware/SecurityHeaders.php`](file:///d:/ICAR/laravel-app/app/Http/Middleware/SecurityHeaders.php) | Enforces CERT-In headers: CSP, HSTS, X-Content-Type-Options, X-Frame-Options, Permissions-Policy |
| **Models** | Eloquent ORM | [`app/Models/`](file:///d:/ICAR/laravel-app/app/Models/) | `SeedVariety`, `CropCategory`, `OfficialDocument`, `CitizenGrievance`, `Announcement`, `AuditTrailLog`, `IcarCentre` |
| **Database Migrations** | Schema Definitions | [`database/migrations/`](file:///d:/ICAR/laravel-app/database/migrations/) | 7 migrations for categories, varieties, documents, grievances, announcements, audit logs, and GIS map centres |
| **Database Seeders** | Verified Data | [`database/seeders/`](file:///d:/ICAR/laravel-app/database/seeders/) | Seeds all 245 notified varieties, 34 GIS research centres, official documents, and RBAC users |
| **Controllers** | HTTP Handlers | [`app/Http/Controllers/`](file:///d:/ICAR/laravel-app/app/Http/Controllers/) | `HomeController`, `VarietyController`, `DocumentController`, `GrievanceController`, `DashboardController`, `AboutController`, `ResearchController`, `PolicyController`, `SitemapController` |
| **Blade Views** | Accessible UI | [`resources/views/`](file:///d:/ICAR/laravel-app/resources/views/) | GIGW 3.0 layout (`layouts/app.blade.php`), home with interactive GIS map, varieties registry, documents, dashboard, grievance lodging & tracking, policies, and sitemap |
| **Static Assets** | Design System | [`public/assets/`](file:///d:/ICAR/laravel-app/public/assets/) | CSS3 Government Design System, accessibility typography, print stylesheets, Ashoka emblem SVG, and vanilla JS modules |

---

## 🗺️ 2. Web & API Route Matrix

| Method | URI | Route Name | Controller Action | Description |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | `HomeController@index` | Portal Home (Hero, updates ticker, stats, featured varieties, GIS Map) |
| `GET` | `/about` | `about` | `AboutController@index` | Mission vision, seed multiplication chain, participating institutes |
| `GET` | `/varieties` | `varieties.index` | `VarietyController@index` | Filterable National Variety Database & Registry |
| `GET` | `/varieties/{id}`| `varieties.show` | `VarietyController@show` | Dedicated cultivar agronomic & nutritional sheet |
| `GET` | `/research` | `research` | `ResearchController@index` | Genomics, Speed Breeding, Biofortification & AICRP trials |
| `GET` | `/documents` | `documents.index`| `DocumentController@index` | Gazette notifications, SOPs, circulars with SHA-256 integrity hashes |
| `GET` | `/dashboard` | `dashboard` | `DashboardController@index`| Mission analytics KPIs, interactive charts, and accessible data tables |
| `GET` | `/grievance` | `grievance.index`| `GrievanceController@index`| Citizen grievance tracking and lodging portal |
| `POST` | `/grievance` | `grievance.store`| `GrievanceController@store`| Handles grievance submission with automated tracking ID (`GRV-MAZ-...`) |
| `GET` | `/policies` | `policies` | `PolicyController@index` | Mandatory GIGW 3.0 policies (Accessibility, Privacy, Terms, CAP, CRP, Security) |
| `GET` | `/sitemap` | `sitemap` | `SitemapController@index` | Hierarchical HTML Sitemap with ARIA tree navigation |
| `GET` | `/sitemap.xml` | `sitemap.xml` | `SitemapController@xml` | Machine-readable search engine XML sitemap |
| `GET` | `/api/varieties`| `api.varieties` | `VarietyController@api` | JSON API endpoint for client-side search & filtering |
| `GET` | `/api/centres` | `api.centres` | Closure / DB | JSON API endpoint for 34 GIS map research institutions |
| `GET` | `/api/notices` | `api.notices` | Closure / DB | JSON API endpoint for active announcements |
| `GET` | `/api/stats` | `api.stats` | Closure / DB | JSON API endpoint for national summary metrics |

---

## 🚀 3. How to Run & Test

### Run Automated Tests
```powershell
cd d:\ICAR\laravel-app
php artisan test
```
All 13 Feature and Unit tests verify HTTP response codes, security headers, database persistence, and API JSON payloads:
```
PASS  Tests\Feature\IcarPortalTest (13 tests, 123 assertions)
```

### Launch Development Server
```powershell
cd d:\ICAR\laravel-app
php artisan serve --port=8000
```
Open in browser at: `http://localhost:8000`

---

## 🛡️ 4. GIGW 3.0 & CERT-In Adherence

1. **State Emblem & Government Identity**: Ashoka Lion SVG and GoI banner on all layouts.
2. **Accessibility Toolbar**: Text resizing (`A- / A / A+`), High Contrast Mode (>15:1 ratio), Dark Mode, Dyslexia typography, and Screen Reader Voice Helper.
3. **Bilingual Navigation**: Dynamic Hindi / English localization hooks (`data-i18n`).
4. **Skip to Main Content**: Accessible keyboard shortcut linking directly to `#main-content`.
5. **Security Headers**: Automatic injection of `Content-Security-Policy`, `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, and `Permissions-Policy`.
6. **Integrity & Auditing**: Every grievance and administrative action generates an immutable record in `audit_trail_logs`.

