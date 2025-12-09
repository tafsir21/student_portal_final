<?php
    include '../../config.php';
    header('Content-Type: application/json');

    try {
        $search = isset($_GET['q']) ? trim($_GET['q']) : '';

        // Join with subjects to get the Subject Name
        $sql = "SELECT quizzes.*, subjects.subject_name 
                FROM quizzes 
                JOIN subjects ON quizzes.subject_id = subjects.id";

        if (!empty($search)) {
            $sql .= " WHERE quizzes.name LIKE :search 
                      OR subjects.subject_name LIKE :search";
            $sql .= " ORDER BY quizzes.created_at DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['search' => '%' . $search . '%']);
        } else {
            $sql .= " ORDER BY quizzes.created_at DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
        }

        $quizzes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'data' => $quizzes
        ]);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
?>