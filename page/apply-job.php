<?php 
    include '../config.php';
    include '../route.php';

    auth_check($page_url);
    auth_info_check($page_url, $has_info);

    // 1. GET JOB ID
    $job_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $job = null;
    $error = null;

    if ($job_id > 0) {
        try {
            // Updated Query: Joins job_postings -> company_info -> users
            $query = "SELECT j.job_title, j.job_type, j.location, j.salary_range, 
                             j.description as job_description, j.deadline, j.created_at,
                             j.skills,
                             c.company_name, c.website as company_website, 
                             c.description as company_description, c.industry,
                             u.email as account_email, u.username as account_username
                      FROM job_postings j
                      JOIN company_info c ON j.company_id = c.id
                      JOIN users u ON c.user_id = u.id
                      WHERE j.id = ?";
            
            $stmt = $pdo->prepare($query);
            $stmt->execute([$job_id]);
            $job = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$job) {
                $error = "Job not found.";
            }

        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    } else {
        $error = "Invalid Job ID.";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $job ? htmlspecialchars($job['job_title']) : 'Job Details' ?> | StudentPortal</title>
    <?php include ROOT_PATH . "file/css_file.php"; ?>
    <style>
        .company-logo-placeholder {
            width: 60px;
            height: 60px;
            background-color: #f8f9fa;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <?php include ROOT_PATH . "comp/Navbar.php"; ?>
    
    <div class="page-body">
        <section class="mb-5 pb-4">
            <div class="container">
                <div class="mb-4">
                    <a href="jobs.php" class="text-decoration-none text-muted small">
                        <i class="bi bi-arrow-left me-1"></i> Back to Jobs
                    </a>
                </div>

                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body p-4">
                                
                                <div class="d-flex align-items-start mb-4">
                                    <div class="company-logo-placeholder me-3">
                                        <i class="bi bi-building"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-1"><?= htmlspecialchars($job['job_title']) ?></h2>
                                        <div class="text-muted"><?= htmlspecialchars($job['company_name']) ?></div>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap gap-3 mb-4 pb-4 border-bottom">
                                    <span class="badge bg-light text-dark border p-2 fw-normal">
                                        <i class="bi bi-briefcase me-1"></i> <?= htmlspecialchars($job['job_type']) ?>
                                    </span>
                                    <span class="badge bg-light text-dark border p-2 fw-normal">
                                        <i class="bi bi-geo-alt me-1"></i> <?= htmlspecialchars($job['location']) ?>
                                    </span>
                                    <span class="badge bg-light text-dark border p-2 fw-normal">
                                        <i class="bi bi-cash me-1"></i> <?= htmlspecialchars($job['salary_range'] ?? 'Negotiable') ?>
                                    </span>
                                </div>

                                <h5 class="fw-bold mb-3">Job Description</h5>
                                <div class="text-secondary mb-4" style="white-space: pre-line; line-height: 1.7;">
                                    <?= nl2br(htmlspecialchars($job['job_description'])) ?>
                                </div>
                                
                                <?php if(!empty($job['skills'])): ?>
                                <h5 class="fw-bold mb-3">Required Skills</h5>
                                <div class="mb-5">
                                    <?php foreach(explode(',', $job['skills']) as $skill): ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border me-1">
                                            <?= htmlspecialchars(trim($skill)) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>

                                <div class="alert alert-light border-start border-primary border-4">
                                    <h6 class="fw-bold text-primary"><i class="bi bi-info-circle me-2"></i>How to Apply</h6>
                                    <p class="small text-muted mb-0">
                                        This position requires an external application. Please use the links provided in the sidebar to visit the company website or send your CV directly via email.
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white py-3">
                                <h6 class="fw-bold mb-0">Application Options</h6>
                            </div>
                            <div class="card-body p-4">
                                
                                <?php if(!empty($job['company_website'])): ?>
                                    <div class="mb-3">
                                        <label class="small text-muted mb-1 d-block">Option 1: Company Portal</label>
                                        <a href="<?= htmlspecialchars($job['company_website']) ?>" target="_blank" class="btn btn-primary w-100 py-2">
                                            Apply on Website <i class="bi bi-box-arrow-up-right ms-2"></i>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <?php if(!empty($job['company_website']) && !empty($job['account_email'])): ?>
                                    <div class="text-center position-relative my-3">
                                        <hr class="text-muted opacity-25">
                                        <span class="position-absolute top-50 start-50 translate-middle bg-white px-2 text-muted small">OR</span>
                                    </div>
                                <?php endif; ?>

                                <?php if(!empty($job['account_email'])): ?>
                                    <div class="mb-1">
                                        <label class="small text-muted mb-1 d-block">Option 2: Direct Email</label>
                                        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?= htmlspecialchars($job['account_email']) ?>&su=Application for <?= rawurlencode($job['job_title']) ?>" 
                                        target="_blank" 
                                        class="btn btn-outline-danger w-100 py-2">
                                            <i class="bi bi-envelope-at-fill me-2"></i> Apply via Gmail
                                        </a>
                                        <div class="text-center mt-2">
                                            <small class="text-muted" style="font-size: 0.75rem;">
                                                (Subject line will be auto-filled)
                                            </small>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if(empty($job['company_website']) && empty($job['account_email'])): ?>
                                    <div class="alert alert-warning small mb-0">
                                        No application method provided. Please check the description.
                                    </div>
                                <?php endif; ?>

                                <div class="text-center mt-4 pt-3 border-top">
                                    <small class="text-danger fw-bold">
                                        <i class="bi bi-clock me-1"></i> Deadline: 
                                        <?php 
                                            if($job['deadline']) {
                                                echo date('d M, Y', strtotime($job['deadline']));
                                            } else {
                                                echo "Open indefinitely";
                                            }
                                        ?>
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-3">About the Company</h6>
                                <p class="small text-muted mb-3">
                                    <?= htmlspecialchars($job['company_description'] ?? 'No description available.') ?>
                                </p>
                                
                                <div class="d-flex flex-column gap-2 small">
                                    <?php if(!empty($job['industry'])): ?>
                                        <div class="text-muted">
                                            <i class="bi bi-buildings me-2"></i> 
                                            <?= htmlspecialchars($job['industry']) ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if(!empty($job['company_website'])): ?>
                                        <div>
                                            <i class="bi bi-link-45deg me-2"></i> 
                                            <a href="<?= htmlspecialchars($job['company_website']) ?>" target="_blank" class="text-decoration-none text-muted">Visit Website</a>
                                        </div>
                                    <?php endif; ?>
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

<script>
    function applyNow() {
        alert("Application feature coming soon! For now, please contact the company directly.");
    }

    function saveJob() {
        alert("Job saved to your profile!");
    }
</script>
</body>
</html>