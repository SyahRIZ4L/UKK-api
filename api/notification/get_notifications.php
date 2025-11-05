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

// Parameters
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
$isRead = isset($_GET['is_read']) ? (int)$_GET['is_read'] : null;

$whereClause = "n.user_id = $userId";
if ($isRead !== null) {
    $whereClause .= " AND n.is_read = $isRead";
}

$query = "
    SELECT 
        n.notification_id,
        n.user_id,
        n.project_id,
        n.triggered_by,
        n.type,
        n.title,
        n.message,
        n.data,
        n.is_read,
        n.read_at,
        n.created_at,
        n.updated_at,
        p.project_name,
        u.full_name as triggered_by_name,
        u.username as triggered_by_username
    FROM notifications n
    LEFT JOIN projects p ON n.project_id = p.project_id
    LEFT JOIN users u ON n.triggered_by = u.user_id
    WHERE $whereClause
    ORDER BY n.created_at DESC
    LIMIT $limit
";

$result = mysqli_query($conn, $query);

if (!$result) {
    sendError('Terjadi kesalahan pada server', null, 500);
}

$notifications = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Decode JSON data
    if ($row['data']) {
        $row['data'] = json_decode($row['data'], true);
    }
    $notifications[] = $row;
}

// Hitung unread notifications
$unreadQuery = "SELECT COUNT(*) as unread_count FROM notifications WHERE user_id = $userId AND is_read = 0";
$unreadResult = mysqli_query($conn, $unreadQuery);
$unreadData = mysqli_fetch_assoc($unreadResult);

sendSuccess('Notifikasi berhasil diambil', [
    'notifications' => $notifications,
    'total' => count($notifications),
    'unread_count' => (int)$unreadData['unread_count']
]);
?>
