<?php 
    include '../config.php';
    include '../route.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | StudentPortal</title>
    <?php include ROOT_PATH . "file/css_file.php"; ?>
    <style>
        .feature-icon-box {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 24px;
        }
        .team-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-bottom: 50px;
            border-radius: 0 0 50px 50px;
        }
    </style>
</head>
<body>
    <?php include ROOT_PATH . "comp/Navbar.php"; ?>
    
    <div class="page-body">
        
        <section class="hero-section text-center bg-primary">
            <div class="container">
                <h1 class="display-3 fw-bold mb-3">Empowering Students</h1>
                <p class="lead mb-4" style="max-width: 600px; margin: 0 auto; opacity: 0.9;">
                    We bridge the gap between education and employment. Your all-in-one platform for academic guidance, skill testing, and career opportunities.
                </p>
            </div>
        </section>

        <section class="mb-5 pb-4">
            <div class="container">
                
                <div class="row align-items-center mb-5 pb-5">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1351&q=80" 
                             alt="Students collaborating" 
                             class="img-fluid rounded-4 shadow-lg">
                    </div>
                    <div class="col-lg-6 ps-lg-5">
                        <small class="text-primary fw-bold text-uppercase ls-md">Our Mission</small>
                        <h2 class="display-6 fw-bold mb-4">Guiding You From Classroom to Career</h2>
                        <p class="text-muted lead">
                            StudentPortal was founded with a simple goal: to make the transition from student life to professional life seamless.
                        </p>
                        <p class="text-muted">
                            In today's competitive world, finding the right university, testing your skills, and landing that first job can be overwhelming. We simplify this process by providing data-driven recommendations and direct connections to the industry.
                        </p>
                        <div class="mt-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
                                <span>Personalized University Matching</span>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
                                <span>Real-time Skill Assessment Quizzes</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
                                <span>Direct Job Application & CV Builder</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mb-5">
                    <h2 class="fw-bold">Everything You Need</h2>
                    <p class="text-muted">One platform, four powerful solutions.</p>
                </div>

                <div class="row g-4 mb-5 pb-5">
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm hover-shadow transition-all p-3 text-center">
                            <div class="card-body">
                                <div class="feature-icon-box bg-primary bg-opacity-10 text-primary mx-auto">
                                    <i class="bi bi-mortarboard-fill"></i>
                                </div>
                                <h5 class="fw-bold">University Finder</h5>
                                <p class="text-muted small">
                                    Don't know where to apply? Our algorithm matches your GPA with the best universities for Bachelor's or Master's programs.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm hover-shadow transition-all p-3 text-center">
                            <div class="card-body">
                                <div class="feature-icon-box bg-success bg-opacity-10 text-success mx-auto">
                                    <i class="bi bi-journal-check"></i>
                                </div>
                                <h5 class="fw-bold">Quiz Center</h5>
                                <p class="text-muted small">
                                    Test your knowledge in subjects like CSE, Physics, and English. Get instant results and detailed reviews to improve.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm hover-shadow transition-all p-3 text-center">
                            <div class="card-body">
                                <div class="feature-icon-box bg-warning bg-opacity-10 text-warning mx-auto">
                                    <i class="bi bi-file-earmark-person-fill"></i>
                                </div>
                                <h5 class="fw-bold">CV Maker</h5>
                                <p class="text-muted small">
                                    Create a professional, international-standard CV in seconds using our automated builder tool.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm hover-shadow transition-all p-3 text-center">
                            <div class="card-body">
                                <div class="feature-icon-box bg-danger bg-opacity-10 text-danger mx-auto">
                                    <i class="bi bi-briefcase-fill"></i>
                                </div>
                                <h5 class="fw-bold">Job Portal</h5>
                                <p class="text-muted small">
                                    Connect directly with top companies. Apply for jobs via email or company portals with just one click.
                                </p>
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