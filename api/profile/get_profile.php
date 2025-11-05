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

// Ambil data profile lengkap
$userId = $user['user_id'];
$query = "SELECT user_id, username, full_name, email, role, current_task_status, created_at, updated_at 
          FROM users WHERE user_id = $userId";
$result = mysqli_query($conn, $query);

if (!$result) {
    sendError('Terjadi kesalahan pada server', null, 500);
}

if (mysqli_num_rows($result) === 0) {
    sendError('User tidak ditemukan', null, 404);
}

$profile = mysqli_fetch_assoc($result);

// Hitung statistik user
// Total task yang dikerjakan
$taskQuery = "SELECT COUNT(*) as total_tasks FROM card_assignments WHERE user_id = $userId";
$taskResult = mysqli_query($conn, $taskQuery);
$taskStats = mysqli_fetch_assoc($taskResult);

// Task completed
$completedQuery = "SELECT COUNT(*) as completed_tasks FROM card_assignments 
                   WHERE user_id = $userId AND assignment_status = 'completed'";
$completedResult = mysqli_query($conn, $completedQuery);
$completedStats = mysqli_fetch_assoc($completedResult);

// Task in progress
$inProgressQuery = "SELECT COUNT(*) as in_progress_tasks FROM card_assignments 
                    WHERE user_id = $userId AND assignment_status = 'in_progress'";
$inProgressResult = mysqli_query($conn, $inProgressQuery);
$inProgressStats = mysqli_fetch_assoc($inProgressResult);

$responseData = [
    'profile' => $profile,
    'statistics' => [
        'total_tasks' => (int)$taskStats['total_tasks'],
        'completed_tasks' => (int)$completedStats['completed_tasks'],
        'in_progress_tasks' => (int)$inProgressStats['in_progress_tasks'],
        'assigned_tasks' => (int)$taskStats['total_tasks'] - (int)$completedStats['completed_tasks'] - (int)$inProgressStats['in_progress_tasks']
    ]
];

sendSuccess('Data profile berhasil diambil', $responseData);
?>
