<?php 
    include '../config.php';
    include '../route.php';

    if ($isSignedIn) {
        header("Location: $app_url");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudentPortal</title>
    <?php include ROOT_PATH . "file/css_file.php"; ?>
</head>
<body>
    <?php include ROOT_PATH . "comp/Navbar.php"; ?>
    <div class="page-body">
        <section class="mb-5 pb-4">
            <div class="container">
                <div class="row g-4 mb-4 pb-3">
                    <!-- <div class="col-12 text-center mb-5">
                        <h2 class="display-5 fw-bold text-primary mb-2">Sign In</h2>
                    </div> -->
                    <div class="col-xl-3 col-lg-3 col-md-2 col-sm-12 col-12"></div>
                    <div class="col-xl-6 col-lg-6 col-md-8 col-sm-12 col-12">
                        <div class="card app-card border-0 shadow-md w-100">
                            <div class="card-body px-4 py-5">
                                <!-- Header -->
                                <div class="text-center mb-4">
                                    <h2 class="card-title fw-bold text-primary mb-2">Sign Up</h2>
                                    <p class="text-muted">Create a brand new account</p>
                                </div>

                                <!-- Sign Up Form -->
                                <form action="<?php echo $api_url; ?>/auth/signup.php" method="POST">
                                    <!-- Username -->
                                    <div class="mb-3">
                                        <label for="signupUsername" class="form-label fw-semibold">Username</label>
                                        <input name="username" type="text" class="form-control form-control-lg" id="signupUsername" placeholder="Choose a username" required>
                                    </div>

                                    <!-- Email -->
                                    <div class="mb-3">
                                        <label for="signupEmail" class="form-label fw-semibold">Email Address</label>
                                        <input name="email" type="email" class="form-control form-control-lg" id="signupEmail" placeholder="Enter your email" required>
                                    </div>

                                    <!-- Password -->
                                    <div class="mb-3">
                                        <label for="signupPassword" class="form-label fw-semibold">Password</label>
                                        <input name="password" type="password" class="form-control form-control-lg" id="signupPassword" placeholder="Create a password" required>
                                        <div class="form-text">Use 8+ characters with mix of letters, numbers & symbols</div>
                                    </div>

                                    <!-- Confirm Password -->
                                    <div class="mb-4">
                                        <label for="signupConfirmPassword" class="form-label fw-semibold">Confirm Password</label>
                                        <input name="confirm_password" type="password" class="form-control form-control-lg" id="signupConfirmPassword" placeholder="Re-enter your password" required>
                                    </div>

                                    <!-- Account Type -->
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">Account Type</label>
                                        <div class="row g-3">
                                            <div class="col-6">
                                                <div class="form-check card border h-100">
                                                    <div class="card-body text-center p-3">
                                                        <input class="form-check-input" type="radio" name="accountType" id="studentType" value="student" checked>
                                                        <label class="form-check-label fw-semibold d-block mt-2" for="studentType">
                                                            <i class="bi bi-mortarboard text-primary d-block fs-2 mb-2"></i>
                                                            Student
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-check card border h-100">
                                                    <div class="card-body text-center p-3">
                                                        <input class="form-check-input" type="radio" name="accountType" id="companyType" value="company">
                                                        <label class="form-check-label fw-semibold d-block mt-2" for="companyType">
                                                            <i class="bi bi-briefcase text-warning d-block fs-2 mb-2"></i>
                                                            Company
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Terms Agreement -->
                                    <div class="form-check mb-4">
                                        <input class="form-check-input" type="checkbox" id="termsAgreement" required>
                                        <label class="form-check-label text-muted" for="termsAgreement">
                                            I agree to the <a href="#" class="text-decoration-none">Terms of Service</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>
                                        </label>
                                    </div>
                                    
                                    <!-- Submit Button -->
                                    <div class="d-grid mb-4">
                                        <button type="submit" class="btn btn-primary btn-lg fw-bold">Submit</button>
                                    </div>

                                    <!-- Divider -->
                                    <div class="text-center text-muted">
                                        <span>Already have and account? <a href="<?php echo $page_url; ?>/signin.php">Sign in</a></span>
                                    </div>
                                </form>

                            </div>
                        </div>                        
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-2 col-sm-12 col-12"></div>
                    
                </div>     
            </div>   
        </section>  
    </div>      
    <?php  // include ROOT_PATH . "comp/Footer.php"; ?>
    <?php include ROOT_PATH . "file/js_file.php"; ?>
</body>
</html>