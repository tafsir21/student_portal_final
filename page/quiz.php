<?php 
    include '../config.php';
    include '../route.php';

    auth_check($page_url);
    auth_info_check($page_url, $has_info);
    auth_student_check($page_url);

    $profile_user_id = $_SESSION['user_id'];
    $user_stats = [
        'total_taken' => 0,
        'avg_score' => 0,
        'preferred_subject' => 'N/A'
    ];

    // 1. Fetch Student Info
    try {
        $stmt = $pdo->prepare("SELECT preferred_subject FROM student_info WHERE user_id = ?");
        $stmt->execute([$profile_user_id]);
        $s_info = $stmt->fetch(PDO::FETCH_ASSOC);
        if($s_info) $user_stats['preferred_subject'] = $s_info['preferred_subject'];
    } catch (Exception $e) {}

    // 2. Fetch Quiz Statistics (Count & Average)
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
    <title>Quiz Center</title>
    <?php include ROOT_PATH . "file/css_file.php"; ?>
</head>
<body>

<?php include ROOT_PATH . "comp/Navbar.php"; ?>

    <div class="page-body">
        <section class="mb-5 pb-4">
            <div class="container">
                <div class="row g-4 mb-4 pb-3">
                    <div class="col-12 text-center mb-4">
                        <h2 class="display-5 fw-bold text-primary mb-2">Quiz Center</h2>
                        <p class="lead text-muted">Test your knowledge and sharpen your skills</p>
                    </div>

                    <section>
                        <div class="card border-0 shadow-sm mb-5">
                            <div class="card-body p-4">
                                <h4 class="section-header"><i class="bi bi-sliders me-2"></i>Find Quizzes</h4>
                                
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <div class="form-floating">
                                            <input id="searchInput" class="form-control" placeholder="Search">
                                            <label>Search by Quiz Name or Subject...</label>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-floating">
                                            <select id="timeFilter" class="form-select">
                                                <option value="">Any</option>
                                                <option value="1">Timed Quiz</option>
                                                <option value="0">No Time Limit</option>
                                            </select>
                                            <label>Time Limit</label>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-floating">
                                            <input id="subjectFilter" class="form-control" placeholder="Subject">
                                            <label>Filter by Subject Name</label>
                                        </div>
                                    </div>

                                    <div class="col-md-4 d-grid">
                                        <button class="btn btn-primary btn-lg" onclick="loadQuizzes()">
                                            <i class="bi bi-funnel-fill me-2"></i>Apply Filters
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <h4 class="section-header">📊 Your Performance</h4>
                            <div class="row g-3">
                                <div class="col-4">
                                    <div class="p-3 stat-card text-center">
                                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Quizzes Taken</small>
                                        <div class="h3 fw-bold mb-0 text-dark"><?= $user_stats['total_taken'] ?></div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-3 stat-card text-center" style="border-left-color: #198754;">
                                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Avg Score</small>
                                        <div class="h3 fw-bold mb-0 text-dark"><?= $user_stats['avg_score'] ?></div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-3 stat-card text-center" style="border-left-color: #ffc107;">
                                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Preference</small>
                                        <div class="h4 fw-bold mb-0 text-dark text-truncate"><?= $user_stats['preferred_subject'] ?: 'None' ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <div class="d-flex align-items-center mb-4">
                                <h4 class="section-header mb-0 me-3">✨ Recommended Quizzes</h4>
                                <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>Based on Interests</span>
                            </div>
                            <div id="recommended_list" class="row g-4"></div>
                        </div>

                        <div>
                            <h4 class="section-header">📚 Browse All Quizzes</h4>
                            <div id="quiz_list" class="row g-4"></div>
                        </div>

                    </section>
                </div>     
            </div>   
        </section>  
    </div>     

    <?php include ROOT_PATH . "comp/Footer.php"; ?>
    <?php include ROOT_PATH . "file/js_file.php"; ?>
            
<script>
    const userId = <?= $profile_user_id ?>;
    const API = "<?= $api_url ?>/algo/quiz_recom.php";

    document.addEventListener("DOMContentLoaded", () => {
        loadQuizzes();
    });

    function getTimingBadge(hasTime, minutes) {
        if(hasTime == 1) {
            return `<span class="badge bg-danger bg-opacity-10 text-danger border border-danger"><i class="bi bi-stopwatch me-1"></i> ${minutes} mins</span>`;
        }
        return `<span class="badge bg-success bg-opacity-10 text-success border border-success"><i class="bi bi-infinite me-1"></i> No Limit</span>`;
    }

    function buildCard(q) {
        return `
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border border-light-subtle shadow-sm hover-shadow transition-all">
                <div class="card-body p-4">
                    
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary">${q.subject_name}</span>
                        ${getTimingBadge(q.has_time_limit, q.time_limit_minutes)}
                    </div>

                    <h5 class="card-title fw-bold text-dark mb-2">${q.name}</h5>
                    
                    <div class="text-muted small mb-4">
                        <i class="bi bi-question-circle me-1"></i> ${q.question_count} Questions
                    </div>

                    <div class="d-grid">
                        <a href="attempt_quiz.php?quiz_id=${q.id}" class="btn btn-outline-primary fw-medium">
                            Start Quiz <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        `;
    }

    function loadQuizzes() {
        // Loading State
        const recList = document.getElementById("recommended_list");
        const allList = document.getElementById("quiz_list");
        const loadingHTML = '<div class="col-12 text-center py-5"><div class="spinner-border text-primary"></div></div>';
        
        recList.innerHTML = loadingHTML;
        allList.innerHTML = loadingHTML;

        // Gather Params
        const params = new URLSearchParams({
            user_id: userId,
            search: document.getElementById("searchInput").value,
            has_time_limit: document.getElementById("timeFilter").value,
            subject: document.getElementById("subjectFilter").value
        });

        fetch(`${API}?${params.toString()}`)
            .then(res => res.json())
            .then(data => {
                displayRecommended(data.data.recommended);
                displayAll(data.data.all);
            })
            .catch(err => {
                console.error(err);
                recList.innerHTML = '<div class="alert alert-danger">Failed to load quizzes.</div>';
            });
    }

    function displayRecommended(list) {
        const div = document.getElementById("recommended_list");
        if (!list || list.length === 0) {
            div.innerHTML = `<div class="col-12"><div class="alert alert-light border text-center text-muted">No specific recommendations found. Add a "Preferred Subject" to your profile!</div></div>`;
            return;
        }
        div.innerHTML = list.map(buildCard).join("");
    }

    function displayAll(list) {
        const div = document.getElementById("quiz_list");
        if (!list || list.length === 0) {
            div.innerHTML = `<div class="col-12 text-center text-muted py-5">No quizzes match your filters.</div>`;
            return;
        }
        div.innerHTML = list.map(buildCard).join("");
    }
</script>
</body>
</html>