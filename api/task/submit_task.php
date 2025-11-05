<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../helpers/response.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError('Method tidak diizinkan', null, 405);
}

$user = authenticate();
$userId = $user['user_id'];

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['card_id'])) {
    sendError('Card ID harus diisi');
}

$cardId = (int)$data['card_id'];
$actualHours = isset($data['actual_hours']) ? (float)$data['actual_hours'] : null;
$notes = isset($data['notes']) ? mysqli_real_escape_string($conn, $data['notes']) : '';

// Cek apakah card/task ada dan user adalah assignee
$checkQuery = "
    SELECT ca.assignment_id, ca.assignment_status, c.status as card_status, c.created_by, 
           b.project_id, c.card_title, p.project_name
    FROM card_assignments ca
    INNER JOIN cards c ON ca.card_id = c.card_id
    INNER JOIN boards b ON c.board_id = b.board_id
    INNER JOIN projects p ON b.project_id = p.project_id
    WHERE ca.card_id = $cardId AND ca.user_id = $userId
";
$checkResult = mysqli_query($conn, $checkQuery);

if (mysqli_num_rows($checkResult) === 0) {
    sendError('Task tidak ditemukan atau Anda bukan assignee dari task ini', null, 404);
}

$taskData = mysqli_fetch_assoc($checkResult);

// Mulai transaction
mysqli_begin_transaction($conn);

try {
    // Update assignment status ke completed
    $updateAssignmentQuery = "UPDATE card_assignments 
                              SET assignment_status = 'completed', completed_at = NOW() 
                              WHERE assignment_id = {$taskData['assignment_id']}";
    
    if (!mysqli_query($conn, $updateAssignmentQuery)) {
        throw new Exception('Gagal mengupdate assignment status');
    }
    
    // Update card status ke review (menunggu review)
    $updateCardQuery = "UPDATE cards SET status = 'review' WHERE card_id = $cardId";
    if (!mysqli_query($conn, $updateCardQuery)) {
        throw new Exception('Gagal mengupdate card status');
    }
    
    // Update actual hours jika disediakan
    if ($actualHours !== null) {
        $updateHoursQuery = "UPDATE cards SET actual_hours = $actualHours WHERE card_id = $cardId";
        mysqli_query($conn, $updateHoursQuery);
    }
    
    // Update user current_task_status ke idle
    $updateUserQuery = "UPDATE users SET current_task_status = 'idle' WHERE user_id = $userId";
    if (!mysqli_query($conn, $updateUserQuery)) {
        throw new Exception('Gagal mengupdate user status');
    }
    
    // Buat notifikasi untuk creator/reviewer
    $notifTitle = "Task Selesai - Menunggu Review";
    $notifMessage = "{$user['username']} telah menyelesaikan task '{$taskData['card_title']}' dan menunggu review";
    $notifData = json_encode([
        'card_id' => $cardId,
        'completed_by' => $user['username'],
        'actual_hours' => $actualHours,
        'notes' => $notes
    ]);
    
    // Notifikasi ke creator
    if ($taskData['created_by'] != $userId) {
        $notifQuery = "INSERT INTO notifications (user_id, project_id, triggered_by, type, title, message, data, is_read, created_at, updated_at)
                       VALUES ({$taskData['created_by']}, {$taskData['project_id']}, $userId, 'task_completed', '$notifTitle', '$notifMessage', '$notifData', 0, NOW(), NOW())";
        mysqli_query($conn, $notifQuery);
    }
    
    // Notifikasi ke semua admin lainnya
    $adminQuery = "SELECT user_id FROM users WHERE user_id != $userId";
    $adminResult = mysqli_query($conn, $adminQuery);
    while ($admin = mysqli_fetch_assoc($adminResult)) {
        $notifQuery = "INSERT INTO notifications (user_id, project_id, triggered_by, type, title, message, data, is_read, created_at, updated_at)
                       VALUES ({$admin['user_id']}, {$taskData['project_id']}, $userId, 'task_completed', '$notifTitle', '$notifMessage', '$notifData', 0, NOW(), NOW())";
        mysqli_query($conn, $notifQuery);
    }
    
    mysqli_commit($conn);
    
    sendSuccess('Task berhasil diselesaikan dan menunggu review');
    
} catch (Exception $e) {
    mysqli_rollback($conn);
    sendError('Gagal menyelesaikan task: ' . $e->getMessage(), null, 500);
}
?>
