# Technical Architecture & Developer Handbook
## ICAR – National Mission on High Yielding Seeds

### 1. Technology Architecture
The web portal is built using a zero-external-dependency, high-performance architecture optimized for government networks and assistive devices:
* **Frontend:** Semantic HTML5, Vanilla CSS3 (Custom Government Design System), Modular JavaScript. Zero heavy third-party runtime frameworks (React/Vue/jQuery/Tailwind) loaded from external CDNs, ensuring complete data privacy and offline resiliency.
* **Server Runtime:** Native PowerShell (`backend/server.ps1`) using `System.Net.HttpListener` for local environments and testing.
* **Production Reverse Proxy:** Nginx (`backend/nginx.conf`) or IIS (`backend/web.config`) with strict CERT-In security response headers.
* **Relational Database:** PostgreSQL 14+ schema (`backend/schema.sql`) enforcing row-level audit logging, foreign keys, and ENUM status pipelines.

### 2. Running the Portal Locally
To launch the native HTTP server:
```powershell
# From the project root
npm run dev
```
Open your browser at `http://localhost:8080/`.

### 3. CERT-In Mandated Security Headers
Every HTTP response is enriched with:
* `Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; connect-src 'self'; frame-ancestors 'none'; form-action 'self';`
* `Strict-Transport-Security: max-age=31536000; includeSubDomains; preload`
* `X-Content-Type-Options: nosniff`
* `X-Frame-Options: SAMEORIGIN`
* `Referrer-Policy: strict-origin-when-cross-origin`
* `Permissions-Policy: geolocation=(), camera=(), microphone=()`

### 4. Database Schema Deployment
To initialize the production database on PostgreSQL:
```bash
psql -h <db_host> -U <db_user> -d icar_seeds -f backend/schema.sql
```
