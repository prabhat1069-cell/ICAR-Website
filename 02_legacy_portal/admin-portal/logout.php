<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * Admin Logout Action
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

admin_logout();
header('Location: login.php');
exit;
