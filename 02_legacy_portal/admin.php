<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * Admin Entry Redirect
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: admin-portal/index.php');
} else {
    header('Location: admin-portal/login.php');
}
exit;
