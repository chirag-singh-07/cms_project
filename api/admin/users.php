<?php
require_once __DIR__ . '/../includes/config.php';

$conn = getDatabase();
$method = $_SERVER['REQUEST_METHOD'];
$data = getRequestData();

if ($method === 'GET') {
    handleGetUsers($conn, $data);
} elseif ($method === 'POST') {
    handleCreateUser($conn, $data);
} elseif ($method === 'DELETE') {
    handleDeleteUser($conn, $data);
} else {
    sendResponse(false, 'Invalid request method', null, 405);
}

function handleGetUsers($conn, $data) {
    $userId = authenticate($conn);
    
    // Get user role
    $userResult = $conn->query("SELECT role FROM users WHERE id = " . intval($userId));
    $user = $userResult->fetch_assoc();
    
    requireAdmin($user['role']);
    
    $page = isset($data['page']) ? intval($data['page']) : 1;
    $limit = 20;
    $offset = ($page - 1) * $limit;
    
    $role = isset($data['role']) && $data['role'] !== 'All' ? $conn->real_escape_string($data['role']) : null;
    
    $whereClause = '';
    if ($role) {
        $whereClause = "WHERE role = '$role'";
    }
    
    // Get total count
    $countResult = $conn->query("SELECT COUNT(*) as total FROM users $whereClause");
    $countRow = $countResult->fetch_assoc();
    $total = $countRow['total'];
    
    // Get users
    $result = $conn->query("SELECT id, name, email, role, department, created_at FROM users $whereClause ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
    
    if (!$result) {
        sendResponse(false, 'Query failed: ' . $conn->error, null, 500);
    }
    
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = [
            'id' => intval($row['id']),
            'name' => $row['name'],
            'email' => $row['email'],
            'role' => $row['role'],
            'department' => $row['department'],
            'createdAt' => $row['created_at']
        ];
    }
    
    sendResponse(true, 'Users retrieved', [
        'users' => $users,
        'page' => $page,
        'limit' => $limit,
        'pages' => ceil($total / $limit)
    ]);
}

function handleCreateUser($conn, $data) {
    $userId = authenticate($conn);
    
    // Get user role
    $userResult = $conn->query("SELECT role FROM users WHERE id = " . intval($userId));
    $user = $userResult->fetch_assoc();
    
    requireAdmin($user['role']);
    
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
        $newUserId = $conn->insert_id;
        
        $newUser = [
            'id' => $newUserId,
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'department' => $department
        ];
        
        sendResponse(true, 'User created successfully', $newUser, 201);
    } else {
        sendResponse(false, 'Failed to create user: ' . $conn->error, null, 500);
    }
}

function handleDeleteUser($conn, $data) {
    $userId = authenticate($conn);
    
    // Get user role
    $userResult = $conn->query("SELECT role FROM users WHERE id = " . intval($userId));
    $user = $userResult->fetch_assoc();
    
    requireAdmin($user['role']);
    
    if (!isset($data['userId'])) {
        sendResponse(false, 'User ID is required', null, 400);
    }
    
    $deleteUserId = intval($data['userId']);
    $userId = intval($userId);
    
    // Prevent deleting self
    if ($deleteUserId === $userId) {
        sendResponse(false, 'Cannot delete your own account', null, 400);
    }
    
    // Delete user and related data (cascade handled in database)
    $deleteResult = $conn->query("DELETE FROM users WHERE id = $deleteUserId");
    
    if ($deleteResult) {
        sendResponse(true, 'User deleted successfully', [
            'userId' => $deleteUserId
        ]);
    } else {
        sendResponse(false, 'Failed to delete user: ' . $conn->error, null, 500);
    }
}
?>
