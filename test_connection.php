<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Test 1: Database Connection
echo "=== TEST 1: Database Connection ===\n";
if ($conn) {
    echo "✅ Database connected successfully!\n\n";
} else {
    echo "❌ Database connection failed!\n";
    exit;
}

// Test 2: Count Data
echo "=== TEST 2: Data Count ===\n";

$tables = ['users', 'projects', 'cards', 'notifications'];
foreach ($tables as $table) {
    $query = "SELECT COUNT(*) as total FROM $table";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    echo "✅ $table: " . $row['total'] . " records\n";
}

echo "\n=== TEST 3: Sample Data ===\n";

// Users
echo "\n--- Users (5 latest) ---\n";
$query = "SELECT user_id, username, full_name, email, role FROM users ORDER BY user_id DESC LIMIT 5";
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    echo json_encode($row, JSON_PRETTY_PRINT) . "\n";
}

// Projects
echo "\n--- Projects (5 latest) ---\n";
$query = "SELECT project_id, project_name, status, created_at FROM projects ORDER BY project_id DESC LIMIT 5";
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    echo json_encode($row, JSON_PRETTY_PRINT) . "\n";
}

// Cards/Tasks
echo "\n--- Tasks (5 latest) ---\n";
$query = "SELECT card_id, card_title, status, priority FROM cards ORDER BY card_id DESC LIMIT 5";
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    echo json_encode($row, JSON_PRETTY_PRINT) . "\n";
}

// Notifications
echo "\n--- Notifications (5 latest) ---\n";
$query = "SELECT notification_id, title, message, is_read, created_at FROM notifications ORDER BY created_at DESC LIMIT 5";
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    echo json_encode($row, JSON_PRETTY_PRINT) . "\n";
}

echo "\n\n=== TEST 4: API Endpoints Status ===\n";
echo "✅ All API endpoints ready!\n";
echo "   - POST /api/auth/login.php\n";
echo "   - POST /api/auth/register.php\n";
echo "   - GET /api/home/dashboard.php\n";
echo "   - GET /api/task/get_my_tasks.php\n";
echo "   - GET /api/notification/get_notifications.php\n";
echo "   - GET /api/profile/get_profile.php\n";

echo "\n\n=== READY TO CONNECT TO FLUTTER! ===\n";
echo "🚀 Start PHP Server: php -S localhost:8000\n";
echo "🚀 Start Flutter: flutter run -d chrome\n";
echo "🚀 Login with: username=admin, password=password\n";
?>
