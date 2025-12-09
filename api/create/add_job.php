<?php
include '../../config.php';
header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) session_start();
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized or Invalid Method']);
    exit;
}

// Get Input (JSON or Form Data)
$input = json_decode(file_get_contents('php://input'), true);
if (json_last_error() !== JSON_ERROR_NONE) $input = $_POST;

try {
    // 1. Get Company ID
    $stmt = $pdo->prepare("SELECT id FROM company_info WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $company = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$company) {
        echo json_encode(['success' => false, 'message' => 'You must complete your Company Profile first.']);
        exit;
    }

    // 2. Validation
    $required = ['job_title', 'location', 'description', 'deadline'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            echo json_encode(['success' => false, 'message' => "Field '$field' is required"]);
            exit;
        }
    }

    // 3. Insert
    $sql = "INSERT INTO job_postings 
            (company_id, job_title, job_type, location, salary_range, description, skills, vacancy, deadline, is_active)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $company['id'],
        trim($input['job_title']),
        $input['job_type'] ?? 'Full Time',
        trim($input['location']),
        $input['salary_range'] ?? null,
        trim($input['description']),
        $input['skills'] ?? null,
        intval($input['vacancy'] ?? 1),
        $input['deadline'],
        intval($input['is_active'] ?? 1)
    ]);

    echo json_encode(['success' => true, 'message' => 'Job posted successfully']);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>