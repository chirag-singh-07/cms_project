<?php
require_once __DIR__ . '/includes/config.php';

$conn = getDatabase();
$method = $_SERVER['REQUEST_METHOD'];
$data = getRequestData();

if ($method === 'POST' && isset($data['action'])) {
    $action = $data['action'];
    
    if ($action === 'login') {
        handleLogin($conn, $data);
    } elseif ($action === 'register') {
        handleRegister($conn, $data);
    } else {
        sendResponse(false, 'Invalid action', null, 400);
    }
} else {
    sendResponse(false, 'Invalid request', null, 400);
}

function handleLogin($conn, $data) {
    if (!isset($data['email']) || !isset($data['password'])) {
        sendResponse(false, 'Email and password required', null, 400);
    }
    
    $email = $conn->real_escape_string($data['email']);
    $password = $data['password'];
    
    $result = $conn->query("SELECT id, name, email, password, role, department FROM users WHERE email = '$email'");
    
    if (!$result || $result->num_rows === 0) {
        sendResponse(false, 'Invalid email or password', null, 401);
    }
    
    $user = $result->fetch_assoc();
    
    if (!verifyPassword($password, $user['password'])) {
        sendResponse(false, 'Invalid email or password', null, 401);
    }
    
    // Generate token
    $token = generateToken($user['id']);
    $expiresAt = date('Y-m-d H:i:s', strtotime('+24 hours'));
    
    // Store token in database
    $userId = intval($user['id']);
    $token_escaped = $conn->real_escape_string($token);
    $conn->query("INSERT INTO user_tokens (user_id, token, expires_at) VALUES ($userId, '$token_escaped', '$expiresAt')");
    
    // Remove password from response
    unset($user['password']);
    
    sendResponse(true, 'Login successful', [
        'user' => $user,
        'token' => $token
    ], 200);
}

function handleRegister($conn, $data) {
    if (!isset($data['name']) || !isset($data['email']) || !isset($data['password']) || !isset($data['role'])) {
        sendResponse(false, 'Name, email, password, and role are required', null, 400);
    }
    
    $name = $conn->real_escape_string($data['name']);
    $email = $conn->real_escape_string($data['email']);
    $password = hashPassword($data['password']);
    $role = $conn->real_escape_string($data['role']);
    $department = isset($data['department']) ? $conn->real_escape_string($data['department']) : 'General';
    
    // Check if user exists
    $checkResult = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($checkResult && $checkResult->num_rows > 0) {
        sendResponse(false, 'Email already registered', null, 400);
    }
    
    // Insert new user
    $query = "INSERT INTO users (name, email, password, role, department) VALUES ('$name', '$email', '$password', '$role', '$department')";
    
    if ($conn->query($query)) {
        $userId = $conn->insert_id;
        
        // Generate token
        $token = generateToken($userId);
        $expiresAt = date('Y-m-d H:i:s', strtotime('+24 hours'));
        
        $token_escaped = $conn->real_escape_string($token);
        $conn->query("INSERT INTO user_tokens (user_id, token, expires_at) VALUES ($userId, '$token_escaped', '$expiresAt')");
        
        $user = [
            'id' => $userId,
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'department' => $department
        ];
        
        sendResponse(true, 'Registration successful', [
            'user' => $user,
            'token' => $token
        ], 201);
    } else {
        sendResponse(false, 'Registration failed: ' . $conn->error, null, 500);
    }
}
?>
