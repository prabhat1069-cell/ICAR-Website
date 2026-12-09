<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * REST API: Admin Authentication & Session Handlers
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$method = $_SERVER['REQUEST_METHOD'];

// Handle GET: Check current session state
if ($method === 'GET') {
    if (is_logged_in()) {
        json_response([
            'authenticated' => true,
            'user' => current_user()
        ]);
    } else {
        json_response([
            'authenticated' => false,
            'pending_2fa' => !empty($_SESSION['pending_2fa_user'])
        ]);
    }
}

// Handle POST: Login, 2FA, Logout
if ($method === 'POST') {
    // Read input (support JSON or URL-encoded form data)
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $action = $input['action'] ?? 'login';

    if ($action === 'login') {
        $email = trim($input['email'] ?? '');
        $password = trim($input['password'] ?? '');

        if (empty($email) || empty($password)) {
            json_response(['success' => false, 'error' => 'Email and password are required.'], 400);
        }

        $res = authenticate_credentials($email, $password);
        if ($res['success']) {
            json_response($res);
        } else {
            json_response($res, 401);
        }
    }

    if ($action === 'verify_2fa') {
        $otp = trim($input['otp'] ?? '');
        if (empty($otp)) {
            json_response(['success' => false, 'error' => '6-digit OTP code is required.'], 400);
        }

        $res = verify_2fa_otp($otp);
        if ($res['success']) {
            json_response($res);
        } else {
            json_response($res, 401);
        }
    }

    if ($action === 'logout') {
        admin_logout();
        json_response(['success' => true, 'message' => 'Session logged out successfully.']);
    }

    json_response(['success' => false, 'error' => 'Unknown auth action.'], 400);
}

json_response(['error' => 'Method not allowed'], 405);
