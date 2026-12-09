<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * REST API: Citizen Grievances & Redressal Handlers
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$db = get_db();
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET: Track by ID or Admin List
if ($method === 'GET') {
    $trackId = $_GET['track_id'] ?? null;

    if ($trackId) {
        $stmt = $db->prepare("SELECT tracking_id, complainant_name, state_region, category, subject, assigned_nodal_officer, status, resolution_notes, created_at, resolved_at FROM citizen_grievances WHERE tracking_id = ? LIMIT 1");
        $stmt->execute([trim($trackId)]);
        $item = $stmt->fetch();
        if ($item) {
            json_response(['success' => true, 'grievance' => $item]);
        } else {
            json_response(['success' => false, 'error' => 'Grievance not found with Tracking ID: ' . htmlspecialchars($trackId)], 404);
        }
    }

    // Admin List
    if (!is_logged_in()) {
        json_response(['success' => false, 'error' => 'Unauthorized: Please provide track_id parameter or log in as official.'], 401);
    }

    $status = $_GET['status'] ?? null;
    $sql = "SELECT * FROM citizen_grievances WHERE 1=1";
    $params = [];
    if ($status && $status !== 'all') {
        $sql .= " AND status = ?";
        $params[] = strtoupper($status);
    }
    $sql .= " ORDER BY created_at DESC";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $grievances = $stmt->fetchAll();

    json_response(['success' => true, 'count' => count($grievances), 'grievances' => $grievances]);
}

// Handle POST: Lodge New Grievance (Public)
if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $name = trim($input['complainant_name'] ?? '');
    $contact = trim($input['contact_info'] ?? $input['contact'] ?? '');
    $state = trim($input['state_region'] ?? $input['state'] ?? '');
    $category = trim($input['category'] ?? '');
    $subject = trim($input['subject'] ?? '');
    $desc = trim($input['detailed_description'] ?? $input['description'] ?? '');

    if (empty($name) || empty($contact) || empty($state) || empty($category) || empty($subject) || empty($desc)) {
        json_response(['success' => false, 'error' => 'All mandatory fields marked with an asterisk must be provided.'], 400);
    }

    $trackingId = 'GRV-MAZ-' . date('Y') . '-' . random_int(10000, 99999);
    $phone = filter_var($contact, FILTER_VALIDATE_EMAIL) ? null : $contact;
    $email = filter_var($contact, FILTER_VALIDATE_EMAIL) ? $contact : null;

    try {
        $stmt = $db->prepare("INSERT INTO citizen_grievances (tracking_id, complainant_name, contact_phone, contact_email, state_region, category, subject, detailed_description, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'REGISTERED')");
        $stmt->execute([$trackingId, $name, $phone, $email, $state, $category, $subject, $desc]);

        log_audit_event('citizen', 'PUBLIC', 'GRIEVANCE_LODGED', $trackingId, 'SUCCESS', ['category' => $category, 'state' => $state]);

        json_response([
            'success' => true,
            'trackingId' => $trackingId,
            'message' => 'Grievance successfully recorded in ICAR Central Registry.',
            'timestamp' => date('c')
        ], 201);
    } catch (Throwable $e) {
        json_response(['success' => false, 'error' => 'Failed to save grievance: ' . $e->getMessage()], 500);
    }
}

// Handle PUT: Update Status & Resolution Notes (Admin)
if ($method === 'PUT' || ($method === 'POST' && isset($_POST['_method']) && $_POST['_method'] === 'PUT')) {
    if (!is_logged_in()) {
        json_response(['success' => false, 'error' => 'Unauthorized: Official login required.'], 401);
    }

    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $id = trim($input['id'] ?? $input['tracking_id'] ?? '');
    $status = strtoupper(trim($input['status'] ?? ''));
    $officer = trim($input['assigned_officer'] ?? '');
    $notes = trim($input['resolution_notes'] ?? $input['notes'] ?? '');

    if (empty($id)) {
        json_response(['success' => false, 'error' => 'Grievance Tracking ID or ID is required.'], 400);
    }

    $validStatuses = ['REGISTERED', 'UNDER_INVESTIGATION', 'RESOLVED', 'CLOSED'];
    if (!empty($status) && !in_array($status, $validStatuses, true)) {
        json_response(['success' => false, 'error' => 'Invalid grievance status.'], 400);
    }

    try {
        $resolvedAt = ($status === 'RESOLVED' || $status === 'CLOSED') ? date('Y-m-d H:i:s') : null;
        $stmt = $db->prepare("UPDATE citizen_grievances SET status = COALESCE(NULLIF(?, ''), status), assigned_nodal_officer = COALESCE(NULLIF(?, ''), assigned_nodal_officer), resolution_notes = COALESCE(NULLIF(?, ''), resolution_notes), resolved_at = COALESCE(?, resolved_at) WHERE tracking_id = ? OR id = ?");
        $stmt->execute([$status, $officer, $notes, $resolvedAt, $id, $id]);

        $user = current_user();
        log_audit_event($user['email'], $user['role'], 'GRIEVANCE_UPDATED', $id, 'SUCCESS', ['status' => $status]);

        json_response(['success' => true, 'message' => "Grievance $id updated successfully."]);
    } catch (Throwable $e) {
        json_response(['success' => false, 'error' => 'Failed to update grievance: ' . $e->getMessage()], 500);
    }
}

json_response(['error' => 'Method not allowed'], 405);
