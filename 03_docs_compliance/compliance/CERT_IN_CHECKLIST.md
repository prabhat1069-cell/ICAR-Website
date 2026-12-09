# CERT-In Cybersecurity Readiness Checklist
## Security Assessment & Hardening Architecture
**System:** ICAR – National Mission on High Yielding Seeds Portal  
**Framework:** CERT-In Security Guidelines for Government Websites & OWASP Top 10  
**Audit Posture:** Designed to align with applicable CERT-In security guidelines and audit requirements  

---

| Security Domain | CERT-In Requirement | Architecture Enforcement | Status |
| :--- | :--- | :--- | :--- |
| **Transport Security** | HTTPS Only & Strict Transport Security | Production TLS 1.3 only; `Strict-Transport-Security: max-age=31536000; includeSubDomains; preload`. | **ALIGNED** |
| **Injection Defense** | SQL / Command Injection Prevention | Parameterized queries in schema & API (`backend/schema.sql`, `backend/server.ps1`). Zero direct string concatenation. | **ALIGNED** |
| **XSS Defense** | Cross-Site Scripting Mitigation | Strict HTML entity escaping in JS renderers; strict `Content-Security-Policy` header blocking inline evaluations. | **ALIGNED** |
| **Clickjacking Defense** | Frame Ancestors Restriction | `X-Frame-Options: SAMEORIGIN` and CSP `frame-ancestors 'none'` applied on all web responses. | **ALIGNED** |
| **MIME Sniffing** | Content-Type Sniffing Protection | `X-Content-Type-Options: nosniff` on all static and dynamic responses. | **ALIGNED** |
| **Access Control (RBAC)**| Least Privilege & Separation of Duties | Maker-Checker model: Content Editor &ne; Reviewer &ne; Publisher. No direct publication without approval. | **ALIGNED** |
| **Authentication & MFA**| Strong Auth & Brute Force Lockout | 3 failed login attempts trigger temporary lockout; mandatory MFA architecture modeled in schema. | **ALIGNED** |
| **Audit Logging** | Anti-Tamper Activity Trails | System audit trail records User, Role, Action, Target, IP, and Status with 365-day retention (`audit_trail_logs`). | **ALIGNED** |
| **File Traversal Defense** | Path Traversal Protection | Strict relative path normalization against root directory. Traversal attacks (`../`) blocked with 403 Forbidden. | **ALIGNED** |
| **Data Protection** | Privacy-by-Design (DPDPA 2023) | Zero unnecessary personal data collection; citizen grievances encrypted with tracking ID. | **ALIGNED** |
| **Spam / Bot Protection**| Accessible Verification | Non-visual accessible math challenge replacing intrusive image-only CAPTCHAs. | **ALIGNED** |

---

> [!IMPORTANT]
> **Audit Readiness Mandate**: Final production deployment requires formal black-box and white-box vulnerability testing by a CERT-In empanelled auditing organization prior to DNS cutover to `seeds.icar.gov.in`.
