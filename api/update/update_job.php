<?php
include '../../config.php';
header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) session_start();
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (json_last_error() !== JSON_ERROR_NONE) $input = $_POST;

if (empty($input['id'])) {
    echo json_encode(['success' => false, 'message' => 'Job ID required']);
    exit;
}

try {
    // 1. Verify Ownership (Security Check)
    // Ensure the job belongs to the company owned by the current user
    $checkParams = [$input['id'], $user_id];
    $checkSql = "SELECT j.id FROM job_postings j 
                 JOIN company_info c ON j.company_id = c.id 
                 WHERE j.id = ? AND c.user_id = ?";
    
    $stmt = $pdo->prepare($checkSql);
    $stmt->execute($checkParams);
    
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Job not found or access denied']);
        exit;
    }

    // 2. Update
    $sql = "UPDATE job_postings SET 
            job_title = ?, 
            job_type = ?, 
            location = ?, 
            salary_range = ?, 
            description = ?, 
            skills = ?, 
            vacancy = ?, 
            deadline = ?, 
            is_active = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([
        trim($input['job_title']),
        $input['job_type'],
        trim($input['location']),
        $input['salary_range'],
        trim($input['description']),
        $input['skills'],
        intval($input['vacancy']),
        $input['deadline'],
        intval($input['is_active']),
        $input['id']
    ]);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Job updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed']);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>