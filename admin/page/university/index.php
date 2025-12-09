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
                    <h2>University Manager</h2>

                    <div class="navbar-list dropdown">
                        <button class="btn dropdown-toggle" type="button" id="profileDropdownDesktop" data-bs-toggle="dropdown" aria-expanded="false">
                            <img class="border profile-pic profile-pic-sm rounded-circle" 
                                src="<?php echo $lib_url?>/image/admin-pp.jpg" 
                                alt="Profile">
                            Admin
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdownDesktop">
                            <li><a class="dropdown-item" href="<?php echo $app_url?>">Website</a></li>
                            <li><a class="dropdown-item" href="<?php echo $app_url?>/admin/">Dashboard</a></li>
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
                                        <p class="card-text mb-0">Total Universities</p>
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
                                    <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addUniversityModal">Add University</button>
                                    <button class="btn btn-outline-secondary" onclick="fetchUniversities(currentSearchTerm)">Refresh</button>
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
                                <p class="mt-2">Loading universities...</p>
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
<script>
    // Global variables
    let currentSearchTerm = '';
    let searchTimeout = null;
    let currentDeleteId = null;

    // API endpoints
    const API_BASE = '<?php echo $api_url?>';
    const API = {
        CREATE: API_BASE + '/create/add_university.php',
        READ: API_BASE + '/get/get_university.php',
        READ_SINGLE: API_BASE + '/get/get_single_university.php',
        UPDATE: API_BASE + '/update/update_university.php',
        DELETE: API_BASE + '/delete/delete_university.php'
    };

    // ========== INITIALIZATION ==========
    document.addEventListener('DOMContentLoaded', function() {
        fetchUniversities();
        setupSearch();
        setupModalEvents();
    });

    // ========== MODAL EVENT HANDLERS ==========
    function setupModalEvents() {
        // Add modal reset
        const addModal = document.getElementById('addUniversityModal');
        addModal.addEventListener('hidden.bs.modal', function () {
            document.getElementById('universityForm').reset();
            document.getElementById('message').innerHTML = '';
        });
        
        // Edit modal reset
        const editModal = document.getElementById('editUniversityModal');
        editModal.addEventListener('hidden.bs.modal', function () {
            document.getElementById('editUniversityForm').reset();
            document.getElementById('editMessage').innerHTML = '';
        });

        // Delete modal reset
        const deleteModal = document.getElementById('deleteConfirmationModal');
        deleteModal.addEventListener('hidden.bs.modal', function () {
            currentDeleteId = null;
            document.getElementById('deleteUniversityName').textContent = '';
        });
    }

    // ========== SEARCH FUNCTIONALITY ==========
    function setupSearch() {
        const searchInput = document.getElementById('searchInput');
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.trim();
            currentSearchTerm = searchTerm;
            toggleClearSearchButton();
            
            // Debouncing
            if (searchTimeout) {
                clearTimeout(searchTimeout);
            }
            
            searchTimeout = setTimeout(() => {
                fetchUniversities(searchTerm);
            }, 300);
        });
        
        // Enter key support
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                currentSearchTerm = searchTerm;
                fetchUniversities(searchTerm);
            }
        });
        
        toggleClearSearchButton();
    }

    function toggleClearSearchButton() {
        const clearBtn = document.getElementById('clearSearchBtn');
        const searchInput = document.getElementById('searchInput');
        clearBtn.style.display = searchInput.value.trim() !== '' ? 'block' : 'none';
    }

    function clearSearch() {
        const searchInput = document.getElementById('searchInput');
        searchInput.value = '';
        currentSearchTerm = '';
        toggleClearSearchButton();
        fetchUniversities();
    }

    // ========== CRUD OPERATIONS ==========
    // CREATE - Add University
    document.getElementById('universityForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const messageDiv = document.getElementById('message');
        
        submitBtn.disabled = true;
        submitBtn.textContent = 'Adding...';
        messageDiv.innerHTML = '';
        
        fetch(API.CREATE, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage(messageDiv, data.message, 'success');
                this.reset();
                
                setTimeout(() => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('addUniversityModal'));
                    modal.hide();
                    fetchUniversities();
                }, 1500);
                
            } else {
                showMessage(messageDiv, data.message, 'danger');
            }
        })
        .catch(error => {
            showMessage(messageDiv, 'Network error occurred', 'danger');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Add University';
        });
    });

    // READ - Fetch Universities
    async function fetchUniversities(searchTerm = '') {
        const loadingDiv = document.getElementById('loading');
        const universitiesTable = document.getElementById('universitiesTable');
        const messageDiv = document.getElementById('tableMessage');

        try {
            loadingDiv.style.display = 'block';
            universitiesTable.style.display = 'none';
            messageDiv.innerHTML = '';

            let url = API.READ;
            if (searchTerm) {
                url += '?q=' + encodeURIComponent(searchTerm);
            }

            const response = await fetch(url);
            const data = await response.json();

            if (data.success) {
                displayUniversities(data.data);
                updateStats(data.data.length);
                universitiesTable.style.display = 'table';
                
                if (searchTerm) {
                    showTableMessage(`Found ${data.count} universities matching "${searchTerm}"`, 'info');
                }
            } else {
                showTableMessage(data.message, 'danger');
            }
        } catch (error) {
            showTableMessage('Network error occurred while fetching universities', 'danger');
        } finally {
            loadingDiv.style.display = 'none';
        }
    }

    // READ SINGLE - Fetch University by ID
    async function fetchUniversityById(id) {
        try {
            const response = await fetch(API.READ_SINGLE + '?id=' + id);
            const data = await response.json();
            
            if (data.success) {
                return data.data;
            } else {
                throw new Error(data.message);
            }
        } catch (error) {
            throw new Error('Failed to fetch university data');
        }
    }

    // UPDATE - Edit University
    document.getElementById('editUniversityForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const messageDiv = document.getElementById('editMessage');
        
        submitBtn.disabled = true;
        submitBtn.textContent = 'Updating...';
        messageDiv.innerHTML = '';
        
        // Convert to JSON
        const jsonData = {};
        formData.forEach((value, key) => {
            jsonData[key] = value === '' ? null : value;
        });
        
        fetch(API.UPDATE, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(jsonData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage(messageDiv, data.message, 'success');
                
                setTimeout(() => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editUniversityModal'));
                    modal.hide();
                    fetchUniversities(currentSearchTerm);
                }, 1500);
                
            } else {
                showMessage(messageDiv, data.message, 'danger');
            }
        })
        .catch(error => {
            showMessage(messageDiv, 'Network error occurred', 'danger');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Update University';
        });
    });

    // DELETE - Remove University
    function showDeleteConfirmation(id, name) {
        currentDeleteId = id;
        document.getElementById('deleteUniversityName').textContent = name;
        
        const modal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
        modal.show();
    }

    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (!currentDeleteId) return;
        
        const btn = this;
        btn.disabled = true;
        btn.textContent = 'Deleting...';
        
        fetch(API.DELETE, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: currentDeleteId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showTableMessage(data.message, 'success');
                const modal = bootstrap.Modal.getInstance(document.getElementById('deleteConfirmationModal'));
                modal.hide();
                fetchUniversities(currentSearchTerm);
            } else {
                showTableMessage(data.message, 'danger');
            }
        })
        .catch(error => {
            showTableMessage('Network error occurred while deleting university', 'danger');
        })
        .finally(() => {
            btn.disabled = false;
            btn.textContent = 'Delete';
        });
    });

    // ========== DISPLAY FUNCTIONS ==========
    function displayUniversities(universities) {
        const tbody = document.querySelector('#universitiesTable tbody');
        
        if (universities.length === 0) {
            const noResultsMessage = currentSearchTerm ? 
                `No universities found matching "${currentSearchTerm}"` : 
                'No universities found';
                
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-muted">${noResultsMessage}</td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = universities.map(university => `
            <tr>
                <td>${university.id}</td>
                <td>${escapeHtml(university.university_name)}</td>
                <td>${escapeHtml(university.location || 'N/A')}</td>
                <td>
                    ${university.website ? 
                        `<a href="${university.website}" target="_blank">${escapeHtml(university.website)}</a>` : 
                        'N/A'
                    }
                </td>
                <td>${formatDate(university.created_at)}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="editUniversity(${university.id})">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="showDeleteConfirmation(${university.id}, '${escapeHtml(university.university_name)}')">
                        <i class="bi bi-trash"></i> Remove
                    </button>
                </td>
            </tr>
        `).join('');
    }

    function editUniversity(id) {
        fetchUniversityById(id)
            .then(university => {
                document.getElementById('edit_id').value = university.id;
                document.getElementById('edit_university_name').value = university.university_name;
                document.getElementById('edit_location').value = university.location || '';
                document.getElementById('edit_website').value = university.website || '';
                
                const modal = new bootstrap.Modal(document.getElementById('editUniversityModal'));
                modal.show();
            })
            .catch(error => {
                showTableMessage('Error loading university data', 'danger');
            });
    }

    function updateStats(count) {
        document.getElementById('totalUniversities').textContent = count;
    }

    // ========== UTILITY FUNCTIONS ==========
    function escapeHtml(unsafe) {
        if (unsafe === null || unsafe === undefined) return 'N/A';
        return unsafe.toString()
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        return date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
    }

    function showMessage(element, text, type) {
        element.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${text}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
    }

    function showTableMessage(text, type) {
        showMessage(document.getElementById('tableMessage'), text, type);
    }
</script>
</html>