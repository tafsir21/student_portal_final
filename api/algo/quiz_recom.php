<?php
include '../../config.php';
header("Content-Type: application/json");

if (!isset($pdo)) {
    echo json_encode(["success" => false, "message" => "Database connection failed."]);
    exit;
}

// 1. GET PARAMETERS
$user_id = $_GET['user_id'] ?? null;
$search = $_GET['search'] ?? '';
$subject_filter = $_GET['subject'] ?? ''; // Filter by specific subject name
$time_filter = $_GET['has_time_limit'] ?? ''; // '1' or '0'

// 2. BUILD QUERY (Quizzes + Subject Info)
$query = "SELECT quizzes.*, 
                 subjects.subject_name, 
                 subjects.group_type,
                 (SELECT COUNT(*) FROM quiz_questions WHERE quiz_questions.quiz_id = quizzes.id) as question_count
          FROM quizzes
          INNER JOIN subjects ON quizzes.subject_id = subjects.id
          WHERE 1=1";

$params = [];

// Apply Search
if (!empty($search)) {
    $query .= " AND (quizzes.name LIKE ? OR subjects.subject_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Apply Subject Filter
if (!empty($subject_filter)) {
    $query .= " AND subjects.subject_name LIKE ?";
    $params[] = "%$subject_filter%";
}

// Apply Time Limit Filter
if ($time_filter !== '') {
    $query .= " AND quizzes.has_time_limit = ?";
    $params[] = $time_filter;
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$all_quizzes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. RECOMMENDATION LOGIC
$recommended = [];
$preferred_subject = "";

if ($user_id) {
    // Fetch User's Preferred Subject
    $user_q = $pdo->prepare("SELECT preferred_subject FROM student_info WHERE user_id = ? LIMIT 1");
    $user_q->execute([$user_id]);
    $user_info = $user_q->fetch(PDO::FETCH_ASSOC);
    
    if ($user_info && !empty($user_info['preferred_subject'])) {
        $preferred_subject = strtolower(trim($user_info['preferred_subject']));
    }

    // Filter Logic
    foreach ($all_quizzes as $quiz) {
        $is_match = false;
        
        // Match 1: If quiz subject name contains user's preferred subject
        if (!empty($preferred_subject) && strpos(strtolower($quiz['subject_name']), $preferred_subject) !== false) {
            $is_match = true;
        }

        if ($is_match) {
            $recommended[] = $quiz;
        }
    }
}

echo json_encode([
    "success" => true,
    "data" => [
        "all" => $all_quizzes,
        "recommended" => $recommended,
        "user_preference" => $preferred_subject
    ]
]);
?>