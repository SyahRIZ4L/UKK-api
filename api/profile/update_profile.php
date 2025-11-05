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

// Field yang bisa diupdate
$updateFields = [];
$params = [];

if (isset($data['full_name']) && !empty(trim($data['full_name']))) {
    $full_name = mysqli_real_escape_string($conn, trim($data['full_name']));
    $updateFields[] = "full_name = '$full_name'";
}

if (isset($data['email']) && !empty(trim($data['email']))) {
    $email = mysqli_real_escape_string($conn, trim($data['email']));
    
    // Validasi format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendError('Format email tidak valid');
    }
    
    // Cek email sudah digunakan user lain atau belum
    $checkEmail = "SELECT user_id FROM users WHERE email = '$email' AND user_id != $userId";
    $resultEmail = mysqli_query($conn, $checkEmail);
    if (mysqli_num_rows($resultEmail) > 0) {
        sendError('Email sudah digunakan oleh user lain');
    }
    
    $updateFields[] = "email = '$email'";
}

if (isset($data['username']) && !empty(trim($data['username']))) {
    $username = mysqli_real_escape_string($conn, trim($data['username']));
    
    // Cek username sudah digunakan user lain atau belum
    $checkUsername = "SELECT user_id FROM users WHERE username = '$username' AND user_id != $userId";
    $resultUsername = mysqli_query($conn, $checkUsername);
    if (mysqli_num_rows($resultUsername) > 0) {
        sendError('Username sudah digunakan oleh user lain');
    }
    
    $updateFields[] = "username = '$username'";
}

// Update password (optional)
if (isset($data['current_password']) && isset($data['new_password'])) {
    $currentPassword = trim($data['current_password']);
    $newPassword = trim($data['new_password']);
    
    // Validasi password baru minimal 6 karakter
    if (strlen($newPassword) < 6) {
        sendError('Password baru minimal 6 karakter');
    }
    
    // Cek password lama
    $checkPassQuery = "SELECT password FROM users WHERE user_id = $userId";
    $passResult = mysqli_query($conn, $checkPassQuery);
    $passData = mysqli_fetch_assoc($passResult);
    
    if (!password_verify($currentPassword, $passData['password'])) {
        sendError('Password lama tidak sesuai');
    }
    
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $updateFields[] = "password = '$hashedPassword'";
}

if (empty($updateFields)) {
    sendError('Tidak ada data yang diupdate');
}

// Tambahkan updated_at
$updateFields[] = "updated_at = NOW()";

$updateQuery = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE user_id = $userId";

if (mysqli_query($conn, $updateQuery)) {
    // Ambil data user yang sudah diupdate
    $query = "SELECT user_id, username, full_name, email, role, current_task_status, created_at, updated_at 
              FROM users WHERE user_id = $userId";
    $result = mysqli_query($conn, $query);
    $updatedProfile = mysqli_fetch_assoc($result);
    
    sendSuccess('Profile berhasil diupdate', ['profile' => $updatedProfile]);
} else {
    sendError('Gagal mengupdate profile', null, 500);
}
?>
