<?php
require_once __DIR__ . '/includes/config.php';

$conn = getDatabase();
$method = $_SERVER['REQUEST_METHOD'];
$data = getRequestData();

if ($method === 'POST') {
    handleLogout($conn, $data);
} else {
    sendResponse(false, 'Invalid request method', null, 405);
}

function handleLogout($conn, $data) {
    $userId = authenticate($conn);
    
    $token = getAuthToken();
    if ($token) {
        $token = $conn->real_escape_string($token);
        $conn->query("DELETE FROM user_tokens WHERE token = '$token'");
    }
    
    sendResponse(true, 'Logged out successfully');
}
?>
