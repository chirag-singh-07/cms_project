<?php
require_once __DIR__ . '/includes/config.php';

$conn = getDatabase();
$method = $_SERVER['REQUEST_METHOD'];
$data = getRequestData();

if ($method === 'POST') {
    handleSubmitComplaint($conn, $data);
} elseif ($method === 'GET') {
    handleGetComplaints($conn, $data);
} else {
    sendResponse(false, 'Invalid request method', null, 405);
}

function handleSubmitComplaint($conn, $data) {
    $userId = authenticate($conn);
    
    if (!isset($data['title']) || !isset($data['description']) || !isset($data['category'])) {
        sendResponse(false, 'Title, description, and category are required', null, 400);
    }
    
    $title = $conn->real_escape_string($data['title']);
    $description = $conn->real_escape_string($data['description']);
    $category = $conn->real_escape_string($data['category']);
    $priority = isset($data['priority']) ? $conn->real_escape_string($data['priority']) : 'Medium';
    $isAnonymous = isset($data['isAnonymous']) ? intval($data['isAnonymous']) : 0;
    
    $userId = intval($userId);
    
    $query = "INSERT INTO complaints (user_id, title, description, category, priority, is_anonymous, status) 
              VALUES ($userId, '$title', '$description', '$category', '$priority', $isAnonymous, 'Submitted')";
    
    if ($conn->query($query)) {
        $complaintId = $conn->insert_id;
        
        // Add initial timeline entry
        $conn->query("INSERT INTO complaint_timeline (complaint_id, status, note, updated_by) 
                     VALUES ($complaintId, 'Submitted', 'Complaint filed.', $userId)");
        
        $complaint = getComplaintById($complaintId, $conn, $userId);
        
        sendResponse(true, 'Complaint submitted successfully', $complaint, 201);
    } else {
        sendResponse(false, 'Failed to submit complaint: ' . $conn->error, null, 500);
    }
}

function handleGetComplaints($conn, $data) {
    $page = isset($data['page']) ? intval($data['page']) : 1;
    $limit = 10;
    $offset = ($page - 1) * $limit;
    
    $category = isset($data['category']) && $data['category'] !== 'All' ? $conn->real_escape_string($data['category']) : null;
    $priority = isset($data['priority']) && $data['priority'] !== 'All' ? $conn->real_escape_string($data['priority']) : null;
    $status = isset($data['status']) ? $conn->real_escape_string($data['status']) : null;
    $sort = isset($data['sort']) ? $conn->real_escape_string($data['sort']) : 'newest';
    
    $whereConditions = [];
    
    if ($category) {
        $whereConditions[] = "category = '$category'";
    }
    if ($priority) {
        $whereConditions[] = "priority = '$priority'";
    }
    if ($status) {
        $whereConditions[] = "status = '$status'";
    }
    
    $whereClause = count($whereConditions) > 0 ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
    
    $orderBy = 'created_at DESC';
    if ($sort === 'upvoted') {
        $orderBy = 'upvotes DESC';
    }
    
    // Get total count
    $countResult = $conn->query("SELECT COUNT(*) as total FROM complaints $whereClause");
    $countRow = $countResult->fetch_assoc();
    $total = $countRow['total'];
    
    // Get complaints
    $result = $conn->query("SELECT * FROM complaints $whereClause ORDER BY $orderBy LIMIT $limit OFFSET $offset");
    
    if (!$result) {
        sendResponse(false, 'Query failed: ' . $conn->error, null, 500);
    }
    
    $complaints = [];
    $currentUserId = null;
    
    $token = getAuthToken();
    if ($token) {
        $currentUserId = verifyToken($token, $conn);
    }
    
    while ($row = $result->fetch_assoc()) {
        $complaint = formatComplaint($row, $conn, $currentUserId);
        $complaints[] = $complaint;
    }
    
    sendResponse(true, 'Complaints retrieved', [
        'complaints' => $complaints,
        'total' => $total,
        'page' => $page,
        'limit' => $limit,
        'pages' => ceil($total / $limit)
    ]);
}

function getComplaintById($complaintId, $conn, $userId = null) {
    $complaintId = intval($complaintId);
    $result = $conn->query("SELECT * FROM complaints WHERE id = $complaintId");
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return formatComplaint($row, $conn, $userId);
    }
    
    return null;
}

function formatComplaint($row, $conn, $currentUserId = null) {
    // Get user info
    $userId = intval($row['user_id']);
    $userResult = $conn->query("SELECT id, name FROM users WHERE id = $userId");
    $userName = $userResult && $userResult->num_rows > 0 ? $userResult->fetch_assoc()['name'] : 'Unknown';
    
    // Get timeline
    $complaintId = intval($row['id']);
    $timelineResult = $conn->query("SELECT status, note, created_at FROM complaint_timeline WHERE complaint_id = $complaintId ORDER BY created_at ASC");
    
    $timeline = [];
    while ($timelineRow = $timelineResult->fetch_assoc()) {
        $timeline[] = [
            'status' => $timelineRow['status'],
            'date' => $timelineRow['created_at'],
            'note' => $timelineRow['note']
        ];
    }
    
    // Check if current user upvoted
    $hasUpvoted = false;
    if ($currentUserId) {
        $upvoteResult = $conn->query("SELECT id FROM upvotes WHERE user_id = " . intval($currentUserId) . " AND complaint_id = $complaintId");
        $hasUpvoted = $upvoteResult && $upvoteResult->num_rows > 0;
    }
    
    return [
        'id' => intval($row['id']),
        'userId' => $userId,
        'userName' => $row['is_anonymous'] ? 'Anonymous User' : $userName,
        'title' => $row['title'],
        'description' => $row['description'],
        'category' => $row['category'],
        'priority' => $row['priority'],
        'status' => $row['status'],
        'isAnonymous' => (bool)$row['is_anonymous'],
        'upvotes' => intval($row['upvotes']),
        'hasUpvoted' => $hasUpvoted,
        'date' => $row['created_at'],
        'timeline' => $timeline
    ];
}
?>
