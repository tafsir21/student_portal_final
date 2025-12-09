<?php 
    include '../../../config.php';
    include '../../../route.php';

    admin_token_check($page_url);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudentPortal - University Management</title>
    <?php include ROOT_PATH . "file/css_file.php"; ?>
</head>
<body>
    <!-- Add University Modal -->
    <div class="modal fade" id="addUniversityModal" tabindex="-1" aria-labelledby="addUniversityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUniversityModalLabel">Add New University</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="universityForm">
                        <div id="message"></div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="university_name" class="form-label">University Name *</label>
                                <input type="text" class="form-control" id="university_name" name="university_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="location" name="location">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="website" class="form-label">Website</label>
                            <input type="url" class="form-control" id="website" name="website" placeholder="https://example.com">
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="min_ssc_gpa" class="form-label">Min SSC GPA (0-5)</label>
                                <input type="number" class="form-control" id="min_ssc_gpa" name="min_ssc_gpa" step="0.01" min="0" max="5">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="min_hsc_gpa" class="form-label">Min HSC GPA (0-5)</label>
                                <input type="number" class="form-control" id="min_hsc_gpa" name="min_hsc_gpa" step="0.01" min="0" max="5">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="min_bachelor_cgpa" class="form-label">Min Bachelor CGPA (0-4)</label>
                                <input type="number" class="form-control" id="min_bachelor_cgpa" name="min_bachelor_cgpa" step="0.01" min="0" max="4">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="reset" class="btn btn-secondary me-2">Reset</button>
                            <button type="submit" class="btn btn-primary">Add University</button>
                        </div>
                    </form>  
                </div>
            </div>
        </div>
    </div>

    <!-- Edit University Modal -->
    <div class="modal fade" id="editUniversityModal" tabindex="-1" aria-labelledby="editUniversityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUniversityModalLabel">Edit University</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editUniversityForm">
                        <div id="editMessage"></div>
                        <input type="hidden" id="edit_id" name="id">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_university_name" class="form-label">University Name *</label>
                                <input type="text" class="form-control" id="edit_university_name" name="university_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="edit_location" name="location">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="edit_website" class="form-label">Website</label>
                            <input type="url" class="form-control" id="edit_website" name="website" placeholder="https://example.com">
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="edit_min_ssc_gpa" class="form-label">Min SSC GPA (0-5)</label>
                                <input type="number" class="form-control" id="edit_min_ssc_gpa" name="min_ssc_gpa" step="0.01" min="0" max="5">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="edit_min_hsc_gpa" class="form-label">Min HSC GPA (0-5)</label>
                                <input type="number" class="form-control" id="edit_min_hsc_gpa" name="min_hsc_gpa" step="0.01" min="0" max="5">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="edit_min_bachelor_cgpa" class="form-label">Min Bachelor CGPA (0-4)</label>
                                <input type="number" class="form-control" id="edit_min_bachelor_cgpa" name="min_bachelor_cgpa" step="0.01" min="0" max="4">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update University</button>
                        </div>
                    </form>  
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete "<strong id="deleteUniversityName"></strong>"?</p>
                    <p class="text-danger">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Navigation -->
            <div class="col-md-3 col-lg-2 bg-light p-0 vh-100">
                <?php include ROOT_PATH . "comp/DashboardSidebar.php"; ?>
            </div>

            <!-- Main Content Area -->
            <div class="col-md-9 col-lg-10 p-4">
                <nav class="d-flex justify-content-between align-items-center mb-3">
                    <h2>Student Manager</h2>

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

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card border-primary">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="bi bi-building fs-1 text-primary"></i>
                                    </div>
                                    <div>
                                        <h4 class="card-title text-primary" id="totalUniversities">0</h4>
                                        <p class="card-text mb-0">Total Students</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table Section -->
                <div class="">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between flex-column flex-md-row">
                                <div class="d-flex align-items-center w-100 w-md-auto">
                                    <div class="input-group me-2" style="min-width: 250px;">
                                        <input type="text" class="form-control" placeholder="Search universities..." id="searchInput">
                                        <button class="btn btn-outline-secondary" type="button" id="clearSearchBtn" style="display: none;" onclick="clearSearch()" title="Clear search">
                                            &times;
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="tableMessage"></div>
                            
                            <!-- Loading Spinner -->
                            <div id="loading" class="text-center" style="display: none;">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-2">Loading Student Info...</p>
                            </div>

                            <!-- Universities Table -->
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="universitiesTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>University Name</th>
                                            <th>Location</th>
                                            <th>Website</th>
                                            <th>Min SSC GPA</th>
                                            <th>Min HSC GPA</th>
                                            <th>Min Bachelor CGPA</th>
                                            <th>Created At</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Data will be loaded by JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include ROOT_PATH . "file/js_file.php"; ?>
</body>
</html>