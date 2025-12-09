<?php 
    include 'config.php';
    include 'route.php';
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
                <div class="row mb-5 pb-4">
                    <div class="col-xl-5 col-lg-5 col-md-6 col-sm-12 col-12">
                        <div class="d-flex align-items-center h-100">
                            <div class="">
                                <div class="mb-4">
                                    <h1 class="mb-4 main-hero-line">
                                        Your <br> Gateway to <br> Top <i>Universities</i> <br> & Dream <br> <i>Careers...</i> 🚀
                                    </h1>
                                </div>
                                <a href="<?php echo $page_url?>/university.php" class="btn btn-lg btn-primary mb-3">Find Best University</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-7 col-md-6 col-sm-12 col-12">
                        <img src="<?php echo $lib_url; ?>/image/std_image_2.png" class="homebanner-img img-fluid w-100" alt="">
                    </div>
                </div>
            </div>
        </section>

        <section class="mb-5 pb-4">
        <div class="container">
            <div class="row g-4 mb-4 pb-3 mb-4">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-5 fw-bold text-primary mb-2">Our Services</h2>
                    <p class="lead text-muted">Three powerful tools for your success journey</p>
                </div>

                <!-- Service 1: University Matching -->
                <div class="col-lg-4 col-md-6 mt-0 mb-4">
                    <div class="app-card service-card card h-100 border-0 m-0">
                        
                        <img src="<?php echo $lib_url;?>/image//sec_univesity.png" class="img-fluid" alt="">
                       
                        <div class="card-body text-center">
                            <h4 class="card-title fw-bold mb-3">University Matching</h4>
                            <p class="card-text text-muted mb-4">
                                Find perfect universities matching your profile.
                            </p>
                            <div class="service-features">
                                <span class="badge bg-light text-dark me-2 mb-2">Personalized</span>
                                <span class="badge bg-light text-dark me-2 mb-2">Accurate</span>
                                <span class="badge bg-light text-dark me-2 mb-2">Fast</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Service 2: Career Assessment -->
                <div class="col-lg-4 col-md-6 mt-0 mb-4">
                    <div class="app-card service-card card h-100 border-0 m-0">
                        <img src="<?php echo $lib_url;?>/image//sec_job.png" class="img-fluid" alt="">
                        <div class="card-body text-center">
                            <h4 class="card-title fw-bold mb-3">Career Assessment</h4>
                            <p class="card-text text-muted mb-4">
                                Discover your ideal career path.
                            </p>
                            <div class="service-features">
                                <span class="badge bg-light text-dark me-2 mb-2">Smart Tests</span>
                                <span class="badge bg-light text-dark me-2 mb-2">Detailed Reports</span>
                                <span class="badge bg-light text-dark me-2 mb-2">Cv Making</span>
                                <span class="badge bg-light text-dark me-2 mb-2">Expert Advice</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Service 3: Job Placement -->
                <div class="col-lg-4 col-md-6 mt-0">
                    <div class="app-card service-card card h-100 border-0 m-0">
                        <img src="<?php echo $lib_url;?>/image//sec_jobhelp.png" class="img-fluid" alt="">
                        <div class="card-body text-center">

                            <h4 class="card-title fw-bold mb-3">Job Placement</h4>
                            <p class="card-text text-muted mb-4">
                                Connect with top employers easily.
                            </p>
                            <div class="service-features">
                                <span class="badge bg-light text-dark me-2 mb-2">Best Matches</span>
                                <span class="badge bg-light text-dark me-2 mb-2">Direct Apply</span>
                                <span class="badge bg-light text-dark me-2 mb-2">Quick Hire</span>
                            </div>
                        </div>
                    </div>
                </div>

                
            </div>     
        </div>   
        </section>

        <section>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-12 text-center mb-5">
                        <h2 class="display-5 fw-bold text-primary mb-2">How Our Platform Works</h2>
                        <p class="lead text-muted">Simple steps to unlock your academic and career potential</p>
                    </div>
                    
                    <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 col-12 mb-4">
                        <img class="img-fluid rounded-3" src="<?php echo $lib_url?>/image/std_image_4.png" alt="Student using our platform">
                    </div>
                    
                    <div class="col-xl-7 col-lg-7 col-md-7 col-sm-12 col-12">
                        <!-- Step 1 -->
                        <div class="w-100 mb-4 p-4 app-card card border-0 shadow-sm step-card">
                            <div class="d-flex align-items-center">
                                <div class="step-number me-4">
                                    <span class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">1</span>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-2">Create Your Account</h5>
                                    <p class="mb-0 text-muted">Sign up in less than 2 minutes with basic information</p>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="w-100 mb-4 p-4 app-card card border-0 shadow-sm step-card">
                            <div class="d-flex align-items-center">
                                <div class="step-number me-4">
                                    <span class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center">2</span>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-2">Select Your Profile Type</h5>
                                    <p class="mb-0 text-muted">Choose between Student or Company profile based on your needs</p>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3 - For Students Only -->
                        <div class="w-100 mb-4 p-4 app-card card border-0 shadow-sm step-card student-path">
                            <div class="d-flex align-items-center">
                                <div class="step-number me-4">
                                    <span class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center">3</span>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-2">Complete Your Assessment</h5>
                                    <p class="mb-0 text-muted">Take our quick quiz to discover your skills, interests, and career preferences</p>
                                </div>
                            </div>
                        </div>

                        <!-- Step 4 - Student Path -->
                        <div class="w-100 mb-4 p-4 app-card card border-0 shadow-sm step-card student-path">
                            <div class="d-flex align-items-center">
                                <div class="step-number me-4">
                                    <span class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center">4</span>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-2">Get Personalized Matches</h5>
                                    <p class="mb-0 text-muted">Receive university recommendations and job opportunities based on your academic results and quiz assessment</p>
                                </div>
                            </div>
                        </div>

                        <!-- Step 4 - Company Path -->
                        <div class="w-100 mb-4 p-4 app-card card border-0 shadow-sm step-card company-path">
                            <div class="d-flex align-items-center">
                                <div class="step-number me-4">
                                    <span class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center">5</span>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-2">Hire Top Talent</h5>
                                    <p class="mb-0 text-muted">Post job openings and connect with our highly skilled, pre-assessed students</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
            </div>       
        </section>
    </div>

    <?php include ROOT_PATH . "comp/Footer.php"; ?>

    <?php include ROOT_PATH . "file/js_file.php"; ?>
</body>
</html>