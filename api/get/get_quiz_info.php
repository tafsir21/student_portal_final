<?php
error_reporting(E_ALL);
ini_set('display_errors', 0); 

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');


$path = __DIR__;
$config_found = false;
for ($i = 0; $i < 5; $i++) {
    if (file_exists($path . '/config.php')) {
        include $path . '/config.php';
        $config_found = true;
        break;
    }
    $path = dirname($path);
}

if (!$config_found) {
    echo json_encode(['success' => false, 'message' => 'Config file not found']);
    exit;
}

if (!isset($conn) && !isset($pdo)) {
    echo json_encode(['success' => false, 'message' => 'Database connection variable not found']);
    exit;
}

$db = isset($conn) ? $conn : $pdo;


$quiz_id = isset($_GET['quiz_id']) ? intval($_GET['quiz_id']) : 0;

if ($quiz_id < 1) {
    echo json_encode(['success' => false, 'message' => 'Valid quiz ID required. Received: ' . $quiz_id]);
    exit;
}

try {
    // --- QUERY 1: FETCH QUIZ DETAILS ---
    $quizSql = "SELECT q.*, s.subject_name 
                FROM quizzes q
                LEFT JOIN subjects s ON q.subject_id = s.id
                WHERE q.id = ?";
    
    $stmt = $db->prepare($quizSql);
    $stmt->execute([$quiz_id]);
    $quiz = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$quiz) {
        echo json_encode(['success' => false, 'message' => 'Quiz not found in database for ID: ' . $quiz_id]);
        exit;
    }

    // --- QUERY 2: FETCH QUESTIONS ---
    $qusSql = "SELECT * FROM quiz_questions WHERE quiz_id = ? ORDER BY id ASC";
    $stmt2 = $db->prepare($qusSql);
    $stmt2->execute([$quiz_id]);
    $questions = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    // --- QUERY 3: FETCH OPTIONS FOR EACH QUESTION ---
    foreach ($questions as &$qus) {
        // FIX: Your database column is 'quiz_question_id', not 'question_id'
        $optSql = "SELECT * FROM quiz_options WHERE quiz_question_id = ? ORDER BY id ASC";
        $stmt3 = $db->prepare($optSql);
        $stmt3->execute([$qus['id']]);
        $qus['options'] = $stmt3->fetchAll(PDO::FETCH_ASSOC);
    }

    // Success Output
    echo json_encode([
        'success' => true,
        'quiz' => $quiz,
        'questions' => $questions
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>