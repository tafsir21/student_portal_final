<?php
include '../../config.php';

header('Content-Type: application/json');

// Get subject ID from query parameters
$subject_id = isset($_GET['id']) ? intval($_GET['id']) : null;

if (!$subject_id || $subject_id < 1) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Valid subject ID is required']);
    exit;
}

try {
    // Get subject with university name
    $sql = "SELECT s.*, u.university_name 
            FROM subjects s 
            LEFT JOIN university u ON s.university_id = u.id 
            WHERE s.id = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$subject_id]);
    $subject = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$subject) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Subject not found']);
        exit;
    }

    // Format response
    $formattedSubject = [
        'id' => $subject['id'],
        'subject_name' => $subject['subject_name'],
        'university_id' => $subject['university_id'],
        'university_name' => $subject['university_name'],
        'total_seat' => $subject['total_seat'],
        'group_type' => $subject['group_type'],
        'duration_years' => $subject['duration_years'],
        'tuition_fee' => $subject['tuition_fee'],
        'min_ssc_gpa' => $subject['min_ssc_gpa'],
        'min_hsc_gpa' => $subject['min_hsc_gpa'],
        'min_bachelor_cgpa' => $subject['min_bachelor_cgpa'],
        'is_active' => $subject['is_active']
    ];

    echo json_encode([
        'success' => true,
        'data' => $formattedSubject
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>