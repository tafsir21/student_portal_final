<?php 
    include '../config.php';
    include '../route.php';

    auth_check($page_url);
    auth_info_check($page_url, $has_info);

    // Fetch User Data
    $profile_user_id = $_SESSION['user_id'];
    $user_data = null;
    
    try {
        // Direct DB fetch for speed
        $stmt = $pdo->prepare("SELECT * FROM student_info WHERE user_id = ?");
        $stmt->execute([$profile_user_id]);
        $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        die("Failed to fetch user data");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Recommendation</title>
    <?php include ROOT_PATH . "file/css_file.php"; ?>
    <style>
        .uni-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            background: #fff;
        }
    </style>
</head>
<body>

<?php include ROOT_PATH . "comp/Navbar.php"; ?>
    <div class="page-body">
        <section class="mb-5 pb-4">
            <div class="container">
                <div class="row g-4 mb-4 pb-3">
                    <div class="col-12 text-center mb-4">
                        <h2 class="display-5 fw-bold text-primary mb-2">Universities</h2>
                        <p class="lead text-muted">Three powerful tools for your success journey</p>
                    </div>
                    
                    <section class="">
                        
                        <div class="card border-0 shadow-sm mb-5">
                            <div class="card-body p-4">
                                <h4 class="section-header"><i class="bi bi-search me-2"></i>Find Your University</h4>
                                <p class="text-muted mb-4 small">Filter by location, cost, or group to find the perfect match for your career.</p>

                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <div class="form-floating">
                                            <input id="searchInput" class="form-control" placeholder="Search">
                                            <label for="searchInput">Search by University Name, Subject Name or Location...</label>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-floating">
                                            <select id="groupFilter" class="form-select">
                                                <option value="">Any</option>
                                                <option value="science">Science</option>
                                                <option value="arts">Arts</option>
                                                <option value="commerce">Commerce</option>
                                            </select>
                                            <label for="groupFilter">Group Type</label>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-floating">
                                            <select id="durationFilter" class="form-select">
                                                <option value="">Any</option>
                                                <option value="4">4 Years</option>
                                                <option value="5">5 Years</option>
                                            </select>
                                            <label for="durationFilter">Duration</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input id="locationFilter" class="form-control" placeholder="Location">
                                            <label for="locationFilter">Preferred Location</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">Min Fee</span>
                                            <input id="tuitionMin" type="number" class="form-control" placeholder="0">
                                            <span class="input-group-text bg-light">Max Fee</span>
                                            <input id="tuitionMax" type="number" class="form-control" placeholder="Any">
                                        </div>
                                    </div>

                                    <div class="col-md-6 d-grid">
                                        <button class="btn btn-primary btn-lg" onclick="loadUniversities()">
                                            <i class="bi bi-funnel-fill me-2"></i>Apply Filters
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <h4 class="section-header">🎓 Your Academic Profile</h4>
                            <div class="row g-3">
                                <div class="col-4">
                                    <div class="p-3 stat-card text-center">
                                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">SSC GPA</small>
                                        <div class="h3 fw-bold mb-0 text-dark"><?php echo $user_data['ssc_gpa'] ?? 'N/A'; ?></div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-3 stat-card text-center" style="border-left-color: #198754;">
                                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">HSC GPA</small>
                                        <div class="h3 fw-bold mb-0 text-dark"><?php echo $user_data['hsc_gpa'] ?? 'N/A'; ?></div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-3 stat-card text-center" style="border-left-color: #ffc107;">
                                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Bachelor</small>
                                        <div class="h3 fw-bold mb-0 text-dark"><?php echo $user_data['bachelor_cgpa'] ?? 'N/A'; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <div class="d-flex align-items-center mb-4">
                                <h4 class="section-header mb-0 me-3">✨ Recommended for You</h4>
                                <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>Best Match</span>
                            </div>
                            <div id="recommended_list" class="row g-4"></div>
                        </div>

                        <div>
                            <h4 class="section-header">📚 Browse All Universities</h4>
                            <div id="university_list" class="row g-4"></div>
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
    const API = "<?= $api_url ?>/algo/university_recom.php";

    document.addEventListener("DOMContentLoaded", () => {
        loadUniversities();
    });

    // --- UPDATED LOGIC FOR BACHELOR VS MASTERS ---

    function getProgramType(min_bachelor) {
        // Fix: Ensure we check if it is greater than 0, treating "0.00" as Bachelor
        if (min_bachelor && parseFloat(min_bachelor) > 0) {
            return "Masters Program";
        }
        return "Bachelor Program";
    }

    function getGPA(u) {
        // Fix: Only show Bachelor Requirement if it's > 0
        if (u.min_bachelor_cgpa && parseFloat(u.min_bachelor_cgpa) > 0) {
            return `
                <div class="col-12 mt-2">
                    <small class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Requirements</small>
                    <div class="text-dark fw-medium fs-6">Bachelor CGPA: ${u.min_bachelor_cgpa}</div>
                </div>
            `;
        }
        return `
            <div class="col-12 mt-2">
                <small class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Requirements</small>
                <div class="text-dark fw-medium fs-6">SSC: ${u.min_ssc_gpa} <span class="text-muted mx-1">|</span> HSC: ${u.min_hsc_gpa}</div>
            </div>
        `;
    }

    // --- ORIGINAL DESIGN PRESERVED ---
    
    function buildCard(u) {
        const program = getProgramType(u.min_bachelor_cgpa);
        
        return `
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border border-light-subtle shadow-sm">
                <div class="card-body p-4">
                    
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h5 class="card-title fw-bold text-dark mb-0">${u.university_name}</h5>
                        </div>
                        <div class="text-secondary small">
                            <i class="bi bi-geo-alt me-1"></i> ${u.location}
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 mb-1">
                            <span class="badge border border-dark text-dark fw-normal rounded-pill px-3">
                                ${program}
                            </span>
                        </div>

                        <div class="col-6">
                            <small class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Subject</small>
                            <div class="fw-bold text-dark text-truncate" title="${u.subject_name}">${u.subject_name}</div>
                        </div>

                        <div class="col-6">
                            <small class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Est. Fee</small>
                            <div class="fw-bold text-dark">${parseFloat(u.tuition_fee).toLocaleString()} <span class="fw-normal text-muted small">BDT</span></div>
                        </div>

                        ${getGPA(u)}
                    </div>

                </div>

                <div class="card-footer bg-white border-top p-3">
                     ${u.website 
                        ? `<a href="${u.website}" target="_blank" class="btn btn-dark w-100 btn-sm fw-medium py-2">Visit Website <i class="bi bi-arrow-up-right ms-1" style="font-size: 0.75rem;"></i></a>`
                        : `<button class="btn btn-outline-secondary w-100 btn-sm py-2" disabled>Website Unavailable</button>`}
                </div>
            </div>
        </div>
        `;
    }

    function loadUniversities() {
        const recList = document.getElementById("recommended_list");
        const allList = document.getElementById("university_list");
        
        const loadingHTML = '<div class="col-12 text-center py-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2 text-muted">Finding the best matches...</p></div>';
        
        if(recList.innerHTML === "") recList.innerHTML = loadingHTML;
        if(allList.innerHTML === "") allList.innerHTML = loadingHTML;

        const params = new URLSearchParams({
            user_id: userId,
            search: document.getElementById("searchInput").value,
            group_type: document.getElementById("groupFilter").value,
            duration_years: document.getElementById("durationFilter").value,
            location: document.getElementById("locationFilter").value,
            tuition_min: document.getElementById("tuitionMin").value,
            tuition_max: document.getElementById("tuitionMax").value
        });

        fetch(`${API}?${params.toString()}`)
            .then(res => res.json())
            .then(data => {
                displayRecommended(data.data.recommended);
                displayAll(data.data.all);
            })
            .catch(err => {
                console.error(err);
                recList.innerHTML = '<div class="alert alert-danger">Failed to load data.</div>';
            });
    }

    function displayRecommended(list) {
        const div = document.getElementById("recommended_list");
        if (list.length === 0) {
            div.innerHTML = `<div class="col-12"><div class="alert alert-light border text-center text-muted py-4"><i class="bi bi-info-circle mb-2 fs-4 d-block"></i>No specific recommendations found based on your criteria.</div></div>`;
            return;
        }
        div.innerHTML = list.map(buildCard).join("");
    }

    function displayAll(list) {
        const div = document.getElementById("university_list");
        if (list.length === 0) {
            div.innerHTML = `<div class="col-12"><div class="text-center text-muted py-5"><i class="bi bi-search mb-2 fs-1 opacity-25"></i><p>No universities match your search filters.</p></div></div>`;
            return;
        }
        div.innerHTML = list.map(buildCard).join("");
    }
</script>
</body>
</html>