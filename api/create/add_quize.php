<?php
include '../../config.php';
header("Content-Type: application/json");

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

// Convert POST (FormData) to PHP array
$data = $_POST;

// Basic validation
if (empty($data['quiz_name']) || empty($data['subject_id']) || empty($data['point_per_qus'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$quiz_name    = trim($data['quiz_name']);
$subject_id   = intval($data['subject_id']);
$has_time     = intval($data['has_time_limit']);
$duration     = $has_time ? intval($data['duration']) : null;
$point_global = intval($data['point_per_qus']);

$questions = $data['questions'] ?? [];

if (empty($questions)) {
    echo json_encode(['success' => false, 'message' => 'At least one question required']);
    exit;
}

try {
    $pdo->beginTransaction();

    /** ---------------------------------------
     * Insert into quizzes
     * ---------------------------------------- */
    $stmt = $pdo->prepare("
        INSERT INTO quizzes (subject_id, name, has_time_limit, time_limit_minutes)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$subject_id, $quiz_name, $has_time, $duration]);

    $quiz_id = $pdo->lastInsertId();

    /** ---------------------------------------
     * Insert Questions and Options
     * ---------------------------------------- */
    foreach ($questions as $q) {
        $question_text = trim($q['text'] ?? '');

        if ($question_text == '') continue;

        // Insert question
        $stmtQ = $pdo->prepare("
            INSERT INTO quiz_questions (quiz_id, question, point_per_question)
            VALUES (?, ?, ?)
        ");
        $stmtQ->execute([$quiz_id, $question_text, $point_global]);

        $question_id = $pdo->lastInsertId();

        // Insert options
        $options = $q['options'] ?? [];
        $correct = $q['correct'] ?? [];

        // FIX: convert string → array
        if (!is_array($correct)) {
            $correct = [$correct];
        }

        foreach ($options as $i => $optText) {
            $isCorrect = in_array($i, $correct) ? 1 : 0;

            $stmtO = $pdo->prepare("
                INSERT INTO quiz_options (quiz_question_id, option_text, is_correct)
                VALUES (?, ?, ?)
            ");
            $stmtO->execute([$question_id, trim($optText), $isCorrect]);
        }

    }

    $pdo->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Quiz created successfully',
        'quiz_id' => $quiz_id
    ]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
