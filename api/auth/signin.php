<?php
    include '../../config.php';
    include '../../route.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: $page_url/signin.php");
        exit;
    }

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $errors = [];

    // Check is The user admin or not first
    if ($email === ADMIN_EMAIL && $password === ADMIN_PASS) {
        $_SESSION['auth_token'] = ADMIN_TOKEN;
        $_SESSION['user_name'] = 'Boss';
        $_SESSION['role'] = 'admin';
        header("Location: $app_url/admin/index.php");
        exit;
    }

    // Basic validation
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email required";
    }
    if (empty($password)) {
        $errors[] = "Password required";
    }

    if (!empty($errors)) {
        $_SESSION['signin_errors'] = $errors;
        header("Location: $page_url/signin.php");
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() == 0) {
            $_SESSION['signin_errors'] = ["Account not found"];
            header("Location: $page_url/signin.php");
            exit;
        }

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify password
        if (!password_verify($password, $user['password_hash'])) {
            $_SESSION['signin_errors'] = ["Incorrect password"];
            header("Location: $page_url/signin.php");
            exit;
        }

        // Store session data
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['account_type'] = $user['type'];

        // Redirect after login
        header("Location: $app_url");
        exit;

    } catch (PDOException $e) {
        $_SESSION['signin_errors'] = ["Database error"];
        header("Location: $page_url/signin.php");
        exit;
    }
?>
