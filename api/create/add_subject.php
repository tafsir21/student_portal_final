<?php
include '../../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get the raw POST data
$input = json_decode(file_get_contents('php://input'), true);

// If JSON input is not available, use form data
if (json_last_error() !== JSON_ERROR_NONE) {
    $input = $_POST;
}

try {
    // Required fields validation
    $required_fields = ['subject_name', 'university_id', 'total_seat', 'group_type'];
    foreach ($required_fields as $field) {
        if (empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Field '$field' is required"]);
            exit;
        }
    }

    // Sanitize input data
    $subject_name = trim($input['subject_name']);
    $university_id = intval($input['university_id']);
    $total_seat = intval($input['total_seat']);
    $group_type = trim($input['group_type']);
    $duration_years = isset($input['duration_years']) ? intval($input['duration_years']) : 4;
    $tuition_fee = isset($input['tuition_fee']) ? floatval($input['tuition_fee']) : null;
    $min_ssc_gpa = isset($input['min_ssc_gpa']) ? floatval($input['min_ssc_gpa']) : null;
    $min_hsc_gpa = isset($input['min_hsc_gpa']) ? floatval($input['min_hsc_gpa']) : null;
    $min_bachelor_cgpa = isset($input['min_bachelor_cgpa']) ? floatval($input['min_bachelor_cgpa']) : null;
    $is_active = isset($input['is_active']) ? intval($input['is_active']) : 1;

    // Validate numeric ranges
    if ($total_seat < 1) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Total seat must be at least 1']);
        exit;
    }

    if ($duration_years < 1 || $duration_years > 6) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Duration must be between 1 and 6 years']);
        exit;
    }

    if ($min_ssc_gpa !== null && ($min_ssc_gpa < 0 || $min_ssc_gpa > 5)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'SSC GPA must be between 0 and 5']);
        exit;
    }

    if ($min_hsc_gpa !== null && ($min_hsc_gpa < 0 || $min_hsc_gpa > 5)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'HSC GPA must be between 0 and 5']);
        exit;
    }

    if ($min_bachelor_cgpa !== null && ($min_bachelor_cgpa < 0 || $min_bachelor_cgpa > 4)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Bachelor CGPA must be between 0 and 4']);
        exit;
    }

    // Check if university exists (removed is_active check)
    $stmt = $pdo->prepare("SELECT id FROM university WHERE id = ?");
    $stmt->execute([$university_id]);
    if (!$stmt->fetch()) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid university selected']);
        exit;
    }

    // Check if subject already exists for this university
    $stmt = $pdo->prepare("SELECT id FROM subjects WHERE subject_name = ? AND university_id = ?");
    $stmt->execute([$subject_name, $university_id]);
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Subject already exists for this university']);
        exit;
    }

    // Insert new subject
    $sql = "INSERT INTO subjects (subject_name, university_id, total_seat, group_type, duration_years, tuition_fee, min_ssc_gpa, min_hsc_gpa, min_bachelor_cgpa, is_active) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $subject_name,
        $university_id,
        $total_seat,
        $group_type,
        $duration_years,
        $tuition_fee,
        $min_ssc_gpa,
        $min_hsc_gpa,
        $min_bachelor_cgpa,
        $is_active
    ]);

    $subject_id = $pdo->lastInsertId();

    // Get the created subject with university name
    $stmt = $pdo->prepare("
        SELECT s.*, u.university_name 
        FROM subjects s 
        LEFT JOIN university u ON s.university_id = u.id 
        WHERE s.id = ?
    ");
    $stmt->execute([$subject_id]);
    $created_subject = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'message' => 'Subject created successfully',
        'data' => $created_subject
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>