<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * Core Helper Functions, CERT-In Audit Logging & Security Handlers
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';

/**
 * Escape HTML characters for secure output
 */
function e(?string $str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Return client IP address securely
 */
function get_client_ip(): string {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $forwarded = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $candidate = trim($forwarded[0]);
        if (filter_var($candidate, FILTER_VALIDATE_IP)) {
            return $candidate;
        }
    }
    return $ip;
}

/**
 * Send JSON response and exit
 */
function json_response(array $data, int $statusCode = 200): void {
    if (!headers_sent()) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-cache, no-store, must-revalidate');
    }
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Verify CSRF token
 */
function verify_csrf(?string $token = null): bool {
    if ($token === null) {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    }
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Log an immutable event to the CERT-In Audit Trail
 */
function log_audit_event(string $user_id, string $user_role, string $action_type, string $target_entity, string $status = 'SUCCESS', $details = null): bool {
    try {
        $db = get_db();
        $timestamp = date('Y-m-d H:i:s') . ' IST';
        $ip = get_client_ip();
        $detailsJson = is_array($details) || is_object($details) ? json_encode($details) : (string)$details;

        $stmt = $db->prepare("INSERT INTO audit_trail_logs (event_timestamp, user_id, user_role, action_type, target_entity, ip_address, status, details_json) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $timestamp,
            $user_id,
            $user_role,
            $action_type,
            $target_entity,
            $ip,
            $status,
            $detailsJson
        ]);
    } catch (Throwable $e) {
        error_log("Audit logging failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Flash message helper for UI notifications
 */
function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = [
        'type' => $type, // 'success', 'danger', 'info', 'warning'
        'message' => $message
    ];
}

function get_flash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Format date in standard Indian government format (e.g., 17 September 2026)
 */
function format_gov_date(?string $dateStr): string {
    if (!$dateStr) return 'N/A';
    $time = strtotime($dateStr);
    return $time ? date('d F Y', $time) : $dateStr;
}
