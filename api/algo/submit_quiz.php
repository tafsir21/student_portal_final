<?php
// Prevent PHP notices from breaking JSON output
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);

include '../../config.php';
header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) { session_start(); }
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$quiz_id = $input['quiz_id'];
$answers = $input['answers'];
$time_taken = $input['time_taken'] ?? 0;

try {
    $pdo->beginTransaction();

    // 1. Calculate Score
    $score = 0;
    $stmt = $pdo->prepare("SELECT q.id as q_id, q.point_per_question, o.id as opt_id 
                           FROM quiz_questions q 
                           JOIN quiz_options o ON q.id = o.quiz_question_id 
                           WHERE q.quiz_id = ? AND o.is_correct = 1");
    $stmt->execute([$quiz_id]);
    $correct_map = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $key_sheet = [];
    foreach($correct_map as $row) {
        $key_sheet[$row['q_id']] = ['opt' => $row['opt_id'], 'points' => $row['point_per_question']];
    }

    foreach ($answers as $q_id => $selected_opt_id) {
        if (isset($key_sheet[$q_id]) && $key_sheet[$q_id]['opt'] == $selected_opt_id) {
            $score += $key_sheet[$q_id]['points'];
        }
    }

    // 2. Insert Result
    // (We simply insert a new record for every attempt)
    $insertStmt = $pdo->prepare("INSERT INTO quiz_results (user_id, quiz_id, score, time_taken_seconds) VALUES (?, ?, ?, ?)");
    $insertStmt->execute([$user_id, $quiz_id, $score, $time_taken]);
    $result_id = $pdo->lastInsertId(); // <--- GET THE ID HERE

    // 3. Insert Detailed Answers
    $ans_stmt = $pdo->prepare("INSERT INTO quiz_answers (result_id, quiz_question_id, selected_option_id) VALUES (?, ?, ?)");
    foreach ($answers as $q_id => $selected_opt_id) {
        $ans_stmt->execute([$result_id, $q_id, $selected_opt_id]);
    }

    $pdo->commit();

    // 4. Return Success AND the Result ID
    echo json_encode([
        'success' => true, 
        'result_id' => $result_id 
    ]);

} catch (Exception $e) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>