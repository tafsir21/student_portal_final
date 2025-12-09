<?php
    include '../../config.php';

    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    if (!isset($input['id']) || empty($input['id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'University ID is required']);
        exit;
    }

    $university_id = intval($input['id']);

    try {
        $sql = "DELETE FROM university WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([$university_id]);

        if ($stmt->rowCount() > 0) {
            echo json_encode([
                'success' => true, 
                'message' => 'University deleted successfully'
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                'success' => false, 
                'message' => 'University not found or already deleted'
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