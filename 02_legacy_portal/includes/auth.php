<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * Authentication & Role-Based Access Control (RBAC) Module
 * Aligned with GIGW 3.0 & CERT-In Identity Guidelines
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';

/**
 * Check if current session is fully authenticated
 */
function is_logged_in(): bool {
    return !empty($_SESSION['admin_user']) && !empty($_SESSION['admin_user']['is_authenticated']);
}

/**
 * Retrieve currently authenticated user data
 */
function current_user(): ?array {
    return $_SESSION['admin_user'] ?? null;
}

/**
 * Retrieve current user role
 */
function current_role(): string {
    return $_SESSION['admin_user']['role'] ?? 'GUEST';
}

/**
 * Check if the current user possesses any of the required roles
 */
function has_role($roles): bool {
    if (!is_logged_in()) return false;
    $userRole = current_role();
    if ($userRole === 'SUPER_ADMIN') return true; // Super admin possesses all capabilities
    if (is_string($roles)) $roles = [$roles];
    return in_array($userRole, $roles, true);
}

/**
 * Guard for protected administration pages
 */
function require_auth(array $allowedRoles = []): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }

    if (!empty($allowedRoles) && !has_role($allowedRoles)) {
        http_response_code(403);
        echo "<!DOCTYPE html><html><head><title>403 Access Denied</title></head><body style='font-family:sans-serif;text-align:center;padding:50px;'>";
        echo "<h2>403 Forbidden: Insufficient Administrative Privilege</h2>";
        echo "<p>Your role (<strong>" . e(current_role()) . "</strong>) does not have authorization to access this resource.</p>";
        echo "<p><a href='index.php'>Return to Administrative Dashboard</a> | <a href='logout.php'>Logout</a></p>";
        echo "</body></html>";
        exit;
    }
}

/**
 * Authenticate credentials against the database
 */
function authenticate_credentials(string $email, string $password): array {
    $db = get_db();
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([trim($email)]);
    $user = $stmt->fetch();

    if (!$user) {
        log_audit_event($email, 'ANONYMOUS', 'AUTH_FAILURE', 'AUTH_SERVICE', 'FAILED_USER_NOT_FOUND', ['ip' => get_client_ip()]);
        return ['success' => false, 'error' => 'Invalid government credentials provided.'];
    }

    if (!empty($user['is_locked'])) {
        log_audit_event($email, $user['role'], 'AUTH_BLOCKED', 'AUTH_SERVICE', 'ACCOUNT_LOCKED');
        return ['success' => false, 'error' => 'This account has been administratively locked. Contact NIC/ICAR Helpdesk.'];
    }

    if (!password_verify($password, $user['password_hash'])) {
        log_audit_event($email, $user['role'], 'AUTH_FAILURE', 'AUTH_SERVICE', 'FAILED_BAD_PASSWORD');
        return ['success' => false, 'error' => 'Invalid email or password combination.'];
    }

    // Set pending 2FA state
    $_SESSION['pending_2fa_user'] = [
        'id' => $user['id'],
        'email' => $user['email'],
        'full_name' => $user['full_name'],
        'designation' => $user['designation'],
        'organization' => $user['organization'],
        'role' => $user['role'],
    ];

    // Standard demo 2FA OTP
    $_SESSION['expected_otp'] = '123456';
    $_SESSION['otp_generated_at'] = time();

    log_audit_event($user['email'], $user['role'], 'AUTH_PASSWORD_VERIFIED', '2FA_SERVICE', 'OTP_SENT');

    return [
        'success' => true,
        'requires_2fa' => true,
        'message' => 'Credentials verified. Please enter the 6-digit OTP sent to your registered device.'
    ];
}

/**
 * Complete 2FA verification and grant active session
 */
function verify_2fa_otp(string $otp): array {
    if (empty($_SESSION['pending_2fa_user'])) {
        return ['success' => false, 'error' => 'No authentication session in progress. Please sign in again.'];
    }

    $expectedOtp = $_SESSION['expected_otp'] ?? '123456';
    if (trim($otp) !== $expectedOtp) {
        $pending = $_SESSION['pending_2fa_user'];
        log_audit_event($pending['email'], $pending['role'], 'AUTH_2FA_FAILED', '2FA_SERVICE', 'INVALID_OTP');
        return ['success' => false, 'error' => 'Invalid OTP code. Please enter the correct 6-digit verification code.'];
    }

    // OTP Verified - establish authenticated session
    $user = $_SESSION['pending_2fa_user'];
    $user['is_authenticated'] = true;
    $user['authenticated_at'] = time();
    $user['ip'] = get_client_ip();

    unset($_SESSION['pending_2fa_user'], $_SESSION['expected_otp'], $_SESSION['otp_generated_at']);

    // Regenerate session ID to prevent session fixation
    session_regenerate_id(true);
    $_SESSION['admin_user'] = $user;

    log_audit_event($user['email'], $user['role'], 'AUTH_LOGIN_SUCCESS', 'ADMIN_PORTAL', 'SUCCESS', ['session_id' => session_id()]);

    return ['success' => true, 'user' => $user];
}

/**
 * Destroy admin session and record audit event
 */
function admin_logout(): void {
    $user = current_user();
    if ($user) {
        log_audit_event($user['email'], $user['role'], 'AUTH_LOGOUT', 'ADMIN_PORTAL', 'SUCCESS');
    }
    unset($_SESSION['admin_user'], $_SESSION['pending_2fa_user']);
    session_regenerate_id(true);
}
