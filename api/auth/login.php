<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/jwt.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError('Method tidak diizinkan', null, 405);
}

$data = json_decode(file_get_contents('php://input'), true);

// Validasi input
if (empty($data['username']) || empty($data['password'])) {
    sendError('Username dan password harus diisi');
}

$username = mysqli_real_escape_string($conn, trim($data['username']));
$password = trim($data['password']);

// Cek user di database
$query = "SELECT user_id, username, password, full_name, email, role, current_task_status 
          FROM users WHERE username = '$username' OR email = '$username'";
$result = mysqli_query($conn, $query);

if (!$result) {
    sendError('Terjadi kesalahan pada server', null, 500);
}

if (mysqli_num_rows($result) === 0) {
    sendError('Username atau password salah', null, 401);
}

$user = mysqli_fetch_assoc($result);

// Verifikasi password
if (!password_verify($password, $user['password'])) {
    sendError('Username atau password salah', null, 401);
}

// Generate token
$token = JWT::generateToken($user['user_id'], $user['username'], $user['role']);

// Update last login (optional, tambahkan kolom last_login jika perlu)

// Response data
$responseData = [
    'token' => $token,
    'user' => [
        'user_id' => $user['user_id'],
        'username' => $user['username'],
        'full_name' => $user['full_name'],
        'email' => $user['email'],
        'role' => $user['role'],
        'current_task_status' => $user['current_task_status']
    ]
];

sendSuccess('Login berhasil', $responseData, 200);
?>
