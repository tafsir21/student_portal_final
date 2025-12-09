<?php 
    include '../config.php';
    include '../route.php';

    auth_check($page_url);
    auth_info_check($page_url, $has_info);

    $user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudentPortal</title>
    <?php include ROOT_PATH . "file/css_file.php"; ?>

    <style>
        .job-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 18px;
            background: #fff;
        }
        .job-title {
            font-size: 1.25rem;
            font-weight: 600;
        }
        .company-name {
            font-size: .95rem;
            color: #666;
        }
    </style>
</head>

<body>
<?php include ROOT_PATH . "comp/Navbar.php"; ?>

<div class="page-body">
<section class="mb-5 pb-4">
<div class="container">

    <div class="row g-4 mb-4 pb-3">
        <div class="col-12 text-center mb-5">
            <h2 class="display-5 fw-bold text-primary mb-2">Jobs</h2>
            <p class="lead text-muted">Find the perfect job that matches your goals</p>
        </div>
    </div>

    <!-- FILTERS -->
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-body p-4">
            <h4 class="section-header"><i class="bi bi-search me-2"></i>Search & Filter Jobs</h4>
            <p class="text-muted mb-4 small">Filter by job type, location or keywords.</p>

            <div class="row g-3">
                <div class="col-md-12">
                    <div class="form-floating">
                        <input id="searchInput" class="form-control" placeholder="Search">
                        <label for="searchInput">Search by Job Title, Company or Skills...</label>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-floating">
                        <select id="jobType" class="form-select">
                            <option value="">Any</option>
                            <option value="Full Time">Full Time</option>
                            <option value="Part Time">Part Time</option>
                            <option value="Contract">Contract</option>
                            <option value="Remote">Remote</option>
                            <option value="Internship">Internship</option>
                        </select>
                        <label>Job Type</label>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-floating">
                        <input id="locationFilter" class="form-control" placeholder="Location">
                        <label>Location</label>
                    </div>
                </div>

                <div class="col-md-4 d-grid">
                    <button class="btn btn-primary btn-lg" onclick="loadJobs()">
                        <i class="bi bi-funnel-fill me-2"></i>Apply Filters
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- JOB LIST -->
    <div>
        <h4 class="section-header">📌 Available Job Postings</h4>
        <div id="job_list" class="row g-4"></div>
    </div>

</div>
</section>
</div>

<?php include ROOT_PATH . "comp/Footer.php"; ?>
<?php include ROOT_PATH . "file/js_file.php"; ?>

<script>
const userId = <?= $user_id ?>;
const API = "<?= $api_url ?>/algo/jobs_recom.php";

document.addEventListener("DOMContentLoaded", () => loadJobs());

// BUILD JOB CARD
function buildJobCard(j) {
    return `
    <div class="col-md-6 col-lg-4">
        <div class="job-card shadow-sm">
            <div class="job-title">${j.job_title}</div>
            <div class="company-name mb-1"><i class="bi bi-building"></i> ${j.company_name}</div>

            <div class="text-muted small mb-2">
                <i class="bi bi-geo-alt"></i> ${j.location}  
                <span class="mx-2">•</span>
                <i class="bi bi-briefcase"></i> ${j.job_type}
            </div>

            <div class="fw-bold mb-2">${j.salary_range || "Negotiable"}</div>

            <div class="small text-muted mb-3">${j.skills}</div>

            <a href="<?php echo $page_url?>/apply-job.php?id=${j.id}" class="btn btn-dark w-100 btn-sm">View Job</a>
        </div>
    </div>`;
}

// LOAD JOBS
function loadJobs() {

    const jobList = document.getElementById("job_list");
    jobList.innerHTML = `
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-primary"></div>
            <p class="mt-2 text-muted">Loading jobs...</p>
        </div>
    `;

    const params = new URLSearchParams({
        user_id: userId,
        search: document.getElementById("searchInput").value,
        job_type: document.getElementById("jobType").value,
        location: document.getElementById("locationFilter").value
    });

    fetch(`${API}?${params.toString()}`)
        .then(res => res.json())
        .then(data => {
            if (!data.success) {
                jobList.innerHTML = `<div class="alert alert-danger">Failed to load jobs</div>`;
                return;
            }
            displayJobs(data.data);
        })
        .catch(err => {
            jobList.innerHTML = `<div class="alert alert-danger">Error fetching job data</div>`;
        });
}

function displayJobs(list) {
    const div = document.getElementById("job_list");

    if (list.length === 0) {
        div.innerHTML = `
            <div class="col-12 text-center text-muted py-5">
                <i class="bi bi-search mb-2 fs-1 opacity-25"></i>
                <p>No jobs found based on your filters.</p>
            </div>`;
        return;
    }

    div.innerHTML = list.map(buildJobCard).join("");
}
</script>

</body>
</html>
