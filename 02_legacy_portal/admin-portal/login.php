<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * Secure Administrative Login (PHP Session & Database RBAC)
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$errorMessage = null;

// Server-side fallback submission handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errorMessage = "Security session expired. Please refresh the page.";
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $res = authenticate_credentials($email, $password);
        if ($res['success']) {
            // Check if OTP submitted directly
            if (!empty($_POST['otp'])) {
                $otpRes = verify_2fa_otp($_POST['otp']);
                if ($otpRes['success']) {
                    header('Location: index.php');
                    exit;
                } else {
                    $errorMessage = $otpRes['error'];
                }
            }
        } else {
            $errorMessage = $res['error'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Government Portal Administration Login | ICAR</title>
  <meta name="description" content="Secure administrative login for ICAR National Mission on High Yielding Seeds content managers and officials.">
  <link rel="stylesheet" href="css/admin.css">
</head>
<body class="login-body">

  <div class="login-card">
    <!-- Header -->
    <div class="login-header">
      <div style="display: flex; justify-content: center; gap: 12px; margin-bottom: 8px;">
        <img src="../assets/icons/emblem.svg" alt="Emblem of India" style="height: 46px;">
        <img src="../assets/icons/icar-logo.png" alt="ICAR Logo" style="height: 46px; object-fit: contain;">
        <img src="../assets/icons/iari-logo.png" alt="ICAR-IARI Logo" style="height: 46px; object-fit: contain;">
      </div>
      <h2>ICAR Central Administration Portal</h2>
      <p>National Mission on High Yielding Seeds (GIGW 3.0 &amp; CERT-In Secure CMS)</p>
    </div>

    <!-- Body -->
    <div class="login-body-content">
      <!-- Error / Alert Message -->
      <div id="login-alert" class="alert alert-danger <?= empty($errorMessage) ? 'hidden' : '' ?>" role="alert">
        <?= e($errorMessage) ?>
      </div>

      <!-- Quick Fill Credentials Box for Evaluation -->
      <div class="demo-credentials-box">
        <strong>Demo Government Credentials (Click to Auto-fill):</strong>
        <div style="display: flex; flex-wrap: wrap; gap: 4px; margin-top: 4px;">
          <button type="button" class="quick-role-btn" onclick="fillCreds('admin@icar.gov.in', 'Admin@ICAR2026!')">
            Super Admin
          </button>
          <button type="button" class="quick-role-btn" onclick="fillCreds('editor@icar.gov.in', 'Editor@ICAR2026!')">
            Content Editor
          </button>
          <button type="button" class="quick-role-btn" onclick="fillCreds('reviewer@icar.gov.in', 'Reviewer@ICAR2026!')">
            Nodal Reviewer
          </button>
          <button type="button" class="quick-role-btn" onclick="fillCreds('publisher@icar.gov.in', 'Publisher@ICAR2026!')">
            Publisher / DG
          </button>
        </div>
      </div>

      <!-- Login Form -->
      <form id="admin-login-form" method="POST" action="login.php" novalidate>
        <input type="hidden" name="csrf_token" id="admin-csrf-token" value="<?= e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="action" value="login">

        <div class="form-group">
          <label for="admin-user-id" class="form-label">Government Email or Employee ID</label>
          <input type="text" name="email" id="admin-user-id" class="form-control" placeholder="e.g. admin@icar.gov.in" required autocomplete="username">
        </div>

        <div class="form-group">
          <label for="admin-password" class="form-label">Password</label>
          <div class="password-wrapper">
            <input type="password" name="password" id="admin-password" class="form-control" placeholder="Enter secure password" required autocomplete="current-password">
            <button type="button" id="btn-toggle-pwd" class="btn-toggle-pwd" aria-label="Toggle password visibility">Show</button>
          </div>
        </div>

        <div class="form-group">
          <label for="admin-captcha" class="form-label">
            <span id="captcha-math-q">Security Math: What is 5 + 4?</span>
          </label>
          <input type="number" id="admin-captcha" class="form-control" style="max-width: 140px;" placeholder="Answer" required>
        </div>

        <div style="margin-top: 22px;">
          <button type="submit" id="btn-login-submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 0.95rem;">
            Secure Sign In (सुरक्षित लॉगिन)
          </button>
        </div>
      </form>

      <!-- Legal Warning -->
      <div class="legal-notice">
        <strong>Statutory Notice:</strong> This computer system is the property of the Government of India. Unauthorized access, alteration, or interception is strictly prohibited and punishable under Sections 43 &amp; 66 of the Information Technology Act, 2000. All activities are monitored and logged.
      </div>

      <div style="text-align: center; margin-top: 16px;">
        <a href="../index.php" style="font-size: 0.8125rem; color: #1e40af; text-decoration: none;">&larr; Return to Public Citizen Portal</a>
      </div>
    </div>
  </div>

  <!-- 2FA / OTP Verification Modal -->
  <div id="modal-otp-verification" class="modal-overlay" role="dialog" aria-modal="true">
    <div class="modal-box">
      <div class="modal-header">
        <h3 style="font-size: 1.1rem; color: #071e3d;">Two-Factor Authentication (2FA)</h3>
      </div>
      <div class="modal-body">
        <p class="mb-3">A one-time 6-digit security passkey has been transmitted to your registered government device.</p>
        <div class="alert alert-success" style="font-size: 0.8rem; margin-bottom: 14px;">
          <strong>Demo Passkey:</strong> Enter <code>123456</code> to complete sign in.
        </div>
        <div class="form-group">
          <label for="otp-code-input" class="form-label">Enter 6-Digit OTP Code</label>
          <input type="text" id="otp-code-input" class="form-control" placeholder="123456" maxlength="6" style="letter-spacing: 4px; font-weight: bold; font-size: 1.2rem; text-align: center;">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" onclick="document.getElementById('modal-otp-verification').classList.remove('active')">Cancel</button>
        <button id="btn-verify-otp" class="btn btn-primary">Verify &amp; Proceed</button>
      </div>
    </div>
  </div>

  <script>
    let n1 = Math.floor(Math.random() * 8) + 2;
    let n2 = Math.floor(Math.random() * 7) + 1;
    document.getElementById("captcha-math-q").textContent = `Security Math: What is ${n1} + ${n2}?`;

    function fillCreds(id, pwd) {
      document.getElementById("admin-user-id").value = id;
      document.getElementById("admin-password").value = pwd;
      document.getElementById("admin-captcha").value = n1 + n2;
      document.getElementById("login-alert").classList.add("hidden");
    }

    // Toggle password view
    const pwdInput = document.getElementById("admin-password");
    const toggleBtn = document.getElementById("btn-toggle-pwd");
    toggleBtn.addEventListener("click", () => {
      if (pwdInput.type === "password") {
        pwdInput.type = "text";
        toggleBtn.textContent = "Hide";
      } else {
        pwdInput.type = "password";
        toggleBtn.textContent = "Show";
      }
    });

    // Login submit with PHP REST API
    document.getElementById("admin-login-form").addEventListener("submit", async (e) => {
      e.preventDefault();
      const alertBox = document.getElementById("login-alert");
      alertBox.classList.add("hidden");

      const userVal = document.getElementById("admin-user-id").value.trim();
      const pwdVal = document.getElementById("admin-password").value;
      const captchaVal = parseInt(document.getElementById("admin-captcha").value.trim(), 10);

      if (!userVal || !pwdVal) {
        alertBox.textContent = "Please enter both Government ID and Password.";
        alertBox.classList.remove("hidden");
        return;
      }

      if (captchaVal !== (n1 + n2)) {
        alertBox.textContent = "Incorrect security math answer. Please re-calculate.";
        alertBox.classList.remove("hidden");
        return;
      }

      const submitBtn = document.getElementById("btn-login-submit");
      submitBtn.disabled = true;
      submitBtn.textContent = "Verifying with Central Identity Server...";

      try {
        const resp = await fetch("../api/auth.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ action: "login", email: userVal, password: pwdVal })
        });
        const result = await resp.json();

        submitBtn.disabled = false;
        submitBtn.textContent = "Secure Sign In (सुरक्षित लॉगिन)";

        if (!result.success) {
          alertBox.textContent = result.error || "Authentication failed.";
          alertBox.classList.remove("hidden");
          return;
        }

        // Show 2FA OTP modal
        const otpModal = document.getElementById("modal-otp-verification");
        otpModal.classList.add("active");
        const otpInput = document.getElementById("otp-code-input");
        otpInput.value = "123456";
        otpInput.focus();
      } catch (err) {
        submitBtn.disabled = false;
        submitBtn.textContent = "Secure Sign In (सुरक्षित लॉगिन)";
        alertBox.textContent = "Network error connecting to backend auth service: " + err.message;
        alertBox.classList.remove("hidden");
      }
    });

    // Verify OTP
    document.getElementById("btn-verify-otp").addEventListener("click", async () => {
      const otpVal = document.getElementById("otp-code-input").value.trim();
      if (!otpVal) {
        alert("Please enter the 6-digit OTP passkey.");
        return;
      }

      const verifyBtn = document.getElementById("btn-verify-otp");
      verifyBtn.disabled = true;
      verifyBtn.textContent = "Authenticating...";

      try {
        const resp = await fetch("../api/auth.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ action: "verify_2fa", otp: otpVal })
        });
        const result = await resp.json();

        if (result.success) {
          window.location.href = "index.php";
        } else {
          verifyBtn.disabled = false;
          verifyBtn.textContent = "Verify & Proceed";
          alert(result.error || "Invalid OTP code.");
        }
      } catch (err) {
        verifyBtn.disabled = false;
        verifyBtn.textContent = "Verify & Proceed";
        alert("Verification request failed: " + err.message);
      }
    });
  </script>
</body>
</html>
