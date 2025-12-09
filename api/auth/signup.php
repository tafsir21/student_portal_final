<?php
    include '../../config.php';
    include '../../route.php';

    // CHECK IF FORM SUBMITTED
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: $page_url/signup.php");
        exit;
    }

    // Get form data
    $username       = trim($_POST['username']);
    $email          = trim($_POST['email']);
    $password       = $_POST['password'];
    $confirmPass    = $_POST['confirm_password'];
    $accountType    = $_POST['accountType'];

    $errors = [];

    // Minimal validation
    if (empty($username)) $errors[] = "Username required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required";
    if (empty($password) || strlen($password) < 6) $errors[] = "Password must be 6+ characters";
    if ($password !== $confirmPass) $errors[] = "Passwords don't match";
    if (empty($accountType)) $errors[] = "Select account type";

    // Check if username/email exists
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);

            if ($stmt->rowCount() > 0) {
                $errors[] = "Username or email already exists";
            }
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }

    // If errors, redirect back
    if (!empty($errors)) {
        $_SESSION['signup_errors'] = $errors;
        $_SESSION['old_username'] = $username;
        $_SESSION['old_email'] = $email;
        $_SESSION['old_accountType'] = $accountType;

        header("Location: $page_url/signup.php");
        exit;
    }

    // Insert into DB
    try {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, email, password_hash, type, profile_complete)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $email, $password_hash, $accountType, 0]);

        // Success — redirect to signin
        $_SESSION['signup_success'] = "Account created successfully. Please sign in.";

        header("Location: $page_url/signin.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['signup_errors'] = ["Registration failed. Please try again."];
        header("Location: $page_url/signup.php");
        exit;
    }
?>
