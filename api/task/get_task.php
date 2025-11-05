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

// Ambil parameter
$cardId = isset($_GET['card_id']) ? (int)$_GET['card_id'] : 0;

if ($cardId === 0) {
    sendError('Card ID harus diisi');
}

// Ambil detail task/card
$query = "
    SELECT 
        c.card_id,
        c.board_id,
        c.card_title,
        c.description,
        c.position,
        c.created_by,
        c.created_at,
        c.due_date,
        c.status,
        c.priority,
        c.estimated_hours,
        c.actual_hours,
        b.board_name,
        b.project_id,
        p.project_name,
        p.status as project_status,
        creator.full_name as created_by_name,
        creator.username as created_by_username
    FROM cards c
    INNER JOIN boards b ON c.board_id = b.board_id
    INNER JOIN projects p ON b.project_id = p.project_id
    LEFT JOIN users creator ON c.created_by = creator.user_id
    WHERE c.card_id = $cardId
";

$result = mysqli_query($conn, $query);

if (!$result) {
    sendError('Terjadi kesalahan pada server', null, 500);
}

if (mysqli_num_rows($result) === 0) {
    sendError('Task tidak ditemukan', null, 404);
}

$task = mysqli_fetch_assoc($result);

// Ambil assignments untuk task ini
$assignmentsQuery = "
    SELECT 
        ca.assignment_id,
        ca.user_id,
        ca.assigned_at,
        ca.assignment_status,
        ca.started_at,
        ca.completed_at,
        u.full_name,
        u.username,
        u.email,
        u.role
    FROM card_assignments ca
    INNER JOIN users u ON ca.user_id = u.user_id
    WHERE ca.card_id = $cardId
    ORDER BY ca.assigned_at DESC
";

$assignmentsResult = mysqli_query($conn, $assignmentsQuery);
$assignments = [];
while ($row = mysqli_fetch_assoc($assignmentsResult)) {
    $assignments[] = $row;
}

$responseData = [
    'task' => $task,
    'assignments' => $assignments
];

sendSuccess('Detail task berhasil diambil', $responseData);
?>
