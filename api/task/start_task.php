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

// Cek apakah card/task ada dan user adalah assignee
$checkQuery = "
    SELECT ca.assignment_id, ca.assignment_status, c.status as card_status
    FROM card_assignments ca
    INNER JOIN cards c ON ca.card_id = c.card_id
    WHERE ca.card_id = $cardId AND ca.user_id = $userId
";
$checkResult = mysqli_query($conn, $checkQuery);

if (mysqli_num_rows($checkResult) === 0) {
    sendError('Task tidak ditemukan atau Anda bukan assignee dari task ini', null, 404);
}

$assignment = mysqli_fetch_assoc($checkResult);

// Mulai transaction
mysqli_begin_transaction($conn);

try {
    // Update assignment status ke in_progress
    $updateAssignmentQuery = "UPDATE card_assignments 
                              SET assignment_status = 'in_progress', started_at = NOW() 
                              WHERE assignment_id = {$assignment['assignment_id']}";
    
    if (!mysqli_query($conn, $updateAssignmentQuery)) {
        throw new Exception('Gagal mengupdate assignment status');
    }
    
    // Update card status ke in_progress jika masih todo
    if ($assignment['card_status'] === 'todo') {
        $updateCardQuery = "UPDATE cards SET status = 'in_progress' WHERE card_id = $cardId";
        if (!mysqli_query($conn, $updateCardQuery)) {
            throw new Exception('Gagal mengupdate card status');
        }
    }
    
    // Update user current_task_status
    $updateUserQuery = "UPDATE users SET current_task_status = 'working' WHERE user_id = $userId";
    if (!mysqli_query($conn, $updateUserQuery)) {
        throw new Exception('Gagal mengupdate user status');
    }
    
    mysqli_commit($conn);
    
    sendSuccess('Task berhasil dimulai');
    
} catch (Exception $e) {
    mysqli_rollback($conn);
    sendError('Gagal memulai task: ' . $e->getMessage(), null, 500);
}
?>
