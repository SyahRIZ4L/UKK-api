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
if (empty($data['username']) || empty($data['password']) || empty($data['full_name']) || empty($data['email'])) {
    sendError('Semua field harus diisi (username, password, full_name, email)');
}

$username = mysqli_real_escape_string($conn, trim($data['username']));
$password = trim($data['password']);
$full_name = mysqli_real_escape_string($conn, trim($data['full_name']));
$email = mysqli_real_escape_string($conn, trim($data['email']));
$role = 'Admin'; // Semua user adalah Admin

// Validasi email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendError('Format email tidak valid');
}

// Validasi password minimal 6 karakter
if (strlen($password) < 6) {
    sendError('Password minimal 6 karakter');
}

// Cek username sudah ada atau belum
$checkUsername = "SELECT user_id FROM users WHERE username = '$username'";
$resultUsername = mysqli_query($conn, $checkUsername);
if (mysqli_num_rows($resultUsername) > 0) {
    sendError('Username sudah digunakan');
}

// Cek email sudah ada atau belum
$checkEmail = "SELECT user_id FROM users WHERE email = '$email'";
$resultEmail = mysqli_query($conn, $checkEmail);
if (mysqli_num_rows($resultEmail) > 0) {
    sendError('Email sudah digunakan');
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert user baru
$query = "INSERT INTO users (username, password, full_name, email, role, current_task_status, created_at, updated_at) 
          VALUES ('$username', '$hashedPassword', '$full_name', '$email', '$role', 'idle', NOW(), NOW())";

if (mysqli_query($conn, $query)) {
    $userId = mysqli_insert_id($conn);
    
    // Generate token
    $token = JWT::generateToken($userId, $username, $role);
    
    $responseData = [
        'token' => $token,
        'user' => [
            'user_id' => $userId,
            'username' => $username,
            'full_name' => $full_name,
            'email' => $email,
            'role' => $role,
            'current_task_status' => 'idle'
        ]
    ];
    
    sendSuccess('Registrasi berhasil', $responseData, 201);
} else {
    sendError('Gagal melakukan registrasi', null, 500);
}
?>
