<?php
    // Adjust path to your config file
    include '../../config.php';

    header('Content-Type: application/json');

    // Allow DELETE or POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        exit;
    }

    $quiz_id = null;

    // 1. Get ID from Input
    if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        $quiz_id = isset($_GET['id']) ? intval($_GET['id']) : null;
    } else {
        $input = json_decode(file_get_contents('php://input'), true);
        $quiz_id = $input['id'] ?? (isset($_POST['id']) ? $_POST['id'] : null);
    }

    if (!$quiz_id) {
        echo json_encode(['success' => false, 'message' => 'Quiz ID is required']);
        exit;
    }

    try {
        // Start Transaction to ensure all related data is deleted, or none of it is.
        $pdo->beginTransaction();

        // 1. Delete Student Answers linked to this quiz's questions
        // We join with quiz_questions to find answers belonging to this quiz
        $stmt = $pdo->prepare("
            DELETE qa FROM quiz_answers qa 
            INNER JOIN quiz_questions qq ON qa.quiz_question_id = qq.id 
            WHERE qq.quiz_id = ?
        ");
        $stmt->execute([$quiz_id]);

        // 2. Delete Quiz Results (Student attempts)
        $stmt = $pdo->prepare("DELETE FROM quiz_results WHERE quiz_id = ?");
        $stmt->execute([$quiz_id]);

        // 3. Delete Options linked to questions of this quiz
        $stmt = $pdo->prepare("
            DELETE qo FROM quiz_options qo 
            INNER JOIN quiz_questions qq ON qo.quiz_question_id = qq.id 
            WHERE qq.quiz_id = ?
        ");
        $stmt->execute([$quiz_id]);

        // 4. Delete Questions
        $stmt = $pdo->prepare("DELETE FROM quiz_questions WHERE quiz_id = ?");
        $stmt->execute([$quiz_id]);

        // 5. Finally, Delete the Quiz itself
        $stmt = $pdo->prepare("DELETE FROM quizzes WHERE id = ?");
        $stmt->execute([$quiz_id]);

        // Commit the changes
        $pdo->commit();

        echo json_encode(['success' => true, 'message' => 'Quiz and all related data deleted successfully']);

    } catch (Exception $e) {
        // If anything fails, roll back changes
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database Error: ' . $e->getMessage()]);
    }
?>