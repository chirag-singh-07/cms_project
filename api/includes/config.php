<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cms_project');
define('DB_PORT', 3306);

// CORS Headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Create database connection
function getDatabase() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        
        if ($conn->connect_error) {
            throw new Exception('Database connection failed: ' . $conn->connect_error);
        }
        
        $conn->set_charset('utf8mb4');
        return $conn;
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit();
    }
}

// Response helper
function sendResponse($success, $message = '', $data = null, $status = 200) {
    http_response_code($status);
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit();
}

// Get request data
function getRequestData() {
    $input = file_get_contents('php://input');
    return json_decode($input, true) ?? $_REQUEST;
}

// Password hashing
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Token generation
function generateToken($userId) {
    $token = bin2hex(random_bytes(32));
    return $token;
}

// Get auth token from header
function getAuthToken() {
    $headers = array_change_key_case(getallheaders(), CASE_LOWER);
    if (isset($headers['authorization'])) {
        $parts = explode(' ', $headers['authorization']);
        return count($parts) === 2 ? $parts[1] : null;
    }
    return null;
}

// Verify user token
function verifyToken($token, $conn) {
    $token = $conn->real_escape_string($token);
    $result = $conn->query("SELECT user_id FROM user_tokens WHERE token = '$token' AND expires_at > NOW()");
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['user_id'];
    }
    return null;
}

// Authentication middleware
function authenticate($conn) {
    $token = getAuthToken();
    if (!$token) {
        sendResponse(false, 'No authorization token provided', null, 401);
    }
    
    $userId = verifyToken($token, $conn);
    if (!$userId) {
        sendResponse(false, 'Invalid or expired token', null, 401);
    }
    
    return $userId;
}

// Get current user
function getCurrentUser($userId, $conn) {
    $userId = intval($userId);
    $result = $conn->query("SELECT id, name, email, role, department FROM users WHERE id = $userId");
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Check admin access
function requireAdmin($userRole) {
    if ($userRole !== 'admin') {
        sendResponse(false, 'Admin access required', null, 403);
    }
}
?>
