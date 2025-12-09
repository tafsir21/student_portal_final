<?php 
    include '../../config.php';
    include '../../route.php';

    auth_check($page_url);
    auth_info_check($page_url, $has_info);
    auth_company_check($page_url);

    // Get current user's data
    $profile_user_id = $_SESSION['user_id'];
    $user_data = null;
    $account_type = $_SESSION['account_type'];
    $own_profile = false;
    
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
        } else {
            die($result['message']);
        }
    } catch (Exception $e) {
        die("Failed to fetch user data");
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
    

    <!-- ADD JOB MODAL -->
    <div class="modal fade" id="addJobModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Post a New Job</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addJobForm">
                        <div id="addMessage"></div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Job Title *</label>
                                <input type="text" name="job_title" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Job Type *</label>
                                <select name="job_type" class="form-select" required>
                                    <option value="Full Time">Full Time</option>
                                    <option value="Part Time">Part Time</option>
                                    <option value="Contract">Contract</option>
                                    <option value="Remote">Remote</option>
                                    <option value="Internship">Internship</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Location *</label>
                                <input type="text" name="location" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Salary Range</label>
                                <input type="text" name="salary_range" class="form-control" placeholder="e.g. 50k-80k BDT">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description *</label>
                                <textarea name="description" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Skills (Comma Separated)</label>
                                <input type="text" name="skills" class="form-control" placeholder="PHP, MySQL, React...">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Vacancy *</label>
                                <input type="number" name="vacancy" class="form-control" value="1" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Deadline *</label>
                                <input type="date" name="deadline" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select name="is_active" class="form-select">
                                    <option value="1">Active</option>
                                    <option value="0">Draft/Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Post Job</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- EDIT JOB MODAL -->
    <div class="modal fade" id="editJobModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Job</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editJobForm">
                        <input type="hidden" name="id" id="edit_id">
                        <div id="editMessage"></div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Job Title *</label>
                                <input type="text" name="job_title" id="edit_job_title" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Job Type *</label>
                                <select name="job_type" id="edit_job_type" class="form-select" required>
                                    <option value="Full Time">Full Time</option>
                                    <option value="Part Time">Part Time</option>
                                    <option value="Contract">Contract</option>
                                    <option value="Remote">Remote</option>
                                    <option value="Internship">Internship</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Location *</label>
                                <input type="text" name="location" id="edit_location" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Salary Range</label>
                                <input type="text" name="salary_range" id="edit_salary_range" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description *</label>
                                <textarea name="description" id="edit_description" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Skills</label>
                                <input type="text" name="skills" id="edit_skills" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Vacancy *</label>
                                <input type="number" name="vacancy" id="edit_vacancy" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Deadline *</label>
                                <input type="date" name="deadline" id="edit_deadline" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select name="is_active" id="edit_is_active" class="form-select">
                                    <option value="1">Active</option>
                                    <option value="0">Draft/Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update Job</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- DELETE CONFIRMATION MODAL -->
    <div class="modal fade" id="deleteJobModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Job</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="delete_job_title"></strong>?</p>
                    <p class="text-danger small mb-0"><i class="bi bi-exclamation-triangle"></i> This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete Permanently</button>
                </div>
            </div>
        </div>
    </div>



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
                            <h2>Manage Job</h2>
                        </div>

                        <!-- Main Content Area -->
                        <div class="">
                            
                            <div class="row mb-4">
                                <div class="col-10">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body p-2">
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-0 ps-3"><i class="bi bi-search text-muted"></i></span>
                                                <input type="text" id="searchInput" class="form-control border-0" placeholder="Search by Job Title or Location...">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addJobModal">
                                        <i class="bi bi-plus-lg me-1"></i> Post New Job
                                    </button>
                                </div>
                            </div>

                            <!-- Search Bar -->

                            <!-- Data Table -->
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0" id="jobsTable">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th class="ps-4">Title</th>
                                                    <th>Type</th>
                                                    <th>Location</th>
                                                    <th>Applicants</th>
                                                    <th>Deadline</th>
                                                    <th>Status</th>
                                                    <th class="text-end pe-4">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="jobsTableBody">
                                                <!-- Data injected by JS -->
                                                <tr><td colspan="7" class="text-center py-5 text-muted">Loading...</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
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
    const API = {
        LIST: "<?= $api_url ?>/get/get_jobs.php",
        ADD: "<?= $api_url ?>/create/add_job.php",
        UPDATE: "<?= $api_url ?>/update/update_job.php",
        DELETE: "<?= $api_url ?>/delete/delete_job.php"
    };

    let deleteId = null;

    // --- 1. LOAD JOBS ---
    async function loadJobs(search = '') {
        try {
            const res = await fetch(`${API.LIST}?search=${encodeURIComponent(search)}`);
            const data = await res.json();
            
            const tbody = document.getElementById('jobsTableBody');
            
            if (!data.success) {
                tbody.innerHTML = `<tr><td colspan="7" class="text-center text-danger py-4">${data.message}</td></tr>`;
                return;
            }

            if (data.data.length === 0) {
                tbody.innerHTML = `<tr><td colspan="7" class="text-center text-muted py-5">No jobs found. Post your first job!</td></tr>`;
                return;
            }

            tbody.innerHTML = data.data.map(job => `
                <tr>
                    <td class="ps-4">
                        <div class="fw-bold text-dark">${job.job_title}</div>
                        <small class="text-muted">${job.salary_range || 'Negotiable'}</small>
                    </td>
                    <td><span class="badge bg-light text-dark border">${job.job_type}</span></td>
                    <td><small>${job.location}</small></td>
                    <td><span class="badge bg-info bg-opacity-10 text-info">0</span></td> <!-- Placeholder for logic -->
                    <td><small class="${new Date(job.deadline) < new Date() ? 'text-danger fw-bold' : ''}">${job.deadline}</small></td>
                    <td>
                        ${job.is_active == 1 
                            ? '<span class="badge bg-success bg-opacity-10 text-success"><i class="bi bi-check-circle me-1"></i>Active</span>' 
                            : '<span class="badge bg-secondary bg-opacity-10 text-secondary">Inactive</span>'}
                    </td>
                    <td class="text-end pe-4">
                        <button class="btn btn-sm btn-outline-primary me-1" 
                            onclick='openEditModal(${JSON.stringify(job).replace(/'/g, "&#39;")})'>
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" 
                            onclick="openDeleteModal(${job.id}, '${job.job_title.replace(/'/g, "\\'")}')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');

        } catch (error) {
            console.error(error);
        }
    }

    // --- 2. ADD JOB ---
    document.getElementById('addJobForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        const obj = Object.fromEntries(formData.entries());

        const res = await fetch(API.ADD, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(obj)
        });
        const data = await res.json();

        const msgDiv = document.getElementById('addMessage');
        msgDiv.innerHTML = `<div class="alert alert-${data.success ? 'success' : 'danger'} py-2">${data.message}</div>`;

        if (data.success) {
            e.target.reset();
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('addJobModal')).hide();
                msgDiv.innerHTML = ''; // Clear message
                loadJobs();
            }, 1000);
        }
    });

    // --- 3. EDIT JOB ---
    function openEditModal(job) {
        document.getElementById('edit_id').value = job.id;
        document.getElementById('edit_job_title').value = job.job_title;
        document.getElementById('edit_job_type').value = job.job_type;
        document.getElementById('edit_location').value = job.location;
        document.getElementById('edit_salary_range').value = job.salary_range;
        document.getElementById('edit_description').value = job.description;
        document.getElementById('edit_skills').value = job.skills;
        document.getElementById('edit_vacancy').value = job.vacancy;
        document.getElementById('edit_deadline').value = job.deadline;
        document.getElementById('edit_is_active').value = job.is_active;

        new bootstrap.Modal(document.getElementById('editJobModal')).show();
    }

    document.getElementById('editJobForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        const obj = Object.fromEntries(formData.entries());

        const res = await fetch(API.UPDATE, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(obj)
        });
        const data = await res.json();

        const msgDiv = document.getElementById('editMessage');
        msgDiv.innerHTML = `<div class="alert alert-${data.success ? 'success' : 'danger'} py-2">${data.message}</div>`;

        if (data.success) {
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('editJobModal')).hide();
                msgDiv.innerHTML = '';
                loadJobs();
            }, 1000);
        }
    });

    // --- 4. DELETE JOB ---
    function openDeleteModal(id, title) {
        deleteId = id;
        document.getElementById('delete_job_title').innerText = title;
        new bootstrap.Modal(document.getElementById('deleteJobModal')).show();
    }

    document.getElementById('confirmDeleteBtn').addEventListener('click', async () => {
        if (!deleteId) return;

        const res = await fetch(API.DELETE, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ id: deleteId })
        });
        const data = await res.json();

        bootstrap.Modal.getInstance(document.getElementById('deleteJobModal')).hide();
        
        if (data.success) {
            loadJobs(); // Refresh table
        } else {
            alert("Error: " + data.message);
        }
    });

    // --- SEARCH LISTENER ---
    document.getElementById('searchInput').addEventListener('input', (e) => {
        loadJobs(e.target.value.trim());
    });

    // --- INIT ---
    document.addEventListener('DOMContentLoaded', () => loadJobs());

</script>
</body>
</html>