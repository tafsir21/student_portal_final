<?php 
    include '../config.php';
    include '../route.php';

    auth_check($page_url);
    
    $result_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if($result_id === 0) {
        header("Location: quiz_view.php");
        exit;
    }

    // 1. Fetch Result & Calculate Total Possible Points
    // FIX: Replaced COUNT(*) with SUM(point_per_question)
    $stmt = $pdo->prepare("
        SELECT r.*, q.name as quiz_name, q.id as quiz_id,
               (SELECT SUM(point_per_question) FROM quiz_questions WHERE quiz_id = q.id) as total_possible_points
        FROM quiz_results r
        JOIN quizzes q ON r.quiz_id = q.id
        WHERE r.id = ? AND r.user_id = ?
    ");
    $stmt->execute([$result_id, $_SESSION['user_id']]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$result) die("Result not found.");

    // 2. Fetch Detailed Answers
    $review_stmt = $pdo->prepare("
        SELECT qa.selected_option_id, q.question, u_opt.option_text as user_answer, 
               u_opt.is_correct as user_is_correct, c_opt.option_text as correct_answer
        FROM quiz_answers qa
        JOIN quiz_questions q ON qa.quiz_question_id = q.id
        LEFT JOIN quiz_options u_opt ON qa.selected_option_id = u_opt.id
        LEFT JOIN quiz_options c_opt ON q.id = c_opt.quiz_question_id AND c_opt.is_correct = 1
        WHERE qa.result_id = ?
    ");
    $review_stmt->execute([$result_id]);
    $review_data = $review_stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. CORRECT PERCENTAGE CALCULATION
    // Formula: (User Score / Total Possible Points) * 100
    $total_points = $result['total_possible_points'];
    $user_score = $result['score'];

    $percentage = ($total_points > 0) 
        ? round(($user_score / $total_points) * 100) 
        : 0;

    $color = $percentage >= 80 ? 'success' : ($percentage >= 50 ? 'warning' : 'danger');
    $msg = $percentage >= 80 ? 'Excellent!' : ($percentage >= 50 ? 'Good Job!' : 'Keep Practicing');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Result | StudentPortal</title>
    <?php include ROOT_PATH . "file/css_file.php"; ?>
    <style>
        .score-circle {
            width: 150px; height: 150px; border-radius: 50%;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            margin: 0 auto; border: 8px solid;
        }
        .bg-soft-success { background: #d1e7dd; border-color: #198754; color: #198754; }
        .bg-soft-warning { background: #fff3cd; border-color: #ffc107; color: #856404; }
        .bg-soft-danger { background: #f8d7da; border-color: #dc3545; color: #842029; }
    </style>
</head>
<body class="bg-light">
    <?php include ROOT_PATH . "comp/Navbar.php"; ?>

    <div class="page-body">
    <div class="container py-5">
        <div class="row justify-content-center">
            
            <div class="col-md-8 text-center mb-5">
                <div class="card shadow border-0 p-5">
                    <h4 class="text-muted mb-4"><?= htmlspecialchars($result['quiz_name']) ?></h4>
                    
                    <div class="score-circle bg-soft-<?= $color ?> mb-4">
                        <h1 class="fw-bold mb-0"><?= $percentage ?>%</h1>
                        <small>Score</small>
                    </div>

                    <h3 class="fw-bold mb-2"><?= $msg ?></h3>
                    <p class="text-muted">You scored <?= $user_score ?> out of <?= $total_points ?> points</p>
                    
                    <div class="mt-4">
                        <a href="attempt_quiz.php?quiz_id=<?= $result['quiz_id'] ?>" class="btn btn-primary">Retake Quiz</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <h5 class="fw-bold mb-3">Detailed Review</h5>
                <?php foreach($review_data as $i => $qa): ?>
                    <div class="card mb-3 shadow-sm border-0 border-start border-5 border-<?= $qa['user_is_correct'] ? 'success' : 'danger' ?>">
                        <div class="card-body">
                            <h6 class="fw-bold">Q<?= $i+1 ?>. <?= htmlspecialchars($qa['question']) ?></h6>
                            <div class="row mt-3 small">
                                <div class="col-md-6">
                                    <span class="text-muted">Your Answer:</span><br>
                                    <span class="fw-bold text-<?= $qa['user_is_correct'] ? 'success' : 'danger' ?>">
                                        <?= htmlspecialchars($qa['user_answer']) ?>
                                    </span>
                                </div>
                                <?php if(!$qa['user_is_correct']): ?>
                                <div class="col-md-6">
                                    <span class="text-muted">Correct Answer:</span><br>
                                    <span class="fw-bold text-success">
                                        <?= htmlspecialchars($qa['correct_answer']) ?>
                                    </span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
    </div>
</body>
</html>