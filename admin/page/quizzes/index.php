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


<div class="modal fade" id="getQuizeQus">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Quize</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                </div>

        </div>
    </div>
</div>


<div class="modal fade" id="deleteConfirmationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete "<strong id="deleteQuizName"></strong>"?</p>
                <p class="text-danger">This action cannot be undone. All related questions and results will be removed.</p>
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

        <div class="col-md-3 col-lg-2 bg-light p-0 vh-100">
            <?php include ROOT_PATH . "comp/DashboardSidebar.php"; ?>
        </div>

        <div class="col-md-9 col-lg-10 p-4">

            <nav class="d-flex justify-content-between align-items-center mb-3">
                <h2>Quiz Manager</h2>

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
                
                <a class="btn btn-primary" href="<?php echo $app_url;?>/admin/page/quizzes/create.php">Add Quizzes</a>
            </div>


            <div id="messageTable"></div>

            <div class="table-responsive">
                <table class="table table-striped table-hover" id="subjectTable">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Subject</th>
                            <th>Total</th>
                            <th>Time Limit</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

        </div>
    </div>
</div>
<?php include ROOT_PATH . "file/js_file.php"; ?>
</body>
<script>
    const QUIZ_API = "<?php echo $api_url; ?>/get/get_quizzes.php";
    const QUIZ_DELETE_API = "<?php echo $api_url; ?>/delete/delete_quiz.php"; // Ensure this matches your PHP filename

    // Variable to track which ID we are deleting
    let deleteId = null;
    // Initialize Bootstrap modal
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));

    function openQuizPaper(quizId) {
        console.log("Opening Quiz ID:", quizId); 

        let modalBody = document.querySelector("#getQuizeQus .modal-body");
        modalBody.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-2">Loading Quiz Data...</p>
            </div>`;

        fetch("<?php echo $api_url; ?>/get/get_quiz_info.php?quiz_id=" + quizId)
            .then(res => res.json())
            .then(res => {
                console.log("API Response:", res); 

                if (!res.success) {
                    modalBody.innerHTML = `<div class="alert alert-danger text-center">Error: ${res.message}</div>`;
                    return;
                }

                let quiz = res.quiz;
                let questions = res.questions;

                let html = `
                    <div class="text-center mb-4">
                        <h3 class="fw-bold">${quiz.name}</h3>
                        <span class="badge bg-primary fs-6">${quiz.subject_name ?? 'No Subject'}</span>
                        <span class="badge bg-secondary fs-6 ms-2">
                            <i class="bi bi-clock"></i> ${quiz.has_time_limit == 1 ? quiz.time_limit_minutes + ' Mins' : 'No Limit'}
                        </span>
                    </div>
                    <hr>
                `;

                if(questions.length === 0){
                    html += `<div class="alert alert-warning">No questions found for this quiz.</div>`;
                }

                questions.forEach((q, index) => {
                    html += `
                        <div class="card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-dark">
                                    <span class="text-primary fw-bold">Q${index + 1}.</span> ${q.question}
                                </h5>
                                <ul class="list-group mt-3 list-group-flush">
                    `;

                    q.options.forEach(opt => {
                        let correctClass = opt.is_correct == 1 ? 'list-group-item-success fw-bold' : '';
                        let icon = opt.is_correct == 1 ? '<i class="bi bi-check-circle-fill text-success"></i>' : '<i class="bi bi-circle"></i>';
                        
                        html += `
                            <li class="list-group-item d-flex justify-content-between align-items-center ${correctClass}">
                                <span>${icon} ${opt.option_text}</span>
                                ${opt.is_correct == 1 ? '<span class="badge bg-success">Correct Answer</span>' : ''}
                            </li>
                        `;
                    });

                    html += `
                                </ul>
                            </div>
                        </div>
                    `;
                });

                modalBody.innerHTML = html;
            })
            .catch(err => {
                console.error(err);
                modalBody.innerHTML = `<div class="alert alert-danger">Network Error: ${err.message}</div>`;
            });
    }

    // 1. Function to open the delete modal
    function initiateDelete(id, name) {
        deleteId = id;
        document.getElementById('deleteQuizName').textContent = name;
        deleteModal.show();
    }

    // 2. Event Listener for the Confirm Delete Button inside the modal
    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (!deleteId) return;

        // Visual feedback on button
        const btn = this;
        const originalText = btn.innerText;
        btn.innerText = "Deleting...";
        btn.disabled = true;

        fetch(QUIZ_DELETE_API, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: deleteId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Close modal
                deleteModal.hide();
                // Show success message
                document.getElementById("messageTable").innerHTML = `<div class="alert alert-success alert-dismissible fade show">${data.message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
                // Reload table
                loadQuizzes();
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert("An error occurred while deleting.");
        })
        .finally(() => {
            // Reset button
            btn.innerText = originalText;
            btn.disabled = false;
            deleteId = null;
        });
    });

    async function loadQuizzes() {
        let res = await fetch(QUIZ_API);
        let data = await res.json();

        if (!data.success) {
            document.getElementById("messageTable").innerHTML =
                `<div class="alert alert-danger">${data.message}</div>`;
            return;
        }

        // Updated row generation to include initiateDelete
        let rows = data.data.map(q => `
            <tr>
                <td>${q.id}</td> <td>${q.quiz_name}</td>
                <td>${q.subject_name ?? '—'}</td>
                <td>${q.total_questions}</td>
                <td>
                    ${q.time_limit_enabled == 1 
                        ? q.time_limit_minutes + " min"  
                        : '<span class="text-muted">No</span>'}
                </td>
                <td>
                <div class="d-flex">
                    <button class="btn btn-dark me-2" 
                            onclick="openQuizPaper(${q.id})" 
                            data-bs-toggle="modal" 
                            data-bs-target="#getQuizeQus">
                        Get Paper
                    </button>
                    <button class="btn btn-danger" 
                            onclick="initiateDelete(${q.id}, '${q.quiz_name.replace(/'/g, "\\'")}')">
                        Delete
                    </button>
                </div>
                </td>
            </tr>
        `).join("");

        document.querySelector("#subjectTable tbody").innerHTML = rows;
    }

    // Load data on page load
    loadQuizzes();
</script>

</html>