<?php 
    include '../config.php';
    include '../route.php';
    admin_token_check($page_url);

    // --- FETCH DASHBOARD DATA ---
    $stats = [
        'universities' => 0,
        'students' => 0,
        'companies' => 0,
        'jobs' => 0
    ];

    try {
        $stats['universities'] = $pdo->query("SELECT COUNT(*) FROM university")->fetchColumn();
        $stats['students'] = $pdo->query("SELECT COUNT(*) FROM users WHERE type = 'student'")->fetchColumn();
        $stats['companies'] = $pdo->query("SELECT COUNT(*) FROM users WHERE type = 'company'")->fetchColumn();
        $stats['jobs'] = $pdo->query("SELECT COUNT(*) FROM job_postings WHERE is_active = 1")->fetchColumn();
    } catch (PDOException $e) { }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudentPortal</title>
    <?php include ROOT_PATH . "file/css_file.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 bg-light p-0 vh-100">
                <?php include ROOT_PATH . "comp/DashboardSidebar.php"; ?>
            </div>

            <div class="col-md-9 col-lg-10 p-4">
                <nav class="d-flex justify-content-between align-items-center mb-3">
                    <h2>Dashboard</h2>

                    <div class="navbar-list dropdown">
                        <button class="btn dropdown-toggle" type="button" id="profileDropdownDesktop" data-bs-toggle="dropdown" aria-expanded="false">
                            <img class="border profile-pic profile-pic-sm rounded-circle" 
                                src="<?php echo $lib_url?>/image/admin-pp.jpg" 
                                alt="Profile">
                            Admin
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdownDesktop">
                            <li><a class="dropdown-item" href="<?php echo $app_url?>">Website</a></li>
                            <li><a class="dropdown-item" href="<?php echo $app_url?>/admin/">Dashbaord</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?php echo $page_url; ?>/logout.php">Logout</a></li>
                        </ul>
                    </div>
                </nav>


                <div class="container-fluid">
                    
<div class="row g-4 mb-5">
    
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted text-uppercase mb-2 fw-bold" style="font-size: 0.75rem;">Universities</h6>
                        <h2 class="mb-0 fw-bold text-dark"><?php echo number_format($stats['universities']); ?></h2>
                    </div>
                    <div class="stat-icon-box bg-soft-primary">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="badge bg-primary rounded-pill">+ Added Recently</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted text-uppercase mb-2 fw-bold" style="font-size: 0.75rem;">Total Students</h6>
                        <h2 class="mb-0 fw-bold text-dark"><?php echo number_format($stats['students']); ?></h2>
                    </div>
                    <div class="stat-icon-box bg-soft-success">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-success small fw-bold"><i class="bi bi-graph-up"></i> Active</span>
                    <span class="text-muted small">on platform</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted text-uppercase mb-2 fw-bold" style="font-size: 0.75rem;">Companies</h6>
                        <h2 class="mb-0 fw-bold text-dark"><?php echo number_format($stats['companies']); ?></h2>
                    </div>
                    <div class="stat-icon-box bg-soft-warning">
                        <i class="bi bi-briefcase-fill"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-muted small">Partnered Organizations</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted text-uppercase mb-2 fw-bold" style="font-size: 0.75rem;">Active Jobs</h6>
                        <h2 class="mb-0 fw-bold text-dark"><?php echo number_format($stats['jobs']); ?></h2>
                    </div>
                    <div class="stat-icon-box bg-soft-info">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="badge bg-info text-dark rounded-pill">Hiring Now</span>
                </div>
            </div>
        </div>
    </div>

</div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-header bg-white py-3">
                                    <h6 class="mb-0 fw-bold">Platform Overview</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="overviewChart" height="120"></canvas>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-header bg-white py-3">
                                    <h6 class="mb-0 fw-bold">User Distribution</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="userChart" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <?php include ROOT_PATH . "file/js_file.php"; ?>

    <script>
        // Setup colors matching your cards
        const colors = {
            primary: '#0d6efd', // Universities
            success: '#198754', // Students
            warning: '#ffc107', // Companies
            info:    '#0dcaf0'  // Jobs
        };

        // 1. Bar Chart (Overview)
        const ctx1 = document.getElementById('overviewChart').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: ['Universities', 'Students', 'Companies', 'Active Jobs'],
                datasets: [{
                    label: 'Total Count',
                    data: [
                        <?= $stats['universities'] ?>, 
                        <?= $stats['students'] ?>, 
                        <?= $stats['companies'] ?>, 
                        <?= $stats['jobs'] ?>
                    ],
                    backgroundColor: [colors.primary, colors.success, colors.warning, colors.info],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true } },
                plugins: { legend: { display: false } }
            }
        });

        // 2. Doughnut Chart (Users: Students vs Companies)
        const ctx2 = document.getElementById('userChart').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Students', 'Companies'],
                datasets: [{
                    data: [<?= $stats['students'] ?>, <?= $stats['companies'] ?>],
                    backgroundColor: [colors.success, colors.warning],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
</body>
</html>