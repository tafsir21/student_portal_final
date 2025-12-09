<?php
include '../../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

// Validate required fields
if (!isset($input['id']) || empty($input['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'University ID is required']);
    exit;
}

if (!isset($input['university_name']) || empty(trim($input['university_name']))) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'University name is required']);
    exit;
}

$id = intval($input['id']);
$university_name = trim($input['university_name']);
$location = trim($input['location'] ?? '');
$website = trim($input['website'] ?? '');

// Simple validation
$errors = [];

if (strlen($university_name) > 255) {
    $errors[] = "University name is too long";
}

if (!empty($website) && !filter_var($website, FILTER_VALIDATE_URL)) {
    $errors[] = "Invalid website URL";
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $errors[0]]);
    exit;
}

try {
    // Prepare SQL query - FIXED SYNTAX
    $sql = "UPDATE university SET 
            university_name = ?, 
            location = ?, 
            website = ? 
            WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    
    // Execute query
    $stmt->execute([
        $university_name,
        $location,
        $website,
        $id
    ]);

    // Check if any row was affected
    if ($stmt->rowCount() > 0) {
        echo json_encode([
            'success' => true, 
            'message' => 'University updated successfully'
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false, 
            'message' => 'University not found or no changes made'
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