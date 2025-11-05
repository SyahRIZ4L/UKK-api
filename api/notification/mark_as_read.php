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

$notificationId = isset($data['notification_id']) ? (int)$data['notification_id'] : 0;

if ($notificationId === 0) {
    sendError('Notification ID harus diisi');
}

// Cek apakah notifikasi milik user
$checkQuery = "SELECT notification_id, is_read FROM notifications WHERE notification_id = $notificationId AND user_id = $userId";
$checkResult = mysqli_query($conn, $checkQuery);

if (mysqli_num_rows($checkResult) === 0) {
    sendError('Notifikasi tidak ditemukan', null, 404);
}

$notif = mysqli_fetch_assoc($checkResult);

if ($notif['is_read'] == 1) {
    sendSuccess('Notifikasi sudah dibaca sebelumnya');
}

// Update notifikasi menjadi read
$updateQuery = "UPDATE notifications SET is_read = 1, read_at = NOW(), updated_at = NOW() WHERE notification_id = $notificationId";

if (mysqli_query($conn, $updateQuery)) {
    sendSuccess('Notifikasi berhasil ditandai sebagai dibaca');
} else {
    sendError('Gagal mengupdate notifikasi', null, 500);
}
?>
