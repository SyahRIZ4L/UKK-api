<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../helpers/response.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendError('Method tidak diizinkan', null, 405);
}

$user = authenticate();
$userId = $user['user_id'];

// Filter parameters
$status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$projectId = isset($_GET['project_id']) ? (int)$_GET['project_id'] : 0;
$priority = isset($_GET['priority']) ? mysqli_real_escape_string($conn, $_GET['priority']) : '';

// Build query
$whereConditions = ["ca.user_id = $userId"];

if (!empty($status)) {
    $whereConditions[] = "c.status = '$status'";
}

if ($projectId > 0) {
    $whereConditions[] = "p.project_id = $projectId";
}

if (!empty($priority)) {
    $whereConditions[] = "c.priority = '$priority'";
}

$whereClause = implode(' AND ', $whereConditions);

$query = "
    SELECT 
        c.card_id,
        c.card_title,
        c.description,
        c.status,
        c.priority,
        c.due_date,
        c.estimated_hours,
        c.actual_hours,
        c.created_at,
        ca.assignment_status,
        ca.assigned_at,
        ca.started_at,
        ca.completed_at,
        b.board_id,
        b.board_name,
        p.project_id,
        p.project_name,
        p.status as project_status,
        creator.full_name as created_by_name
    FROM card_assignments ca
    INNER JOIN cards c ON ca.card_id = c.card_id
    INNER JOIN boards b ON c.board_id = b.board_id
    INNER JOIN projects p ON b.project_id = p.project_id
    LEFT JOIN users creator ON c.created_by = creator.user_id
    WHERE $whereClause
    ORDER BY 
        CASE c.priority 
            WHEN 'high' THEN 1 
            WHEN 'medium' THEN 2 
            WHEN 'low' THEN 3 
        END,
        c.due_date ASC,
        ca.assigned_at DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    sendError('Terjadi kesalahan pada server', null, 500);
}

$tasks = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Hitung apakah task overdue
    $row['is_overdue'] = false;
    if ($row['due_date'] && $row['status'] != 'done') {
        $dueDate = strtotime($row['due_date']);
        $today = strtotime(date('Y-m-d'));
        $row['is_overdue'] = $dueDate < $today;
    }
    
    $tasks[] = $row;
}

sendSuccess('Daftar task berhasil diambil', ['tasks' => $tasks, 'total' => count($tasks)]);
?>
