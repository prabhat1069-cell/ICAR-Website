# ICAR – Maize Genetics Unit | National Mission on High Yielding Seeds

Official web portal for the **ICAR – Maize Genetics Unit (National Mission on High Yielding Seeds)** under the Indian Council of Agricultural Research (ICAR) and Ministry of Agriculture & Farmers Welfare, Government of India.

---

## Folder Structure

| Folder | Category | Description |
| :--- | :--- | :--- |
| **`01_laravel_app/`** | Active Web Application | Laravel 12 + Vite application (`app/`, `resources/`, `routes/`, `public/`, `database/`) |
| **`02_legacy_portal/`** | Legacy PHP & Static HTML Portal | Original PHP/HTML pages, `admin-portal/`, `api/`, `assets/`, `backend/`, `config/`, `includes/` |
| **`03_docs_compliance/`** | Documentation & Compliance | Architecture guides, admin/developer docs, conversation summaries, `compliance/`, and `GIGW 3.0.pdf` |
| **`04_installers/`** | Installers & Binaries *(git-ignored)* | Local installer executables (`Antigravity-x64.exe`, XAMPP installer) |

---

## Key Features

- **GIGW 3.0 & WCAG Accessibility**: Compact top-bar **Accessibility Tools** popover (high contrast, dark mode, link highlighting, color invert, saturation, font sizing, text spacing, line height, dyslexia font, hide images, big cursor, voice helper) and **English / हिन्दी** language switcher.
- **Homepage Hero Slider**: Full-width responsive 4-slide hero showcase with manual arrow/dot controls and auto-crossfade.
- **Mission Milestones & Cultivar Registry**: Live statistics, searchable/filterable maize cultivar database (`SeedVarietySeeder`), and detail views.
- **Interactive GIS India Map**: 34 ICAR centres and SAUs across 26 states/UTs with crop mandate filters and detail cards.
- **Citizen Grievance & Documents**: Online grievance submission with tracking IDs, official circulars, and XML/HTML sitemaps.

---

## Local Development Setup (`01_laravel_app/`)

### Prerequisites
- PHP 8.2+ (e.g., `C:\xampp\php\php.exe`)
- Composer
- Node.js & npm

### First-Time Setup
```powershell
cd d:\ICAR\01_laravel_app
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
```

### Running Locally
Start the Vite asset dev server (port `5174`):
```powershell
cd d:\ICAR\01_laravel_app
npm run dev
```

In a second terminal, start the PHP server (port `8000`):
```powershell
cd d:\ICAR\01_laravel_app
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t public
```

Open `http://127.0.0.1:8000` in your browser.

---

## Git & Security Practices

- **Never commit** `.env`, private keys (`*.key`, `*.pem`), local SQLite databases (`*.sqlite`), `node_modules/`, `vendor/`, or installers (`04_installers/`).
- Always run `git status` and test `http://127.0.0.1:8000` before committing and pushing changes.
