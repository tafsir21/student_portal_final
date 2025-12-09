<?php
include '../../config.php';

header('Content-Type: application/json');

try {
    // Fetch quizzes with subject name
    $sql = "SELECT 
    q.id as quiz_id,        /* ALIAS THIS AS quiz_id TO BE SAFE */
    q.id,                   /* Keep this for standard 'id' usage */
    q.name as quiz_name,
    q.has_time_limit as time_limit_enabled,
    q.time_limit_minutes,
    s.subject_name,
    (SELECT COUNT(*) FROM quiz_questions WHERE quiz_id = q.id) as total_questions
FROM quizzes q
LEFT JOIN subjects s ON q.subject_id = s.id
ORDER BY q.id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $quizzes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $quizzes
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
