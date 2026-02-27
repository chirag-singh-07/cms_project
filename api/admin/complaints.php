<?php
require_once __DIR__ . '/includes/config.php';

$conn = getDatabase();
$method = $_SERVER['REQUEST_METHOD'];
$data = getRequestData();

if ($method === 'GET') {
    handleGetComplaintsAdmin($conn, $data);
} elseif ($method === 'PUT') {
    handleUpdateComplaint($conn, $data);
} else {
    sendResponse(false, 'Invalid request method', null, 405);
}

function handleGetComplaintsAdmin($conn, $data) {
    $userId = authenticate($conn);
    
    // Get user role
    $userResult = $conn->query("SELECT role FROM users WHERE id = " . intval($userId));
    $user = $userResult->fetch_assoc();
    
    requireAdmin($user['role']);
    
    $page = isset($data['page']) ? intval($data['page']) : 1;
    $limit = 20;
    $offset = ($page - 1) * $limit;
    
    $status = isset($data['status']) && $data['status'] !== 'All' ? $conn->real_escape_string($data['status']) : null;
    $category = isset($data['category']) ? $conn->real_escape_string($data['category']) : null;
    
    $whereConditions = [];
    
    if ($status) {
        $whereConditions[] = "status = '$status'";
    }
    if ($category) {
        $whereConditions[] = "category = '$category'";
    }
    
    $whereClause = count($whereConditions) > 0 ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
    
    // Get total count
    $countResult = $conn->query("SELECT COUNT(*) as total FROM complaints $whereClause");
    $countRow = $countResult->fetch_assoc();
    $total = $countRow['total'];
    
    // Get complaints
    $result = $conn->query("SELECT c.*, u.name, u.email FROM complaints c 
                           LEFT JOIN users u ON c.user_id = u.id 
                           $whereClause ORDER BY c.created_at DESC LIMIT $limit OFFSET $offset");
    
    if (!$result) {
        sendResponse(false, 'Query failed: ' . $conn->error, null, 500);
    }
    
    $complaints = [];
    while ($row = $result->fetch_assoc()) {
        $complaints[] = [
            'id' => intval($row['id']),
            'userId' => intval($row['user_id']),
            'userName' => $row['is_anonymous'] ? 'Anonymous' : $row['name'],
            'userEmail' => $row['email'],
            'title' => $row['title'],
            'description' => $row['description'],
            'category' => $row['category'],
            'priority' => $row['priority'],
            'status' => $row['status'],
            'upvotes' => intval($row['upvotes']),
            'date' => $row['created_at']
        ];
    }
    
    // Get statistics
    $statsResult = $conn->query("
        SELECT 
            (SELECT COUNT(*) FROM complaints) as total,
            (SELECT COUNT(*) FROM complaints WHERE status = 'Submitted') as submitted,
            (SELECT COUNT(*) FROM complaints WHERE status = 'In Review') as inReview,
            (SELECT COUNT(*) FROM complaints WHERE status = 'Action Taken') as actionTaken,
            (SELECT COUNT(*) FROM complaints WHERE status = 'Resolved') as resolved
    ");
    
    $stats = $statsResult->fetch_assoc();
    
    sendResponse(true, 'Admin complaints retrieved', [
        'complaints' => $complaints,
        'stats' => [
            'total' => intval($stats['total']),
            'submitted' => intval($stats['submitted']),
            'inReview' => intval($stats['inReview']),
            'actionTaken' => intval($stats['actionTaken']),
            'resolved' => intval($stats['resolved'])
        ],
        'page' => $page,
        'limit' => $limit,
        'pages' => ceil($total / $limit)
    ]);
}

function handleUpdateComplaint($conn, $data) {
    $userId = authenticate($conn);
    
    // Get user role
    $userResult = $conn->query("SELECT role FROM users WHERE id = " . intval($userId));
    $user = $userResult->fetch_assoc();
    
    requireAdmin($user['role']);
    
    if (!isset($data['complaintId']) || !isset($data['status'])) {
        sendResponse(false, 'Complaint ID and status are required', null, 400);
    }
    
    $complaintId = intval($data['complaintId']);
    $status = $conn->real_escape_string($data['status']);
    $note = isset($data['note']) ? $conn->real_escape_string($data['note']) : '';
    $userId = intval($userId);
    
    // Check if complaint exists
    $complaintResult = $conn->query("SELECT id FROM complaints WHERE id = $complaintId");
    if (!$complaintResult || $complaintResult->num_rows === 0) {
        sendResponse(false, 'Complaint not found', null, 404);
    }
    
    // Update complaint status
    $updateResult = $conn->query("UPDATE complaints SET status = '$status', updated_at = NOW() WHERE id = $complaintId");
    
    if (!$updateResult) {
        sendResponse(false, 'Failed to update complaint: ' . $conn->error, null, 500);
    }
    
    // Add timeline entry
    $conn->query("INSERT INTO complaint_timeline (complaint_id, status, note, updated_by) 
                 VALUES ($complaintId, '$status', '$note', $userId)");
    
    sendResponse(true, 'Complaint status updated', [
        'complaintId' => $complaintId,
        'status' => $status
    ]);
}
?>
