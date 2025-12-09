<?php
include '../../config.php';
header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) session_start();
$user_id = $_SESSION['user_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get ID
$job_id = null;
$input = json_decode(file_get_contents('php://input'), true);
if (isset($_GET['id'])) $job_id = $_GET['id'];
elseif (isset($input['id'])) $job_id = $input['id'];

if (!$job_id || !$user_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid Request']);
    exit;
}

try {
    // 1. Verify Ownership (Crucial: Don't let User A delete User B's job)
    $stmt = $pdo->prepare("
        SELECT j.id 
        FROM job_postings j
        JOIN company_info c ON j.company_id = c.id
        WHERE j.id = ? AND c.user_id = ?
    ");
    $stmt->execute([$job_id, $user_id]);

    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Job not found or permission denied']);
        exit;
    }

    // 2. Delete (Hard Delete as requested)
    $delStmt = $pdo->prepare("DELETE FROM job_postings WHERE id = ?");
    if ($delStmt->execute([$job_id])) {
        echo json_encode(['success' => true, 'message' => 'Job deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete job']);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>