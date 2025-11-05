<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: PUT, POST');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../helpers/response.php';

if (!in_array($_SERVER['REQUEST_METHOD'], ['PUT', 'POST'])) {
    sendError('Method tidak diizinkan', null, 405);
}

$user = authenticate();
$userId = $user['user_id'];

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['card_id']) || !isset($data['status'])) {
    sendError('Card ID dan status harus diisi');
}

$cardId = (int)$data['card_id'];
$newStatus = mysqli_real_escape_string($conn, $data['status']);

// Validasi status
$validStatuses = ['todo', 'in_progress', 'review', 'done'];
if (!in_array($newStatus, $validStatuses)) {
    sendError('Status tidak valid. Status yang diizinkan: todo, in_progress, review, done');
}

// Cek apakah user adalah assignee dari task ini
$checkAssignmentQuery = "
    SELECT ca.assignment_id, ca.assignment_status, c.status as current_status, c.created_by
    FROM card_assignments ca
    INNER JOIN cards c ON ca.card_id = c.card_id
    WHERE ca.card_id = $cardId AND ca.user_id = $userId
";
$checkResult = mysqli_query($conn, $checkAssignmentQuery);

if (mysqli_num_rows($checkResult) === 0) {
    // Cek apakah user adalah creator atau admin/team lead
    $checkCreatorQuery = "SELECT created_by FROM cards WHERE card_id = $cardId";
    $creatorResult = mysqli_query($conn, $checkCreatorQuery);
    
    if (mysqli_num_rows($creatorResult) === 0) {
        sendError('Task tidak ditemukan', null, 404);
    }
    
    $creatorData = mysqli_fetch_assoc($creatorResult);
    
    // Semua user adalah admin, bisa update status
    $assignmentData = null;
} else {
    $assignmentData = mysqli_fetch_assoc($checkResult);
}

// Mulai transaction
mysqli_begin_transaction($conn);

try {
    // Update status card
    $updateCardQuery = "UPDATE cards SET status = '$newStatus' WHERE card_id = $cardId";
    if (!mysqli_query($conn, $updateCardQuery)) {
        throw new Exception('Gagal update status card');
    }
    
    // Update assignment status jika user adalah assignee
    if ($assignmentData) {
        $assignmentId = $assignmentData['assignment_id'];
        $assignmentStatus = '';
        $extraUpdate = '';
        
        switch ($newStatus) {
            case 'todo':
                $assignmentStatus = 'assigned';
                $extraUpdate = ', started_at = NULL, completed_at = NULL';
                break;
            case 'in_progress':
                $assignmentStatus = 'in_progress';
                $extraUpdate = ', started_at = NOW()';
                // Update user current_task_status
                mysqli_query($conn, "UPDATE users SET current_task_status = 'working' WHERE user_id = $userId");
                break;
            case 'review':
            case 'done':
                $assignmentStatus = 'completed';
                $extraUpdate = ', completed_at = NOW()';
                // Update user current_task_status
                mysqli_query($conn, "UPDATE users SET current_task_status = 'idle' WHERE user_id = $userId");
                break;
        }
        
        $updateAssignmentQuery = "UPDATE card_assignments 
                                  SET assignment_status = '$assignmentStatus' $extraUpdate 
                                  WHERE assignment_id = $assignmentId";
        if (!mysqli_query($conn, $updateAssignmentQuery)) {
            throw new Exception('Gagal update assignment status');
        }
    }
    
    // Update actual hours jika disediakan
    if (isset($data['actual_hours'])) {
        $actualHours = (float)$data['actual_hours'];
        mysqli_query($conn, "UPDATE cards SET actual_hours = $actualHours WHERE card_id = $cardId");
    }
    
    // Buat notifikasi
    // Ambil info card dan project
    $cardInfoQuery = "
        SELECT c.card_title, c.created_by, b.project_id, p.project_name
        FROM cards c
        INNER JOIN boards b ON c.board_id = b.board_id
        INNER JOIN projects p ON b.project_id = p.project_id
        WHERE c.card_id = $cardId
    ";
    $cardInfoResult = mysqli_query($conn, $cardInfoQuery);
    $cardInfo = mysqli_fetch_assoc($cardInfoResult);
    
    // Notifikasi untuk creator jika bukan dia yang update
    if ($cardInfo['created_by'] != $userId) {
        $notifTitle = "Status Task Diupdate";
        $notifMessage = "{$user['username']} mengubah status task '{$cardInfo['card_title']}' menjadi '$newStatus'";
        $notifData = json_encode([
            'card_id' => $cardId,
            'old_status' => $assignmentData ? $assignmentData['current_status'] : '',
            'new_status' => $newStatus,
            'updated_by' => $user['username']
        ]);
        
        $notifQuery = "INSERT INTO notifications (user_id, project_id, triggered_by, type, title, message, data, is_read, created_at, updated_at)
                       VALUES ({$cardInfo['created_by']}, {$cardInfo['project_id']}, $userId, 'task_status_update', '$notifTitle', '$notifMessage', '$notifData', 0, NOW(), NOW())";
        mysqli_query($conn, $notifQuery);
    }
    
    // Notifikasi untuk semua assignees kecuali yang update
    $assigneesQuery = "SELECT DISTINCT user_id FROM card_assignments WHERE card_id = $cardId AND user_id != $userId";
    $assigneesResult = mysqli_query($conn, $assigneesQuery);
    
    while ($assignee = mysqli_fetch_assoc($assigneesResult)) {
        $notifTitle = "Status Task Diupdate";
        $notifMessage = "{$user['username']} mengubah status task '{$cardInfo['card_title']}' menjadi '$newStatus'";
        $notifData = json_encode([
            'card_id' => $cardId,
            'old_status' => $assignmentData ? $assignmentData['current_status'] : '',
            'new_status' => $newStatus,
            'updated_by' => $user['username']
        ]);
        
        $notifQuery = "INSERT INTO notifications (user_id, project_id, triggered_by, type, title, message, data, is_read, created_at, updated_at)
                       VALUES ({$assignee['user_id']}, {$cardInfo['project_id']}, $userId, 'task_status_update', '$notifTitle', '$notifMessage', '$notifData', 0, NOW(), NOW())";
        mysqli_query($conn, $notifQuery);
    }
    
    mysqli_commit($conn);
    
    // Ambil data task yang sudah diupdate
    $updatedTaskQuery = "
        SELECT c.*, b.board_name, p.project_name
        FROM cards c
        INNER JOIN boards b ON c.board_id = b.board_id
        INNER JOIN projects p ON b.project_id = p.project_id
        WHERE c.card_id = $cardId
    ";
    $updatedResult = mysqli_query($conn, $updatedTaskQuery);
    $updatedTask = mysqli_fetch_assoc($updatedResult);
    
    sendSuccess('Status task berhasil diupdate', ['task' => $updatedTask]);
    
} catch (Exception $e) {
    mysqli_rollback($conn);
    sendError('Gagal mengupdate status task: ' . $e->getMessage(), null, 500);
}
?>
