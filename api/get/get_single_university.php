<?php
    include '../../config.php';

    header('Content-Type: application/json');

    if (!isset($_GET['id']) || empty($_GET['id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'University ID is required']);
        exit;
    }

    $university_id = intval($_GET['id']);

    try {
        // Prepare SQL query
        $sql = "SELECT * FROM university WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$university_id]);
        
        $university = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($university) {
            echo json_encode([
                'success' => true,
                'data' => $university
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                'success' => false, 
                'message' => 'University not found'
            ]);
        }

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false, 
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
?>