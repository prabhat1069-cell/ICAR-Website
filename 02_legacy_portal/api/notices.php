<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * REST API: Announcements & Live Ticker Handlers
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$db = get_db();
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET: List Announcements
if ($method === 'GET') {
    $all = isset($_GET['all']) && is_logged_in();
    $sql = $all ? "SELECT * FROM announcements ORDER BY id DESC" : "SELECT * FROM announcements WHERE status = 'ACTIVE' ORDER BY id DESC";
    $stmt = $db->query($sql);
    $notices = $stmt->fetchAll();
    json_response(['success' => true, 'count' => count($notices), 'notices' => $notices]);
}

// Handle POST: Add New Announcement
if ($method === 'POST') {
    if (!is_logged_in()) {
        json_response(['success' => false, 'error' => 'Unauthorized: Official login required.'], 401);
    }

    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $textEn = trim($input['text_en'] ?? $input['textEn'] ?? '');
    $textHi = trim($input['text_hi'] ?? $input['textHi'] ?? '');
    $cat = trim($input['category'] ?? 'General Notice');

    if (empty($textEn)) {
        json_response(['success' => false, 'error' => 'Announcement text in English is required.'], 400);
    }

    $id = 'NOT-MAZ-' . sprintf('%03d', random_int(10, 999));
    $date = date('Y-m-d');

    try {
        $stmt = $db->prepare("INSERT INTO announcements (id, text_en, text_hi, category, status, created_date) VALUES (?, ?, ?, ?, 'ACTIVE', ?)");
        $stmt->execute([$id, $textEn, $textHi, $cat, $date]);

        $user = current_user();
        log_audit_event($user['email'], $user['role'], 'ANNOUNCEMENT_CREATED', $id, 'SUCCESS');

        json_response(['success' => true, 'id' => $id, 'message' => "Announcement $id added successfully."], 201);
    } catch (Throwable $e) {
        json_response(['success' => false, 'error' => 'Failed to create announcement: ' . $e->getMessage()], 500);
    }
}

// Handle PUT: Toggle Active / Paused Status
if ($method === 'PUT' || ($method === 'POST' && isset($_POST['_method']) && $_POST['_method'] === 'PUT')) {
    if (!is_logged_in()) {
        json_response(['success' => false, 'error' => 'Unauthorized: Official login required.'], 401);
    }

    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $id = trim($input['id'] ?? '');

    if (empty($id)) {
        json_response(['success' => false, 'error' => 'Announcement ID is required.'], 400);
    }

    $stmt = $db->prepare("SELECT status FROM announcements WHERE id = ?");
    $stmt->execute([$id]);
    $curr = $stmt->fetchColumn();

    if (!$curr) {
        json_response(['success' => false, 'error' => 'Announcement not found.'], 404);
    }

    $newStatus = ($curr === 'ACTIVE') ? 'PAUSED' : 'ACTIVE';
    $stmtUp = $db->prepare("UPDATE announcements SET status = ? WHERE id = ?");
    $stmtUp->execute([$newStatus, $id]);

    $user = current_user();
    log_audit_event($user['email'], $user['role'], 'ANNOUNCEMENT_STATUS_TOGGLED', $id, 'SUCCESS', ['status' => $newStatus]);

    json_response(['success' => true, 'new_status' => $newStatus, 'message' => "Announcement $id status updated to $newStatus."]);
}

// Handle DELETE: Remove Announcement
if ($method === 'DELETE' || ($method === 'POST' && isset($_POST['_method']) && $_POST['_method'] === 'DELETE')) {
    if (!is_logged_in()) {
        json_response(['success' => false, 'error' => 'Unauthorized: Official login required.'], 401);
    }

    $input = json_decode(file_get_contents('php://input'), true) ?? $_GET;
    $id = trim($input['id'] ?? '');

    if (empty($id)) {
        json_response(['success' => false, 'error' => 'Announcement ID is required.'], 400);
    }

    $stmt = $db->prepare("DELETE FROM announcements WHERE id = ?");
    $stmt->execute([$id]);

    $user = current_user();
    log_audit_event($user['email'], $user['role'], 'ANNOUNCEMENT_DELETED', $id, 'SUCCESS');

    json_response(['success' => true, 'message' => "Announcement $id deleted successfully."]);
}

json_response(['error' => 'Method not allowed'], 405);
