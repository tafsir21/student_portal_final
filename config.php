<?php
    // Database Config
    $host = 'localhost';
    $db   = 'student_protal';
    $db_user = 'root';
    $pass = '';
    $charset = 'utf8mb4';

    // Admin Panel Config
    define('ADMIN_EMAIL', 'admin@gmail.com');
    define('ADMIN_PASS', 'admin');
    define('ADMIN_TOKEN', hash('sha256', ADMIN_EMAIL . ADMIN_PASS . 'SALT_KEY'));

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $db_user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Force MySQL to use Asia/Dhaka timezone
        $pdo->exec("SET time_zone = '+06:00'");
    } catch (PDOException $e) {
        die("DB connection failed: " . $e->getMessage());
    }

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $isSignedIn = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
    $isAdmin = isset($_SESSION['auth_token']) && $_SESSION['auth_token'] === ADMIN_TOKEN;
    $has_info = false;
    
    if ($isSignedIn && isset($_SESSION['account_type']) && isset($_SESSION['user_id'])) {
        $account_type = $_SESSION['account_type'];
        $user_id = $_SESSION['user_id'];
        
        try {
            if ($account_type === 'student') {
                // Check if student has student_info
                $stmt = $pdo->prepare("SELECT 1 FROM student_info WHERE user_id = ? LIMIT 1");
                $stmt->execute([$user_id]);
                $has_info = $stmt->rowCount() > 0;
            } elseif ($account_type === 'company') {
                // Check if company has company_info
                $stmt = $pdo->prepare("SELECT 1 FROM company_info WHERE user_id = ? LIMIT 1");
                $stmt->execute([$user_id]);
                $has_info = $stmt->rowCount() > 0;
            }
            // For admin, $has_info remains false or you can set it to true if needed
        } catch (PDOException $e) {
            // Keep $has_info as false on database error
            $has_info = false;
        }
    }

    // Define
    date_default_timezone_set('Asia/Dhaka');
    define('ROOT_PATH', __DIR__ . '/');


    function auth_check($page_url) {

        // Allow logged-in users
        if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
            return;
        }else if (isset($_SESSION['auth_token']) && $_SESSION['auth_token'] === ADMIN_TOKEN) {
            return;
        }else {
            header("Location: " . $page_url . "/signin.php");
            exit;
        }
    }

    function auth_info_check($page_url, $has_info) {
        if (!$has_info) {
            header("Location: " . $page_url . "/profile/complete-account.php");
            exit;
        }
    }

    function admin_token_check($page_url){
        if (!isset($_SESSION['auth_token']) || $_SESSION['auth_token'] !== ADMIN_TOKEN) {
            header("Location: " . $page_url . "/signin.php");
            exit;
        }        
    }

    function auth_student_check($page_url){
        if ($_SESSION['account_type'] !== "student") {
            header("Location: " . $page_url . "/signin.php");
            exit;
        }        
    }

    function auth_company_check($page_url){
        if ($_SESSION['account_type'] !== "company") {
            header("Location: " . $page_url . "/signin.php");
            exit;
        }        
    }
    // Check student info 
    
?>
