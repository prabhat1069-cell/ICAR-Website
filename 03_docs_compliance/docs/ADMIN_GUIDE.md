# Operational Guide for Portal Administrators & Content Managers
## ICAR – National Mission on High Yielding Seeds

### 1. Overview of Government Content Governance
Under **GIGW 3.0** guidelines, all government websites must enforce strict separation of duties and verification prior to public dissemination. The National Mission portal utilizes a **Maker-Checker Workflow Architecture**:

```
[Content Editor] ──Draft Saved──► [Nodal Reviewer] ──Concurrence──► [Director / Publisher] ──Live──► [Public Portal]
```

### 2. User Roles & Assigned Privileges
* **Super Administrator:** Manages administrative users, configures system policies, reviews full security audit logs, and monitors rate limiting.
* **Content Editor (Maker):** Prepares initial drafts for newly notified seed varieties, circulars, tenders, and press notes. Editors cannot publish live content directly.
* **Nodal Reviewer (Checker):** Cross-examines drafts against official Gazette notifications, Central Sub-Committee minutes, and legal mandates. Can approve or return drafts with remarks.
* **Director General / Publisher:** Final signing authority authorized to transition approved content to `Published` status on the public portal.
* **Document Manager:** Handles PDF uploading, verifying tagged accessibility (WCAG 2.1), and updating file sizes.

### 3. Step-by-Step Editorial Workflow
1. Navigate to the Admin Portal (`admin.html`).
2. Log in using government email credentials and two-factor authentication (MFA).
3. Under **Create New Content Item**, input the official variety dossier or circular parameters.
4. Click **Save as Draft**.
5. Once complete, select **Submit for Review**.
6. The Nodal Reviewer inspects the entry and clicks **Approve**.
7. The Publisher authorizes publication by clicking **Publish Live**.

### 4. Archival and Review Mandates
* **Quarterly Review:** All contact lists, nodal officers, and helpline numbers must be re-verified every 90 days.
* **Tender Archival:** Concluded tenders must be transferred to the archive within 15 days of the bid closing date.
