<?php
    include '../../config.php';

    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        exit;
    }

    // Get POST data
    $university_name = trim($_POST['university_name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $website = trim($_POST['website'] ?? '');

    // Simple validation
    $errors = [];

    if (empty($university_name)) {
        $errors[] = "University name is required";
    }

    if (strlen($university_name) > 255) {
        $errors[] = "University name is too long";
    }

    if (!empty($website) && !filter_var($website, FILTER_VALIDATE_URL)) {
        $errors[] = "Invalid website URL";
    }

    // If validation errors
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => $errors[0]]);
        exit;
    }

    try {
        // Prepare SQL query
        $sql = "INSERT INTO university (university_name, location, website) 
                VALUES (?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        
        // Execute query
        $stmt->execute([
            $university_name,
            $location,
            $website,
        ]);

        // Success response
        echo json_encode([
            'success' => true, 
            'message' => 'University added successfully',
            'id' => $pdo->lastInsertId()
        ]);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
?>