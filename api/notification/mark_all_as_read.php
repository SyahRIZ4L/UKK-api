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

// Update semua notifikasi menjadi read
$updateQuery = "UPDATE notifications SET is_read = 1, read_at = NOW(), updated_at = NOW() 
                WHERE user_id = $userId AND is_read = 0";

if (mysqli_query($conn, $updateQuery)) {
    $affectedRows = mysqli_affected_rows($conn);
    sendSuccess("$affectedRows notifikasi berhasil ditandai sebagai dibaca", ['updated_count' => $affectedRows]);
} else {
    sendError('Gagal mengupdate notifikasi', null, 500);
}
?>
