<?php
require_once __DIR__ . '/../helpers/jwt.php';
require_once __DIR__ . '/../helpers/response.php';

function authenticate() {
    $headers = getallheaders();
    
    if (!isset($headers['Authorization'])) {
        sendError('Token tidak ditemukan', null, 401);
    }
    
    $authHeader = $headers['Authorization'];
    $token = str_replace('Bearer ', '', $authHeader);
    
    $decoded = JWT::decode($token);
    
    if (!$decoded) {
        sendError('Token tidak valid atau sudah kadaluarsa', null, 401);
    }
    
    return $decoded;
}

function checkRole($allowedRoles = []) {
    $user = authenticate();
    
    if (!empty($allowedRoles) && !in_array($user['role'], $allowedRoles)) {
        sendError('Anda tidak memiliki akses ke resource ini', null, 403);
    }
    
    return $user;
}
?>
