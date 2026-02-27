<?php
require_once __DIR__ . '/../includes/config.php';

$conn = getDatabase();
$method = $_SERVER['REQUEST_METHOD'];
$data = getRequestData();

if ($method === 'GET') {
    handleGetSettings($conn, $data);
} elseif ($method === 'PUT') {
    handleUpdateSettings($conn, $data);
} else {
    sendResponse(false, 'Invalid request method', null, 405);
}

function handleGetSettings($conn, $data) {
    $userId = authenticate($conn);
    
    // Get user role
    $userResult = $conn->query("SELECT role FROM users WHERE id = " . intval($userId));
    $user = $userResult->fetch_assoc();
    
    requireAdmin($user['role']);
    
    $result = $conn->query("SELECT setting_key, setting_value FROM settings");
    
    if (!$result) {
        sendResponse(false, 'Query failed: ' . $conn->error, null, 500);
    }
    
    $settings = [];
    while ($row = $result->fetch_assoc()) {
        $settings[$row['setting_key']] = json_decode($row['setting_value'], true) ?? $row['setting_value'];
    }
    
    sendResponse(true, 'Settings retrieved', $settings);
}

function handleUpdateSettings($conn, $data) {
    $userId = authenticate($conn);
    
    // Get user role
    $userResult = $conn->query("SELECT role FROM users WHERE id = " . intval($userId));
    $user = $userResult->fetch_assoc();
    
    requireAdmin($user['role']);
    
    if (!isset($data['settings'])) {
        sendResponse(false, 'Settings object is required', null, 400);
    }
    
    $settings = $data['settings'];
    $errors = [];
    
    foreach ($settings as $key => $value) {
        $key = $conn->real_escape_string($key);
        $value = $conn->real_escape_string(json_encode($value));
        
        $result = $conn->query("SELECT id FROM settings WHERE setting_key = '$key'");
        
        if ($result && $result->num_rows > 0) {
            // Update existing setting
            $conn->query("UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'");
        } else {
            // Insert new setting
            $conn->query("INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$value')");
        }
        
        if ($conn->error) {
            $errors[] = "Failed to update setting '$key': " . $conn->error;
        }
    }
    
    if (count($errors) > 0) {
        sendResponse(false, 'Some settings failed to update: ' . implode(', ', $errors), null, 500);
    }
    
    sendResponse(true, 'Settings updated successfully', $settings);
}
?>
