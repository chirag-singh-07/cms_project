<?php
require_once __DIR__ . '/includes/config.php';

$conn = getDatabase();
$method = $_SERVER['REQUEST_METHOD'];
$data = getRequestData();

if ($method === 'POST') {
    handleUpvote($conn, $data);
} else {
    sendResponse(false, 'Invalid request method', null, 405);
}

function handleUpvote($conn, $data) {
    $userId = authenticate($conn);
    
    if (!isset($data['complaintId'])) {
        sendResponse(false, 'Complaint ID is required', null, 400);
    }
    
    $complaintId = intval($data['complaintId']);
    $userId = intval($userId);
    
    // Check if complaint exists
    $complaintResult = $conn->query("SELECT id, upvotes FROM complaints WHERE id = $complaintId");
    if (!$complaintResult || $complaintResult->num_rows === 0) {
        sendResponse(false, 'Complaint not found', null, 404);
    }
    
    $complaint = $complaintResult->fetch_assoc();
    
    // Check if user already upvoted
    $upvoteResult = $conn->query("SELECT id FROM upvotes WHERE user_id = $userId AND complaint_id = $complaintId");
    
    if ($upvoteResult && $upvoteResult->num_rows > 0) {
        // Remove upvote
        $conn->query("DELETE FROM upvotes WHERE user_id = $userId AND complaint_id = $complaintId");
        
        $newUpvotes = intval($complaint['upvotes']) - 1;
        if ($newUpvotes < 0) $newUpvotes = 0;
        
        $conn->query("UPDATE complaints SET upvotes = $newUpvotes WHERE id = $complaintId");
        
        sendResponse(true, 'Upvote removed', [
            'complaintId' => $complaintId,
            'upvotes' => $newUpvotes,
            'hasUpvoted' => false
        ]);
    } else {
        // Add upvote
        $insertResult = $conn->query("INSERT INTO upvotes (user_id, complaint_id) VALUES ($userId, $complaintId)");
        
        if ($insertResult) {
            $newUpvotes = intval($complaint['upvotes']) + 1;
            $conn->query("UPDATE complaints SET upvotes = $newUpvotes WHERE id = $complaintId");
            
            sendResponse(true, 'Upvote added', [
                'complaintId' => $complaintId,
                'upvotes' => $newUpvotes,
                'hasUpvoted' => true
            ]);
        } else {
            sendResponse(false, 'Failed to upvote: ' . $conn->error, null, 500);
        }
    }
}
?>
