<?php
require_once __DIR__ . '/../includes/config.php';

$conn = getDatabase();
$method = $_SERVER['REQUEST_METHOD'];
$data = getRequestData();

if ($method === 'GET') {
    handleGetOverview($conn, $data);
} else {
    sendResponse(false, 'Invalid request method', null, 405);
}

function handleGetOverview($conn, $data) {
    $userId = authenticate($conn);
    
    // Get user role
    $userResult = $conn->query("SELECT role FROM users WHERE id = " . intval($userId));
    $user = $userResult->fetch_assoc();
    
    requireAdmin($user['role']);
    
    // Get overall statistics
    $statsResult = $conn->query("
        SELECT 
            (SELECT COUNT(*) FROM complaints) as totalComplaints,
            (SELECT COUNT(*) FROM complaints WHERE status = 'Submitted') as submitted,
            (SELECT COUNT(*) FROM complaints WHERE status = 'In Review') as inReview,
            (SELECT COUNT(*) FROM complaints WHERE status = 'Action Taken') as actionTaken,
            (SELECT COUNT(*) FROM complaints WHERE status = 'Resolved') as resolved,
            (SELECT COUNT(*) FROM users) as totalUsers,
            (SELECT COUNT(*) FROM users WHERE role = 'student') as students,
            (SELECT COUNT(*) FROM users WHERE role = 'teacher') as teachers,
            (SELECT COUNT(*) FROM departments) as departments,
            (SELECT COUNT(DISTINCT category) FROM complaints) as categories
    ");
    
    $stats = $statsResult->fetch_assoc();
    
    // Get recent complaints (last 10)
    $recentResult = $conn->query("
        SELECT c.id, c.title, c.status, c.priority, c.upvotes, c.created_at, u.name
        FROM complaints c
        LEFT JOIN users u ON c.user_id = u.id
        ORDER BY c.created_at DESC LIMIT 10
    ");
    
    $recentComplaints = [];
    while ($row = $recentResult->fetch_assoc()) {
        $recentComplaints[] = [
            'id' => intval($row['id']),
            'title' => $row['title'],
            'userName' => $row['name'],
            'status' => $row['status'],
            'priority' => $row['priority'],
            'upvotes' => intval($row['upvotes']),
            'date' => $row['created_at']
        ];
    }
    
    // Get category breakdown
    $categoryResult = $conn->query("
        SELECT category, COUNT(*) as count 
        FROM complaints 
        GROUP BY category 
        ORDER BY count DESC
    ");
    
    $categories = [];
    while ($row = $categoryResult->fetch_assoc()) {
        $categories[] = [
            'category' => $row['category'],
            'count' => intval($row['count'])
        ];
    }
    
    sendResponse(true, 'Admin overview retrieved', [
        'stats' => [
            'totalComplaints' => intval($stats['totalComplaints']),
            'submitted' => intval($stats['submitted']),
            'inReview' => intval($stats['inReview']),
            'actionTaken' => intval($stats['actionTaken']),
            'resolved' => intval($stats['resolved']),
            'totalUsers' => intval($stats['totalUsers']),
            'students' => intval($stats['students']),
            'teachers' => intval($stats['teachers']),
            'departments' => intval($stats['departments']),
            'categories' => intval($stats['categories'])
        ],
        'recentComplaints' => $recentComplaints,
        'categoryBreakdown' => $categories
    ]);
}
?>
