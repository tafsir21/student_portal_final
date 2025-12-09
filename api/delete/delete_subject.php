<?php
    include '../../config.php';

    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        exit;
    }

    // Get the subject ID from query parameters or input data
    $subject_id = null;

    if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        // For DELETE requests, get ID from query string
        $subject_id = isset($_GET['id']) ? intval($_GET['id']) : null;
    } else {
        // For POST requests (fallback), get ID from input data
        $input = json_decode(file_get_contents('php://input'), true);
        if (json_last_error() === JSON_ERROR_NONE && isset($input['id'])) {
            $subject_id = intval($input['id']);
        } elseif (isset($_POST['id'])) {
            $subject_id = intval($_POST['id']);
        }
    }

    // Validate subject ID
    if (!$subject_id || $subject_id < 1) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Valid subject ID is required']);
        exit;
    }

    try {
        // Check if subject exists
        $stmt = $pdo->prepare("SELECT id, subject_name FROM subjects WHERE id = ?");
        $stmt->execute([$subject_id]);
        $subject = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$subject) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Subject not found']);
            exit;
        }

        // Delete the subject
        $stmt = $pdo->prepare("DELETE FROM subjects WHERE id = ?");
        $result = $stmt->execute([$subject_id]);

        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Subject "' . $subject['subject_name'] . '" deleted successfully',
                'deleted_id' => $subject_id
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false, 
                'message' => 'Failed to delete subject'
            ]);
        }

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false, 
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false, 
            'message' => 'Error: ' . $e->getMessage()
        ]);
    }
?>