<?php
include '../../config.php';

header('Content-Type: application/json');

// Session check
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    // 1. Get Company ID for this user
    $stmt = $pdo->prepare("SELECT id FROM company_info WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $company = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$company) {
        echo json_encode(['success' => false, 'message' => 'Company profile not found']);
        exit;
    }

    $company_id = $company['id'];
    $search = $_GET['search'] ?? '';

    // 2. Fetch Jobs
    $sql = "SELECT * FROM job_postings WHERE company_id = ?";
    $params = [$company_id];

    if (!empty($search)) {
        $sql .= " AND (job_title LIKE ? OR location LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    $sql .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'data' => $jobs]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>