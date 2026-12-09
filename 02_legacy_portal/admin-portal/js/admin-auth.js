/**
 * ICAR - National Mission on High Yielding Seeds
 * Admin Authentication & Session Management Module
 * Aligned with CERT-In Password & Brute-Force Lockout Standards
 */

window.ADMIN_AUTH = {
  // Official Preset Accounts
  ACCOUNTS: [
    {
      id: "admin@icar.gov.in",
      password: "Admin@ICAR2026!",
      name: "Dr. Firoz Hussain",
      role: "Super Admin",
      designation: "Secretary DARE & Director General, ICAR",
      permissions: ["ALL"]
    },
    {
      id: "editor@icar.gov.in",
      password: "Editor@ICAR2026!",
      name: "Vignesh Muthusamy",
      role: "Content Editor",
      designation: "Principal Technical Officer (Seeds)",
      permissions: ["CREATE_DRAFT", "EDIT_DRAFT", "SUBMIT_REVIEW"]
    },
    {
      id: "reviewer@icar.gov.in",
      password: "Reviewer@ICAR2026!",
      name: "Harsh",
      role: "Nodal Reviewer",
      designation: "Assistant Director General (Seed Quality Assurance)",
      permissions: ["REVIEW_DRAFT", "APPROVE_DRAFT", "REJECT_DRAFT"]
    },
    {
      id: "publisher@icar.gov.in",
      password: "Publisher@ICAR2026!",
      name: "Trupti",
      role: "Publisher",
      designation: "Deputy Director General (Crop Sciences)",
      permissions: ["PUBLISH_LIVE", "ARCHIVE_CONTENT"]
    }
  ],

  MAX_FAILED_ATTEMPTS: 3,
  LOCKOUT_MINUTES: 15,

  init() {
    this.checkSessionOnProtectedPages();
  },

  // Check lockout state
  getLockoutStatus() {
    const lockUntil = localStorage.getItem("icar_admin_locked_until");
    if (!lockUntil) return { isLocked: false };

    const now = new Date().getTime();
    const remainingMs = parseInt(lockUntil, 10) - now;

    if (remainingMs > 0) {
      return {
        isLocked: true,
        remainingMinutes: Math.ceil(remainingMs / 60000)
      };
    } else {
      localStorage.removeItem("icar_admin_locked_until");
      localStorage.removeItem("icar_admin_failed_attempts");
      return { isLocked: false };
    }
  },

  // Record failed attempt
  recordFailedAttempt() {
    let attempts = parseInt(localStorage.getItem("icar_admin_failed_attempts") || "0", 10) + 1;
    localStorage.setItem("icar_admin_failed_attempts", attempts.toString());

    if (attempts >= this.MAX_FAILED_ATTEMPTS) {
      const lockUntil = new Date().getTime() + (this.LOCKOUT_MINUTES * 60 * 1000);
      localStorage.setItem("icar_admin_locked_until", lockUntil.toString());
      return { lockedNow: true, remainingMinutes: this.LOCKOUT_MINUTES };
    }

    return { lockedNow: false, remainingAttempts: this.MAX_FAILED_ATTEMPTS - attempts };
  },

  // Reset failed attempts on success
  resetFailedAttempts() {
    localStorage.removeItem("icar_admin_failed_attempts");
    localStorage.removeItem("icar_admin_locked_until");
  },

  // Authenticate ID and Password
  authenticate(emailOrId, password) {
    const lock = this.getLockoutStatus();
    if (lock.isLocked) {
      return {
        success: false,
        error: `Account is temporarily locked due to excessive failed attempts. Please try again in ${lock.remainingMinutes} minute(s).`
      };
    }

    const cleanId = (emailOrId || "").trim().toLowerCase();
    const account = this.ACCOUNTS.find(a => a.id.toLowerCase() === cleanId && a.password === password);

    if (!account) {
      const failStatus = this.recordFailedAttempt();
      if (failStatus.lockedNow) {
        return {
          success: false,
          error: `Maximum attempts exceeded. Account locked for ${this.LOCKOUT_MINUTES} minutes in compliance with CERT-In brute-force prevention policy.`
        };
      } else {
        return {
          success: false,
          error: `Invalid Government ID or Password. ${failStatus.remainingAttempts} attempt(s) remaining before security lockout.`
        };
      }
    }

    // Success
    this.resetFailedAttempts();
    return {
      success: true,
      account: {
        id: account.id,
        name: account.name,
        role: account.role,
        designation: account.designation,
        permissions: account.permissions
      }
    };
  },

  // Create session
  createSession(account) {
    const session = {
      user: account,
      token: "ICAR-TOKEN-" + Math.random().toString(36).substring(2) + "-" + Date.now(),
      loginTime: new Date().toLocaleString("en-IN", { timeZone: "Asia/Kolkata" }),
      expiresAt: Date.now() + (20 * 60 * 1000) // 20 minutes
    };
    sessionStorage.setItem("icar_admin_session", JSON.stringify(session));
    return session;
  },

  getCurrentSession() {
    if (window.PHP_ADMIN_SESSION && window.PHP_ADMIN_SESSION.authenticated) {
      return {
        user: window.PHP_ADMIN_SESSION.user,
        token: "PHP_SESSION",
        loginTime: new Date().toLocaleString("en-IN", { timeZone: "Asia/Kolkata" }),
        expiresAt: Date.now() + (60 * 60 * 1000)
      };
    }

    const data = sessionStorage.getItem("icar_admin_session");
    if (!data) return null;

    try {
      const session = JSON.parse(data);
      if (Date.now() > session.expiresAt) {
        this.logout("Session expired due to inactivity. Please log in again.");
        return null;
      }
      return session;
    } catch (e) {
      return null;
    }
  },

  logout(reason) {
    sessionStorage.removeItem("icar_admin_session");
    if (reason) {
      alert(reason);
    }
    window.location.href = "logout.php";
  },

  checkSessionOnProtectedPages() {
    // If on dashboard page and not logged in, redirect to login
    const path = window.location.pathname.toLowerCase();
    if (path.includes("admin-portal") && !path.includes("login")) {
      const session = this.getCurrentSession();
      if (!session) {
        window.location.href = "login.php";
      }
    }
  }
};

document.addEventListener("DOMContentLoaded", () => {
  window.ADMIN_AUTH.init();
});
