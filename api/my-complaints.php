<?php
require_once __DIR__ . '/includes/config.php';

$conn = getDatabase();
$method = $_SERVER['REQUEST_METHOD'];
$data = getRequestData();

if ($method === 'GET') {
    handleGetMyComplaints($conn, $data);
} else {
    sendResponse(false, 'Invalid request method', null, 405);
}

function handleGetMyComplaints($conn, $data) {
    $userId = authenticate($conn);
    $userId = intval($userId);
    
    $page = isset($data['page']) ? intval($data['page']) : 1;
    $limit = 10;
    $offset = ($page - 1) * $limit;
    
    // Get total count
    $countResult = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE user_id = $userId");
    $countRow = $countResult->fetch_assoc();
    $total = $countRow['total'];
    
    // Get user complaints
    $result = $conn->query("SELECT * FROM complaints WHERE user_id = $userId ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
    
    if (!$result) {
        sendResponse(false, 'Query failed: ' . $conn->error, null, 500);
    }
    
    $complaints = [];
    while ($row = $result->fetch_assoc()) {
        $complaint = formatComplaintForUser($row, $conn, $userId);
        $complaints[] = $complaint;
    }
    
    // Get user stats
    $stats = [
        'total' => $total,
        'submitted' => 0,
        'inReview' => 0,
        'actionTaken' => 0,
        'resolved' => 0
    ];
    
    $statsResult = $conn->query("SELECT status, COUNT(*) as count FROM complaints WHERE user_id = $userId GROUP BY status");
    while ($statRow = $statsResult->fetch_assoc()) {
        $status = $statRow['status'];
        $count = intval($statRow['count']);
        
        if ($status === 'Submitted') {
            $stats['submitted'] = $count;
        } elseif ($status === 'In Review') {
            $stats['inReview'] = $count;
        } elseif ($status === 'Action Taken') {
            $stats['actionTaken'] = $count;
        } elseif ($status === 'Resolved') {
            $stats['resolved'] = $count;
        }
    }
    
    sendResponse(true, 'My complaints retrieved', [
        'complaints' => $complaints,
        'stats' => $stats,
        'page' => $page,
        'limit' => $limit,
        'pages' => ceil($total / $limit)
    ]);
}

function formatComplaintForUser($row, $conn, $currentUserId) {
    $complaintId = intval($row['id']);
    
    // Get timeline
    $timelineResult = $conn->query("SELECT status, note, created_at FROM complaint_timeline WHERE complaint_id = $complaintId ORDER BY created_at ASC");
    
    $timeline = [];
    while ($timelineRow = $timelineResult->fetch_assoc()) {
        $timeline[] = [
            'status' => $timelineRow['status'],
            'date' => $timelineRow['created_at'],
            'note' => $timelineRow['note']
        ];
    }
    
    return [
        'id' => intval($row['id']),
        'title' => $row['title'],
        'description' => $row['description'],
        'category' => $row['category'],
        'priority' => $row['priority'],
        'status' => $row['status'],
        'upvotes' => intval($row['upvotes']),
        'date' => $row['created_at'],
        'timeline' => $timeline
    ];
}
?>
