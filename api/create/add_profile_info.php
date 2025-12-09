<?php
include '../../config.php';
include '../../route.php';

header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}


// Check if user is logged in
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$user_id = $_SESSION['user_id'];
$account_type = $_SESSION['account_type'] ?? '';

// Get POST data
$input = $_POST;

try {
    if ($account_type === 'student') {
        // Validate student required fields
        if (empty($input['ssc_gpa']) || empty($input['hsc_gpa'])) {
            echo json_encode(['success' => false, 'message' => 'Failed to update. Please fill your form carefully']);
            exit;
        }
        
        // Prepare student SQL
        $sql = "INSERT INTO student_info (user_id, ssc_gpa, hsc_gpa, bachelor_cgpa, masters_cgpa, preferred_location, preferred_subject) 
                VALUES (?, ?, ?, ?, ?, ?, ?) 
                ON DUPLICATE KEY UPDATE 
                ssc_gpa = VALUES(ssc_gpa), 
                hsc_gpa = VALUES(hsc_gpa), 
                bachelor_cgpa = VALUES(bachelor_cgpa), 
                masters_cgpa = VALUES(masters_cgpa), 
                preferred_location = VALUES(preferred_location), 
                preferred_subject = VALUES(preferred_subject)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $user_id,
            $input['ssc_gpa'],
            $input['hsc_gpa'],
            $input['bachelor_cgpa'] ?? null,
            $input['masters_cgpa'] ?? null,
            $input['preferred_location'] ?? null,
            $input['preferred_subject'] ?? null
        ]);
        
    } elseif ($account_type === 'company') {
        // Validate company required fields
        if (empty($input['company_name'])) {
            echo json_encode(['success' => false, 'message' => 'Failed to update. Please fill your form carefully']);
            exit;
        }
        
        // Prepare company SQL
        $sql = "INSERT INTO company_info (user_id, company_name, industry, website, description, address, phone) 
                VALUES (?, ?, ?, ?, ?, ?, ?) 
                ON DUPLICATE KEY UPDATE 
                company_name = VALUES(company_name), 
                industry = VALUES(industry), 
                website = VALUES(website), 
                description = VALUES(description), 
                address = VALUES(address), 
                phone = VALUES(phone)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $user_id,
            $input['company_name'],
            $input['industry'] ?? null,
            $input['website'] ?? null,
            $input['description'] ?? null,
            $input['address'] ?? null,
            $input['phone'] ?? null
        ]);
        
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid account type']);
        exit;
    }
    
    // Update user profile complete status
    $update_user = $pdo->prepare("UPDATE users SET profile_complete = 1 WHERE id = ?");
    $update_user->execute([$user_id]);
    
    echo json_encode(['success' => true, 'message' => 'Update success']);
    // header("Location:" . $page_url . "/profile/index.php?user_id=" . $user_id);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e]);
}
?>