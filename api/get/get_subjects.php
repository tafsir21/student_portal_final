<?php
include '../../config.php';

header('Content-Type: application/json');

try {
    // Get optional filters
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $university_id = isset($_GET['university_id']) ? intval($_GET['university_id']) : null;

    // Base SQL
    $sql = "SELECT s.*, u.university_name 
            FROM subjects s
            LEFT JOIN university u ON s.university_id = u.id
            WHERE 1=1";

    $params = [];
    $conditions = [];

    // Add search filter
    if (!empty($search)) {
        $conditions[] = "(s.subject_name LIKE ? OR u.university_name LIKE ?)";
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    // University filter
    if (!empty($university_id)) {
        $conditions[] = "s.university_id = ?";
        $params[] = $university_id;
    }

    // Combine WHERE conditions
    if (!empty($conditions)) {
        $sql .= " AND " . implode(" AND ", $conditions);
    }

    // Order results
    $sql .= " ORDER BY s.created_at DESC, s.subject_name ASC";

    // Fetch all subjects (No limit)
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format response
    $formatted = array_map(function($s) {
        return [
            'id' => $s['id'],
            'subject_name' => $s['subject_name'],
            'university_id' => $s['university_id'],
            'university_name' => $s['university_name'],
            'total_seat' => $s['total_seat'],
            'group_type' => $s['group_type'],
            'duration_years' => $s['duration_years'],
            'tuition_fee' => $s['tuition_fee'],
            'min_ssc_gpa' => $s['min_ssc_gpa'],
            'min_hsc_gpa' => $s['min_hsc_gpa'],
            'min_bachelor_cgpa' => $s['min_bachelor_cgpa'],
            'is_active' => $s['is_active'] ?? 1,
            'created_at' => $s['created_at']
        ];
    }, $subjects);

    echo json_encode([
        'success' => true,
        'data' => $formatted,
        'total' => count($formatted),
        'search' => $search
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
