<?php
// Helper untuk format response API
function sendResponse($status, $message, $data = null, $httpCode = 200) {
    http_response_code($httpCode);
    header('Content-Type: application/json');
    
    $response = [
        'status' => $status,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response);
    exit;
}

function sendSuccess($message, $data = null, $httpCode = 200) {
    sendResponse('success', $message, $data, $httpCode);
}

function sendError($message, $data = null, $httpCode = 400) {
    sendResponse('error', $message, $data, $httpCode);
}
?>
