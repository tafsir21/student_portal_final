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
                                    <h2 class="card-title fw-bold text-primary mb-2">Sign In</h2>
                                    <p class="text-muted">Welcome back to your account</p>
                                </div>

                                <!-- Sign In Form -->
                                <form action="<?php echo $api_url; ?>/auth/signin.php" method="POST">
                                    <!-- Email -->
                                    <div class="mb-3">
                                        <label for="signinEmail" class="form-label fw-semibold">Email Address</label>
                                        <input name="email" type="email" class="form-control form-control-lg" id="signinEmail" placeholder="Enter your email" required>
                                    </div>

                                    <!-- Password -->
                                    <div class="mb-3">
                                        <label for="signinPassword" class="form-label fw-semibold">Password</label>
                                        <input name="password" type="password" class="form-control form-control-lg" id="signinPassword" placeholder="Enter your password" required>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="d-grid mb-4">
                                        <button type="submit" class="btn btn-primary btn-lg fw-bold">Sign In</button>
                                    </div>

                                    <!-- Divider -->
                                    <div class="text-center text-muted">
                                        <span>Don't have an account? <a href="<?php echo $page_url; ?>/signup.php">Create an account</a></span>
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