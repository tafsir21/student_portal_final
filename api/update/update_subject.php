<?php
include '../../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get the input data
$input = json_decode(file_get_contents('php://input'), true);
if (json_last_error() !== JSON_ERROR_NONE) {
    $input = $_POST;
}

try {
    // Required fields validation
    $required_fields = ['id', 'subject_name', 'university_id', 'total_seat', 'group_type'];
    foreach ($required_fields as $field) {
        if (empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Field '$field' is required"]);
            exit;
        }
    }

    // Sanitize input data
    $id = intval($input['id']);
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

    // Check if subject exists
    $stmt = $pdo->prepare("SELECT id FROM subjects WHERE id = ?");
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Subject not found']);
        exit;
    }

    // Check if university exists
    $stmt = $pdo->prepare("SELECT id FROM university WHERE id = ?");
    $stmt->execute([$university_id]);
    if (!$stmt->fetch()) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid university selected']);
        exit;
    }

    // Check for duplicate subject name (excluding current subject)
    $stmt = $pdo->prepare("SELECT id FROM subjects WHERE subject_name = ? AND university_id = ? AND id != ?");
    $stmt->execute([$subject_name, $university_id, $id]);
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Subject already exists for this university']);
        exit;
    }

    // Update subject
    $sql = "UPDATE subjects SET 
            subject_name = ?, 
            university_id = ?, 
            total_seat = ?, 
            group_type = ?, 
            duration_years = ?, 
            tuition_fee = ?, 
            min_ssc_gpa = ?, 
            min_hsc_gpa = ?, 
            min_bachelor_cgpa = ?, 
            is_active = ? 
            WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([
        $subject_name,
        $university_id,
        $total_seat,
        $group_type,
        $duration_years,
        $tuition_fee,
        $min_ssc_gpa,
        $min_hsc_gpa,
        $min_bachelor_cgpa,
        $is_active,
        $id
    ]);

    if ($result) {
        // Get updated subject
        $stmt = $pdo->prepare("SELECT s.*, u.university_name FROM subjects s LEFT JOIN university u ON s.university_id = u.id WHERE s.id = ?");
        $stmt->execute([$id]);
        $updated_subject = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'message' => 'Subject updated successfully',
            'data' => $updated_subject
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false, 
            'message' => 'Failed to update subject'
        ]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>