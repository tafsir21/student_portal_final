<?php
    include '../../config.php';

    header('Content-Type: application/json');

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
                echo json_encode(['success' => false, 'message' => 'Failed to update. Please fill required fields carefully']);
                exit;
            }
            
            // Check if student info exists
            $check_sql = "SELECT id FROM student_info WHERE user_id = ?";
            $check_stmt = $pdo->prepare($check_sql);
            $check_stmt->execute([$user_id]);
            $student_exists = $check_stmt->fetch();
            
            if ($student_exists) {
                // Update existing student info
                $sql = "UPDATE student_info SET 
                        ssc_gpa = ?, 
                        hsc_gpa = ?, 
                        bachelor_cgpa = ?, 
                        masters_cgpa = ?, 
                        preferred_location = ?, 
                        preferred_subject = ? 
                        WHERE user_id = ?";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $input['ssc_gpa'],
                    $input['hsc_gpa'],
                    $input['bachelor_cgpa'] ?? null,
                    $input['masters_cgpa'] ?? null,
                    $input['preferred_location'] ?? null,
                    $input['preferred_subject'] ?? null,
                    $user_id
                ]);
            } else {
                // Insert new student info
                $sql = "INSERT INTO student_info (user_id, ssc_gpa, hsc_gpa, bachelor_cgpa, masters_cgpa, preferred_location, preferred_subject) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                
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
            }
            
        } elseif ($account_type === 'company') {
            // Validate company required fields
            if (empty($input['company_name'])) {
                echo json_encode(['success' => false, 'message' => 'Failed to update. Please fill company name']);
                exit;
            }
            
            // Check if company info exists
            $check_sql = "SELECT id FROM company_info WHERE user_id = ?";
            $check_stmt = $pdo->prepare($check_sql);
            $check_stmt->execute([$user_id]);
            $company_exists = $check_stmt->fetch();
            
            if ($company_exists) {
                // Update existing company info
                $sql = "UPDATE company_info SET 
                        company_name = ?, 
                        industry = ?, 
                        website = ?, 
                        description = ?, 
                        address = ?, 
                        phone = ? 
                        WHERE user_id = ?";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $input['company_name'],
                    $input['industry'] ?? null,
                    $input['website'] ?? null,
                    $input['description'] ?? null,
                    $input['address'] ?? null,
                    $input['phone'] ?? null,
                    $user_id
                ]);
            } else {
                // Insert new company info
                $sql = "INSERT INTO company_info (user_id, company_name, industry, website, description, address, phone) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                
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
            }
            
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid account type']);
            exit;
        }
        
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Server error try later']);
    }
?>