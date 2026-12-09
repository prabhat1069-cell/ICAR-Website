<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * REST API: Seed Varieties CRUD & Maker-Checker Workflow
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$db = get_db();
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET: List or Single Item
if ($method === 'GET') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $stmt = $db->prepare("SELECT * FROM seed_varieties WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $variety = $stmt->fetch();
        if ($variety) {
            json_response(['success' => true, 'variety' => $variety]);
        } else {
            json_response(['success' => false, 'error' => 'Variety not found'], 404);
        }
    }

    $status = $_GET['status'] ?? null;
    $category = $_GET['category'] ?? null;
    $search = trim($_GET['search'] ?? '');

    $sql = "SELECT * FROM seed_varieties WHERE 1=1";
    $params = [];

    // Unless authenticated admin requests all statuses, only return PUBLISHED to public
    if (!is_logged_in() && empty($status)) {
        $sql .= " AND workflow_status = 'PUBLISHED'";
    } elseif ($status && $status !== 'all') {
        $sql .= " AND workflow_status = ?";
        $params[] = strtoupper($status);
    }

    if ($category && $category !== 'all') {
        $sql .= " AND category = ?";
        $params[] = $category;
    }

    if (!empty($search)) {
        $sql .= " AND (variety_name LIKE ? OR code LIKE ? OR special_traits LIKE ? OR recommended_states LIKE ?)";
        $wildcard = '%' . $search . '%';
        $params[] = $wildcard;
        $params[] = $wildcard;
        $params[] = $wildcard;
        $params[] = $wildcard;
    }

    $sql .= " ORDER BY id ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $varieties = $stmt->fetchAll();

    json_response(['success' => true, 'count' => count($varieties), 'varieties' => $varieties]);
}

// Handle POST: Create New Variety (Draft)
if ($method === 'POST') {
    if (!is_logged_in()) {
        json_response(['success' => false, 'error' => 'Unauthorized: Official login required.'], 401);
    }

    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $name = trim($input['variety_name'] ?? '');
    $category = trim($input['category'] ?? 'grain_hybrids');
    $season = trim($input['growing_season'] ?? 'Kharif');
    $yieldPotential = trim($input['yield_potential'] ?? '');
    $averageYield = trim($input['average_yield'] ?? '');
    $maturityDays = (int)($input['maturity_days'] ?? 90);
    $maturityCategory = trim($input['maturity_category'] ?? 'Medium');
    $agroZone = trim($input['agro_climatic_zone'] ?? '');
    $states = trim($input['recommended_states'] ?? '');
    $notifNo = trim($input['notification_number'] ?? 'In Review');
    $notifDate = $input['notification_date'] ?? date('Y-m-d');
    $institute = trim($input['breeder_institute'] ?? 'ICAR-IIMR Ludhiana');
    $traits = trim($input['special_traits'] ?? '');
    $isBiofortified = !empty($input['is_biofortified']) ? 1 : 0;
    $protein = trim($input['protein_content'] ?? '');

    if (empty($name) || empty($yieldPotential)) {
        json_response(['success' => false, 'error' => 'Variety Name and Yield Potential are mandatory.'], 400);
    }

    // Generate Unique Variety ID
    $id = 'VAR-MAZ-' . sprintf('%03d', random_int(100, 999));
    $code = $name;

    // Default status: Editors create DRAFT, Super Admin can directly PUBLISH
    $role = current_role();
    $status = ($role === 'SUPER_ADMIN' || $role === 'PUBLISHER') ? 'PUBLISHED' : 'DRAFT';

    try {
        $stmt = $db->prepare("INSERT INTO seed_varieties (id, code, category, variety_name, growing_season, yield_potential, average_yield, maturity_days, maturity_category, agro_climatic_zone, recommended_states, notification_number, notification_date, breeder_institute, special_traits, is_biofortified, protein_content, workflow_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $id, $code, $category, $name, $season, $yieldPotential, $averageYield, $maturityDays, $maturityCategory, $agroZone, $states, $notifNo, $notifDate, $institute, $traits, $isBiofortified, $protein, $status
        ]);

        $user = current_user();
        log_audit_event($user['email'], $user['role'], 'VARIETY_CREATED', $id, 'SUCCESS', ['name' => $name, 'status' => $status]);

        json_response([
            'success' => true,
            'id' => $id,
            'message' => "Variety '$name' ($id) registered successfully with status: $status."
        ], 201);
    } catch (Throwable $e) {
        json_response(['success' => false, 'error' => 'Database error: ' . $e->getMessage()], 500);
    }
}

// Handle PUT: Update Variety or Maker-Checker Status
if ($method === 'PUT' || ($method === 'POST' && isset($_POST['_method']) && $_POST['_method'] === 'PUT')) {
    if (!is_logged_in()) {
        json_response(['success' => false, 'error' => 'Unauthorized: Official login required.'], 401);
    }

    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $id = trim($input['id'] ?? '');
    if (empty($id)) {
        json_response(['success' => false, 'error' => 'Variety ID is required.'], 400);
    }

    $role = current_role();

    // Check if updating Maker-Checker workflow status
    if (isset($input['workflow_status'])) {
        $newStatus = strtoupper(trim($input['workflow_status']));
        $validStatuses = ['DRAFT', 'IN_REVIEW', 'APPROVED', 'PUBLISHED'];
        if (!in_array($newStatus, $validStatuses, true)) {
            json_response(['success' => false, 'error' => 'Invalid workflow status.'], 400);
        }

        // Maker-Checker Authorization Rules
        if ($newStatus === 'PUBLISHED' && !in_array($role, ['SUPER_ADMIN', 'PUBLISHER'])) {
            json_response(['success' => false, 'error' => 'Only Publisher or Super Admin can publish content.'], 403);
        }
        if ($newStatus === 'APPROVED' && !in_array($role, ['SUPER_ADMIN', 'NODAL_REVIEWER', 'PUBLISHER'])) {
            json_response(['success' => false, 'error' => 'Only Nodal Reviewer or higher can approve content.'], 403);
        }

        $stmt = $db->prepare("UPDATE seed_varieties SET workflow_status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $id]);

        $user = current_user();
        log_audit_event($user['email'], $user['role'], 'WORKFLOW_STATUS_CHANGE', $id, 'SUCCESS', ['new_status' => $newStatus]);

        json_response(['success' => true, 'message' => "Variety $id status updated to $newStatus."]);
    }

    // Full detail update
    try {
        $stmt = $db->prepare("UPDATE seed_varieties SET variety_name = ?, yield_potential = ?, average_yield = ?, special_traits = ?, growing_season = ? WHERE id = ?");
        $stmt->execute([
            $input['variety_name'] ?? '',
            $input['yield_potential'] ?? '',
            $input['average_yield'] ?? '',
            $input['special_traits'] ?? '',
            $input['growing_season'] ?? 'Kharif',
            $id
        ]);

        $user = current_user();
        log_audit_event($user['email'], $user['role'], 'VARIETY_UPDATED', $id, 'SUCCESS');
        json_response(['success' => true, 'message' => "Variety $id details updated successfully."]);
    } catch (Throwable $e) {
        json_response(['success' => false, 'error' => 'Update failed: ' . $e->getMessage()], 500);
    }
}

// Handle DELETE: Remove Variety
if ($method === 'DELETE' || ($method === 'POST' && isset($_POST['_method']) && $_POST['_method'] === 'DELETE')) {
    if (!is_logged_in() || current_role() !== 'SUPER_ADMIN') {
        json_response(['success' => false, 'error' => 'Forbidden: Only Super Admin can delete seed records.'], 403);
    }

    $input = json_decode(file_get_contents('php://input'), true) ?? $_GET;
    $id = trim($input['id'] ?? '');

    if (empty($id)) {
        json_response(['success' => false, 'error' => 'Variety ID required.'], 400);
    }

    $stmt = $db->prepare("DELETE FROM seed_varieties WHERE id = ?");
    $stmt->execute([$id]);

    $user = current_user();
    log_audit_event($user['email'], $user['role'], 'VARIETY_DELETED', $id, 'SUCCESS');

    json_response(['success' => true, 'message' => "Variety $id deleted successfully."]);
}

json_response(['error' => 'Method not allowed'], 405);
