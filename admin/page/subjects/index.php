<?php 
    include '../../../config.php';
    include '../../../route.php';
    admin_token_check($page_url);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Subject Manager</title>
<?php include ROOT_PATH . "file/css_file.php"; ?>
</head>

<body>

<!-- ADD SUBJECT MODAL -->
<div class="modal fade" id="addSubjectModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add New Subject</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="addSubjectForm">
                    <div id="addMessage"></div>

                    <div class="row">
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Subject Name *</label>
                            <input type="text" name="subject_name" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">University *</label>
                            <select class="form-control" name="university_id" id="add_university" required></select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Total Seat *</label>
                            <input type="number" name="total_seat" class="form-control" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Group Type *</label>
                            <select name="group_type" class="form-control" required>
                                <option value="all">All</option>
                                <option value="science">Science</option>
                                <option value="arts">Arts</option>
                                <option value="commerce">Commerce</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Duration (Years)</label>
                            <input type="number" name="duration_years" class="form-control" value="4">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tuition Fee</label>
                            <input type="number" step="0.01" name="tuition_fee" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Min SSC GPA</label>
                            <input type="number" step="0.01" name="min_ssc_gpa" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Min HSC GPA</label>
                            <input type="number" step="0.01" name="min_hsc_gpa" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Min Bachelor CGPA</label>
                            <input type="number" step="0.01" name="min_bachelor_cgpa" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Is Active</label>
                            <select class="form-control" name="is_active">
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="reset" class="btn btn-secondary me-2">Reset</button>
                        <button type="submit" class="btn btn-primary">Add</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<!-- EDIT SUBJECT MODAL -->
<div class="modal fade" id="editSubjectModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Subject</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="editSubjectForm">
                    <div id="editMessage"></div>
                    <input type="hidden" name="id" id="edit_id">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Subject Name *</label>
                            <input type="text" name="subject_name" id="edit_subject_name" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">University *</label>
                            <select class="form-control" name="university_id" id="edit_university"></select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Total Seat *</label>
                            <input type="number" name="total_seat" id="edit_total_seat" class="form-control" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Group Type *</label>
                            <select id="edit_group_type" name="group_type" class="form-control" required>
                                <option value="all">All</option>
                                <option value="science">Science</option>
                                <option value="arts">Arts</option>
                                <option value="commerce">Commerce</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Duration (Years)</label>
                            <input type="number" id="edit_duration_years" name="duration_years" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tuition Fee</label>
                            <input type="number" step="0.01" id="edit_tuition_fee" name="tuition_fee" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Min SSC GPA</label>
                            <input type="number" step="0.01" id="edit_min_ssc_gpa" name="min_ssc_gpa" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Min HSC GPA</label>
                            <input type="number" step="0.01" id="edit_min_hsc_gpa" name="min_hsc_gpa" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Min Bachelor CGPA</label>
                            <input type="number" step="0.01" id="edit_min_bachelor_cgpa" name="min_bachelor_cgpa" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Is Active</label>
                            <select class="form-control" id="edit_is_active" name="is_active">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<!-- DELETE MODAL -->
<div class="modal fade" id="deleteSubjectModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p>Delete <strong id="delete_subject_name"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>

        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-3 col-lg-2 bg-light p-0 vh-100">
            <?php include ROOT_PATH . "comp/DashboardSidebar.php"; ?>
        </div>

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
            <div class="d-flex justify-content-between mb-3">
                <input type="text" class="form-control" placeholder="Search..." id="searchBox">
                
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSubjectModal">Add Subject</button>
            </div>


            <div id="messageTable"></div>

            <div class="table-responsive">
                <table class="table table-striped table-hover" id="subjectTable">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Subject</th>
                            <th>University</th>
                            <th>Seats</th>
                            <th>Group</th>
                            <th>Duration</th>
                            <th>Fee</th>
                            <th>Active</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?php include ROOT_PATH . "file/js_file.php"; ?>

<script>
    const API = {
        LIST: "<?php echo $api_url ?>/get/get_subjects.php",
        ADD: "<?php echo $api_url ?>/create/add_subject.php",
        UPDATE: "<?php echo $api_url ?>/update/update_subject.php",
        DELETE: "<?php echo $api_url ?>/delete/delete_subject.php",
        UNIVERSITIES: "<?php echo $api_url ?>/get/get_university.php",
    };

    let DELETE_ID = null;

    /* Load Universities */
    async function loadUniversities(selectId) {
        let res = await fetch(API.UNIVERSITIES);
        let data = await res.json();
        let html = data.data.map(u => `<option value="${u.id}">${u.university_name}</option>`).join("");
        document.getElementById(selectId).innerHTML = html;
    }

    /* Load Subjects */
    async function loadSubjects(search = "") {
        let url = API.LIST + "?search=" + encodeURIComponent(search);
        let res = await fetch(url);
        let data = await res.json();

        if (!data.success) return;

        let tbody = document.querySelector("#subjectTable tbody");
        tbody.innerHTML = "";

        data.data.forEach(sub => {
            tbody.innerHTML += `
            <tr>
                <td>${sub.id}</td>
                <td>${sub.subject_name}</td>
                <td>${sub.university_name}</td>
                <td>${sub.total_seat}</td>
                <td>${sub.group_type}</td>
                <td>${sub.duration_years} yrs</td>
                <td>${sub.tuition_fee ?? "N/A"}</td>
                <td>${sub.is_active == 1 ? "✔ Active" : "✖ Inactive"}</td>

                <td>
                    <button class="btn btn-sm btn-outline-primary"
                        onclick="editSubject(${sub.id}, '${sub.subject_name}', '${sub.university_id}',
                        ${sub.total_seat}, '${sub.group_type}', ${sub.duration_years},
                        ${sub.tuition_fee ?? null}, ${sub.min_ssc_gpa ?? null},
                        ${sub.min_hsc_gpa ?? null}, ${sub.min_bachelor_cgpa ?? null},
                        ${sub.is_active})">
                        Edit
                    </button>

                    <button class="btn btn-sm btn-outline-danger"
                        onclick="deleteSubject(${sub.id}, '${sub.subject_name}')">
                        Delete
                    </button>
                </td>
            </tr>`;
        });
    }

    /* ============= ADD SUBJECT — FIXED ============= */
    document.getElementById("addSubjectForm").addEventListener("submit", async e => {
        e.preventDefault();

        let formData = new FormData(e.target);

        let res = await fetch(API.ADD, {
            method: "POST",
            body: formData
        });

        let data = await res.json();

        document.getElementById("addMessage").innerHTML = 
            `<div class="alert alert-${data.success ? "success" : "danger"}">${data.message}</div>`;

        if (data.success) {
            e.target.reset();
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById("addSubjectModal")).hide();
                loadSubjects();
            }, 1300);
        }
    });

    /* ============= EDIT SUBJECT ============= */
    document.getElementById("editSubjectForm").addEventListener("submit", async e => {
        e.preventDefault();

        let form = new FormData(e.target);
        let obj = {};
        form.forEach((v, k) => obj[k] = v);

        let res = await fetch(API.UPDATE, {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(obj)
        });

        let data = await res.json();

        document.getElementById("editMessage").innerHTML = 
            `<div class="alert alert-${data.success ? 'success' : 'danger'}">${data.message}</div>`;

        if (data.success) {
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById("editSubjectModal")).hide();
                loadSubjects();
            }, 1300);
        }
    });

    /* Fill Edit Modal */
    function editSubject(id, name, university_id, seat, group, duration, fee, ssc, hsc, bachelor, active) {
        document.getElementById("edit_id").value = id;
        document.getElementById("edit_subject_name").value = name;

        loadUniversities("edit_university").then(() => {
            document.getElementById("edit_university").value = university_id;
        });

        document.getElementById("edit_total_seat").value = seat;
        document.getElementById("edit_group_type").value = group;
        document.getElementById("edit_duration_years").value = duration;
        document.getElementById("edit_tuition_fee").value = fee;
        document.getElementById("edit_min_ssc_gpa").value = ssc;
        document.getElementById("edit_min_hsc_gpa").value = hsc;
        document.getElementById("edit_min_bachelor_cgpa").value = bachelor;
        document.getElementById("edit_is_active").value = active;

        new bootstrap.Modal(document.getElementById("editSubjectModal")).show();
    }

    /* ============= DELETE = SET is_active = 0 (Soft Delete) ============= */
    function deleteSubject(id, name) {
        DELETE_ID = id;
        document.getElementById("delete_subject_name").textContent = name;
        new bootstrap.Modal(document.getElementById("deleteSubjectModal")).show();
    }

    document.getElementById("confirmDelete").addEventListener("click", async () => {

        let res = await fetch(API.DELETE, {  // 🔥 Using UPDATE API instead of DELETE
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({
                id: DELETE_ID,
                is_active: 0     // 🔥 Set subject inactive
            })
        });

        let data = await res.json();

        bootstrap.Modal.getInstance(document.getElementById("deleteSubjectModal")).hide();
        loadSubjects();
    });

    /* Search */
    document.getElementById("searchBox").addEventListener("input", e => {
        loadSubjects(e.target.value.trim());
    });

    /* INIT */
    loadUniversities("add_university");
    loadSubjects();
</script>



</body>
</html>
