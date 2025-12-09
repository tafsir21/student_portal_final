<?php 
    include '../../config.php';
    include '../../route.php';

    auth_check($page_url);
    auth_info_check($page_url, $has_info);


    // Get user_id from URL
    $profile_user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
    $own_profile = false;

    if (!$profile_user_id) {
        die("User ID is required");
    }

    // Fetch user data
    $user_data = null;
    $account_type = '';
    
    try {
        $response = file_get_contents($api_url . '/get/get_userinfo.php?user_id=' . $profile_user_id);
        $result = json_decode($response, true);

        if ($result['success']) {
            $user_data = $result['data'];
            if ($user_data['user_id'] === $_SESSION['user_id']) {
                $own_profile = true;
            }else {
                $own_profile = false;
            }
            $account_type = $result['account_type'];
        } else {
            die($result['message']);
        }
    } catch (Exception $e) {
        die("Failed to fetch user data");
    }

    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as total, AVG(score) as avg FROM quiz_results WHERE user_id = ?");
        $stmt->execute([$profile_user_id]);
        $q_stats = $stmt->fetch(PDO::FETCH_ASSOC);
        if($q_stats) {
            $user_stats['total_taken'] = $q_stats['total'];
            $user_stats['avg_score'] = number_format((float)$q_stats['avg'], 1);
        }
    } catch (Exception $e) {}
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
                <div class="row">
                    <!-- Sidebar Navigation -->
                    <div class="col-md-3 col-lg-2 bg-light p-0 vh-100">
                        <?php include ROOT_PATH . "comp/ProfileSidebar.php"; ?>
                    </div>

                    <!-- Main Content Area -->
                    <div class="col-md-9 col-lg-10 p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2>User Profile</h2>
                        </div>

                    <?php if ($account_type === 'student'): ?>
                        <!-- Student Profile -->
                        <div class="row">
                            <div class="col-lg-4 mb-4">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-primary rounded-circle p-3 me-3">
                                                <i class="bi bi-person text-white fs-4"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-0"><?php echo htmlspecialchars($user_data['username']); ?></h4>
                                                <p class="text-muted mb-0">Student</p>
                                            </div>
                                        </div>
                                        
                                        <div class="list-group list-group-flush">
                                            <div class="list-group-item px-0">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="text-muted">Email</span>
                                                    <span class="fw-bold"><?php echo htmlspecialchars($user_data['email']); ?></span>
                                                </div>
                                            </div>
                                            <div class="list-group-item px-0">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="text-muted">Verified</span>
                                                    <span class="badge bg-<?php echo $user_data['is_verified'] ? 'success' : 'warning'; ?>">
                                                        <?php echo $user_data['is_verified'] ? 'Verified' : 'Pending'; ?>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="list-group-item px-0">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="text-muted">Member Since</span>
                                                    <span class="fw-bold"><?php echo date('M j, Y', strtotime($user_data['created_at'])); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-8 mb-4">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="row g-4">
                                            <div class="col-md-6">
                                                <div class="card bg-light border-0">
                                                    <div class="card-body text-center">
                                                        <i class="bi bi-award text-dark fs-1 mb-2"></i>
                                                        <h5 class="text-dark">Quiz Score</h5>
                                                        <h3 class="fw-bold"><?= $user_stats['avg_score'] ?></h3>
                                                        <small class="text-muted">StudentProtal Quiz Test</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="card bg-light border-0">
                                                    <div class="card-body text-center">
                                                        <i class="bi bi-award text-primary fs-1 mb-2"></i>
                                                        <h5 class="text-primary">SSC GPA</h5>
                                                        <h3 class="fw-bold"><?php echo $user_data['ssc_gpa'] ?? 'N/A'; ?></h3>
                                                        <small class="text-muted">Secondary School Certificate</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="card bg-light border-0">
                                                    <div class="card-body text-center">
                                                        <i class="bi bi-award text-success fs-1 mb-2"></i>
                                                        <h5 class="text-success">HSC GPA</h5>
                                                        <h3 class="fw-bold"><?php echo $user_data['hsc_gpa'] ?? 'N/A'; ?></h3>
                                                        <small class="text-muted">Higher Secondary Certificate</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="card bg-light border-0">
                                                    <div class="card-body text-center">
                                                        <i class="bi bi-award text-warning fs-1 mb-2"></i>
                                                        <h5 class="text-warning">Bachelor CGPA</h5>
                                                        <h3 class="fw-bold"><?php echo $user_data['bachelor_cgpa'] ?? 'N/A'; ?></h3>
                                                        <small class="text-muted">Undergraduate Degree</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="card bg-light border-0">
                                                    <div class="card-body text-center">
                                                        <i class="bi bi-award text-info fs-1 mb-2"></i>
                                                        <h5 class="text-info">Masters CGPA</h5>
                                                        <h3 class="fw-bold"><?php echo $user_data['masters_cgpa'] ?? 'N/A'; ?></h3>
                                                        <small class="text-muted">Postgraduate Degree</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row mt-4">
                                            <div class="col-md-6">
                                                <div class="d-flex align-items-center p-3 bg-light rounded">
                                                    <i class="bi bi-geo-alt text-primary fs-4 me-3"></i>
                                                    <div>
                                                        <h6 class="mb-1">Preferred Location</h6>
                                                        <p class="mb-0 fw-bold"><?php echo $user_data['preferred_location'] ?? 'Not specified'; ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="d-flex align-items-center p-3 bg-light rounded">
                                                    <i class="bi bi-book text-success fs-4 me-3"></i>
                                                    <div>
                                                        <h6 class="mb-1">Preferred Subject</h6>
                                                        <p class="mb-0 fw-bold"><?php echo $user_data['preferred_subject'] ?? 'Not specified'; ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php elseif ($account_type === 'company'): ?>
                        <!-- Company Profile -->
                        <div class="row">
                            <div class="col-lg-4 mb-4">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="text-center mb-4">
                                            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center p-4 mb-3">
                                                <i class="bi bi-building text-white fs-2"></i>
                                            </div>
                                            <h3 class="fw-bold"><?php echo htmlspecialchars($user_data['company_name']); ?></h3>
                                            <p class="text-muted"><?php echo $user_data['industry'] ?? 'Industry not specified'; ?></p>
                                        </div>
                                        
                                        <div class="list-group list-group-flush">
                                            <div class="list-group-item px-0">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-globe text-primary me-3"></i>
                                                    <div class="flex-grow-1">
                                                        <small class="text-muted">Website</small>
                                                        <div class="fw-bold">
                                                            <?php if (!empty($user_data['website'])): ?>
                                                                <a href="<?php echo htmlspecialchars($user_data['website']); ?>" target="_blank" class="text-decoration-none">
                                                                    <?php echo htmlspecialchars($user_data['website']); ?>
                                                                </a>
                                                            <?php else: ?>
                                                                Not provided
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="list-group-item px-0">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-telephone text-success me-3"></i>
                                                    <div class="flex-grow-1">
                                                        <small class="text-muted">Phone</small>
                                                        <div class="fw-bold"><?php echo $user_data['phone'] ?? 'Not provided'; ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="list-group-item px-0">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-envelope text-warning me-3"></i>
                                                    <div class="flex-grow-1">
                                                        <small class="text-muted">Contact Email</small>
                                                        <div class="fw-bold"><?php echo htmlspecialchars($user_data['email']); ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="list-group-item px-0">
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-calendar text-info me-3"></i>
                                                    <div class="flex-grow-1">
                                                        <small class="text-muted">Member Since</small>
                                                        <div class="fw-bold"><?php echo date('M j, Y', strtotime($user_data['created_at'])); ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-8 mb-4">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-body">
                                        <h5 class="card-title mb-4">
                                            <i class="bi bi-info-circle me-2 text-success"></i>Company Details
                                        </h5>
                                        
                                        <div class="mb-4">
                                            <h6 class="text-uppercase text-muted mb-3">About Company</h6>
                                            <div class="p-3 bg-light rounded">
                                                <?php if (!empty($user_data['description'])): ?>
                                                    <p class="mb-0"><?php echo htmlspecialchars($user_data['description']); ?></p>
                                                <?php else: ?>
                                                    <p class="text-muted mb-0 fst-italic">No description provided</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-4">
                                            <h6 class="text-uppercase text-muted mb-3">Address</h6>
                                            <div class="p-3 bg-light rounded">
                                                <?php if (!empty($user_data['address'])): ?>
                                                    <p class="mb-0">
                                                        <i class="bi bi-geo-alt me-2 text-primary"></i>
                                                        <?php echo htmlspecialchars($user_data['address']); ?>
                                                    </p>
                                                <?php else: ?>
                                                    <p class="text-muted mb-0 fst-italic">
                                                        <i class="bi bi-geo-alt me-2"></i>
                                                        Address not provided
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php else: ?>
                        <!-- Basic Profile -->
                        <div class="row justify-content-center">
                            <div class="col-lg-6">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="text-center mb-4">
                                            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center p-4 mb-3">
                                                <i class="bi bi-person text-white fs-2"></i>
                                            </div>
                                            <h3 class="fw-bold"><?php echo htmlspecialchars($user_data['username']); ?></h3>
                                            <span class="badge bg-secondary"><?php echo htmlspecialchars($user_data['type']); ?></span>
                                        </div>
                                        
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="p-3 bg-light rounded">
                                                    <small class="text-muted">Email Address</small>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($user_data['email']); ?></div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="p-3 bg-light rounded">
                                                    <small class="text-muted">Account Status</small>
                                                    <div>
                                                        <span class="badge bg-<?php echo $user_data['is_verified'] ? 'success' : 'warning'; ?>">
                                                            <?php echo $user_data['is_verified'] ? 'Verified' : 'Pending Verification'; ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="p-3 bg-light rounded">
                                                    <small class="text-muted">Member Since</small>
                                                    <div class="fw-bold"><?php echo date('F j, Y', strtotime($user_data['created_at'])); ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>  
    </div>      
    <?php include ROOT_PATH . "comp/Footer.php"; ?>
    <?php include ROOT_PATH . "file/js_file.php"; ?>
</body>
</html>