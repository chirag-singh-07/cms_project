<?php
require_once __DIR__ . '/includes/config.php';

$conn = getDatabase();
$method = $_SERVER['REQUEST_METHOD'];
$data = getRequestData();

if ($method === 'GET') {
    handleGetProfile($conn, $data);
} elseif ($method === 'PUT') {
    handleUpdateProfile($conn, $data);
} else {
    sendResponse(false, 'Invalid request method', null, 405);
}

function handleGetProfile($conn, $data) {
    $userId = authenticate($conn);
    
    $user = getCurrentUser($userId, $conn);
    
    if (!$user) {
        sendResponse(false, 'User not found', null, 404);
    }
    
    sendResponse(true, 'Profile retrieved', $user);
}

function handleUpdateProfile($conn, $data) {
    $userId = authenticate($conn);
    $userId = intval($userId);
    
    $name = isset($data['name']) ? $conn->real_escape_string($data['name']) : null;
    $department = isset($data['department']) ? $conn->real_escape_string($data['department']) : null;
    
    $updates = [];
    if ($name) {
        $updates[] = "name = '$name'";
    }
    if ($department !== null) {
        $updates[] = "department = '$department'";
    }
    
    if (count($updates) === 0) {
        sendResponse(false, 'No fields to update', null, 400);
    }
    
    $updateClause = implode(', ', $updates);
    $updateResult = $conn->query("UPDATE users SET $updateClause WHERE id = $userId");
    
    if ($updateResult) {
        $user = getCurrentUser($userId, $conn);
        sendResponse(true, 'Profile updated successfully', $user);
    } else {
        sendResponse(false, 'Failed to update profile: ' . $conn->error, null, 500);
    }
}
?>
