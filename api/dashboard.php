<?php
require_once __DIR__ . '/includes/config.php';

$conn = getDatabase();
$method = $_SERVER['REQUEST_METHOD'];
$data = getRequestData();

if ($method === 'GET') {
    handleGetDashboard($conn, $data);
} else {
    sendResponse(false, 'Invalid request method', null, 405);
}

function handleGetDashboard($conn, $data) {
    $userId = authenticate($conn);
    $userId = intval($userId);
    
    // Get current user info
    $userResult = $conn->query("SELECT id, name, email, role, department FROM users WHERE id = $userId");
    if (!$userResult || $userResult->num_rows === 0) {
        sendResponse(false, 'User not found', null, 404);
    }
    
    $user = $userResult->fetch_assoc();
    
    // Get user's complaint stats
    $statsResult = $conn->query("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'Submitted' THEN 1 ELSE 0 END) as submitted,
            SUM(CASE WHEN status = 'In Review' THEN 1 ELSE 0 END) as inReview,
            SUM(CASE WHEN status = 'Action Taken' THEN 1 ELSE 0 END) as actionTaken,
            SUM(CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END) as resolved,
            SUM(upvotes) as totalUpvotes
        FROM complaints WHERE user_id = $userId
    ");
    
    $statsRow = $statsResult->fetch_assoc();
    
    $stats = [
        'total' => intval($statsRow['total']) ?? 0,
        'submitted' => intval($statsRow['submitted']) ?? 0,
        'inReview' => intval($statsRow['inReview']) ?? 0,
        'actionTaken' => intval($statsRow['actionTaken']) ?? 0,
        'resolved' => intval($statsRow['resolved']) ?? 0,
        'totalUpvotes' => intval($statsRow['totalUpvotes']) ?? 0
    ];
    
    // Get recent complaints (limit 5)
    $recentResult = $conn->query("
        SELECT id, title, status, priority, created_at FROM complaints 
        WHERE user_id = $userId 
        ORDER BY created_at DESC LIMIT 5
    ");
    
    $recentComplaints = [];
    while ($row = $recentResult->fetch_assoc()) {
        $recentComplaints[] = [
            'id' => intval($row['id']),
            'title' => $row['title'],
            'status' => $row['status'],
            'priority' => $row['priority'],
            'date' => $row['created_at']
        ];
    }
    
    // Get all departments
    $deptResult = $conn->query("SELECT id, name FROM departments ORDER BY name ASC");
    $departments = [];
    while ($row = $deptResult->fetch_assoc()) {
        $departments[] = [
            'id' => intval($row['id']),
            'name' => $row['name']
        ];
    }
    
    sendResponse(true, 'Dashboard data retrieved', [
        'user' => $user,
        'stats' => $stats,
        'recentComplaints' => $recentComplaints,
        'departments' => $departments
    ]);
}
?>
