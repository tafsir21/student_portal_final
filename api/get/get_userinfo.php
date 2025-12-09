<?php
include '../../config.php';

header('Content-Type: application/json');

// Get user_id from GET parameter
if (!isset($_GET['user_id']) || empty($_GET['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User ID is required']);
    exit;
}

$user_id = intval($_GET['user_id']);

try {
    // First get user basic info and account type
    $sql = "SELECT id, email, username, type, is_verified, created_at, profile_complete FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $user_info = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user_info) {
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }

    $account_type = $user_info['type'];

    // Fetch additional info based on account type
    if ($account_type === 'student') {
        $sql = "SELECT * FROM student_info WHERE user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
        $additional_info = $stmt->fetch(PDO::FETCH_ASSOC);
    } elseif ($account_type === 'company') {
        $sql = "SELECT * FROM company_info WHERE user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
        $additional_info = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $additional_info = null;
    }

    // Combine all data
    $response_data = array_merge($user_info, $additional_info ?: []);

    echo json_encode([
        'success' => true,
        'data' => $response_data,
        'account_type' => $account_type
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
?>