<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * Application Configuration & Security Constants
 * Aligned with GIGW 3.0 & CERT-In Cybersecurity Guidelines
 */

// Strict error reporting in development
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Set Indian Standard Time
date_default_timezone_set('Asia/Kolkata');

// Application Constants
define('APP_NAME', 'ICAR - National Mission on High Yielding Seeds');
define('APP_NAME_HI', 'भा.कृ.अनु.प. - राष्ट्रीय उच्च उपज बीज मिशन');
define('APP_VERSION', '2.6.0-PROD');
define('ROOT_PATH', dirname(__DIR__));

// Database Configuration (Default XAMPP MySQL Settings)
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: 3306);
define('DB_NAME', getenv('DB_NAME') ?: 'icar_seeds');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');
define('SQLITE_FILE', ROOT_PATH . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'icar_seeds.sqlite');

// Secure Session Initialization
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_samesite', 'Lax');
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        ini_set('session.cookie_secure', '1');
    }
    session_start();
}

// Generate CSRF Token if not set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Send CERT-In Security Response Headers
function send_security_headers() {
    if (!headers_sent()) {
        header("X-Content-Type-Options: nosniff");
        header("X-Frame-Options: SAMEORIGIN");
        header("X-XSS-Protection: 1; mode=block");
        header("Referrer-Policy: strict-origin-when-cross-origin");
        header("Permissions-Policy: geolocation=(), camera=(), microphone=()");
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; connect-src 'self'; frame-ancestors 'none'; form-action 'self';");
    }
}
send_security_headers();
