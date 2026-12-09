<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * REST API: CERT-In Immutable Audit Trail Handlers
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$db = get_db();
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET: Fetch Audit Logs (Protected)
if ($method === 'GET') {
    if (!is_logged_in()) {
        json_response(['success' => false, 'error' => 'Unauthorized: Official login required.'], 401);
    }

    $limit = min((int)($_GET['limit'] ?? 100), 500);
    $userFilter = trim($_GET['user_id'] ?? '');
    $actionFilter = trim($_GET['action_type'] ?? '');

    $sql = "SELECT id, event_timestamp as timestamp, user_id as user, user_role as role, action_type as action, target_entity as target, ip_address as ip, status, details_json as details, created_at FROM audit_trail_logs WHERE 1=1";
    $params = [];

    if (!empty($userFilter)) {
        $sql .= " AND user_id LIKE ?";
        $params[] = '%' . $userFilter . '%';
    }

    if (!empty($actionFilter)) {
        $sql .= " AND action_type LIKE ?";
        $params[] = '%' . $actionFilter . '%';
    }

    $sql .= " ORDER BY id DESC LIMIT " . $limit;

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $logs = $stmt->fetchAll();

    // Decode JSON details if present
    foreach ($logs as &$log) {
        if (!empty($log['details'])) {
            $dec = json_decode($log['details'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $log['details'] = $dec;
            }
        }
    }

    json_response(['success' => true, 'count' => count($logs), 'logs' => $logs]);
}

// Handle POST: Append Audit Event
if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $user = trim($input['user'] ?? 'anonymous');
    $role = trim($input['role'] ?? 'Public');
    $action = trim($input['action'] ?? 'UI_INTERACTION');
    $target = trim($input['target'] ?? 'PORTAL');
    $status = trim($input['status'] ?? 'SUCCESS');
    $details = $input['details'] ?? null;

    $ok = log_audit_event($user, $role, $action, $target, $status, $details);
    json_response(['success' => $ok]);
}

json_response(['error' => 'Method not allowed'], 405);
