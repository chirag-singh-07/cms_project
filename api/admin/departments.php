<?php
require_once __DIR__ . '/../includes/config.php';

$conn = getDatabase();
$method = $_SERVER['REQUEST_METHOD'];
$data = getRequestData();

if ($method === 'GET') {
    handleGetDepartments($conn, $data);
} elseif ($method === 'POST') {
    handleCreateDepartment($conn, $data);
} elseif ($method === 'PUT') {
    handleUpdateDepartment($conn, $data);
} elseif ($method === 'DELETE') {
    handleDeleteDepartment($conn, $data);
} else {
    sendResponse(false, 'Invalid request method', null, 405);
}

function handleGetDepartments($conn, $data) {
    $result = $conn->query("SELECT id, name, description, created_at FROM departments ORDER BY name ASC");
    
    if (!$result) {
        sendResponse(false, 'Query failed: ' . $conn->error, null, 500);
    }
    
    $departments = [];
    while ($row = $result->fetch_assoc()) {
        $departments[] = [
            'id' => intval($row['id']),
            'name' => $row['name'],
            'description' => $row['description'],
            'createdAt' => $row['created_at']
        ];
    }
    
    sendResponse(true, 'Departments retrieved', $departments);
}

function handleCreateDepartment($conn, $data) {
    $userId = authenticate($conn);
    
    // Get user role
    $userResult = $conn->query("SELECT role FROM users WHERE id = " . intval($userId));
    $user = $userResult->fetch_assoc();
    
    requireAdmin($user['role']);
    
    if (!isset($data['name'])) {
        sendResponse(false, 'Department name is required', null, 400);
    }
    
    $name = $conn->real_escape_string($data['name']);
    $description = isset($data['description']) ? $conn->real_escape_string($data['description']) : '';
    
    // Check if department exists
    $checkResult = $conn->query("SELECT id FROM departments WHERE name = '$name'");
    if ($checkResult && $checkResult->num_rows > 0) {
        sendResponse(false, 'Department already exists', null, 400);
    }
    
    // Insert new department
    $query = "INSERT INTO departments (name, description) VALUES ('$name', '$description')";
    
    if ($conn->query($query)) {
        $deptId = $conn->insert_id;
        
        $newDept = [
            'id' => $deptId,
            'name' => $name,
            'description' => $description
        ];
        
        sendResponse(true, 'Department created successfully', $newDept, 201);
    } else {
        sendResponse(false, 'Failed to create department: ' . $conn->error, null, 500);
    }
}

function handleUpdateDepartment($conn, $data) {
    $userId = authenticate($conn);
    
    // Get user role
    $userResult = $conn->query("SELECT role FROM users WHERE id = " . intval($userId));
    $user = $userResult->fetch_assoc();
    
    requireAdmin($user['role']);
    
    if (!isset($data['id'])) {
        sendResponse(false, 'Department ID is required', null, 400);
    }
    
    $id = intval($data['id']);
    $name = isset($data['name']) ? $conn->real_escape_string($data['name']) : null;
    $description = isset($data['description']) ? $conn->real_escape_string($data['description']) : null;
    
    $updates = [];
    if ($name) {
        $updates[] = "name = '$name'";
    }
    if ($description !== null) {
        $updates[] = "description = '$description'";
    }
    
    if (count($updates) === 0) {
        sendResponse(false, 'No fields to update', null, 400);
    }
    
    $updateClause = implode(', ', $updates);
    $updateResult = $conn->query("UPDATE departments SET $updateClause WHERE id = $id");
    
    if ($updateResult) {
        sendResponse(true, 'Department updated successfully', ['id' => $id]);
    } else {
        sendResponse(false, 'Failed to update department: ' . $conn->error, null, 500);
    }
}

function handleDeleteDepartment($conn, $data) {
    $userId = authenticate($conn);
    
    // Get user role
    $userResult = $conn->query("SELECT role FROM users WHERE id = " . intval($userId));
    $user = $userResult->fetch_assoc();
    
    requireAdmin($user['role']);
    
    if (!isset($data['id'])) {
        sendResponse(false, 'Department ID is required', null, 400);
    }
    
    $id = intval($data['id']);
    
    // Don't allow deleting "General" department
    $deptResult = $conn->query("SELECT name FROM departments WHERE id = $id");
    if ($deptResult && $deptResult->num_rows > 0) {
        $dept = $deptResult->fetch_assoc();
        if ($dept['name'] === 'General') {
            sendResponse(false, 'Cannot delete General department', null, 400);
        }
    }
    
    $deleteResult = $conn->query("DELETE FROM departments WHERE id = $id");
    
    if ($deleteResult) {
        sendResponse(true, 'Department deleted successfully', ['id' => $id]);
    } else {
        sendResponse(false, 'Failed to delete department: ' . $conn->error, null, 500);
    }
}
?>
