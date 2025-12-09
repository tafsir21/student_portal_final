<?php 
    include '../../config.php';
    include '../../route.php';

    auth_check($page_url);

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
    <div class="page-body">
        <section class="mb-5 pb-4">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10">
                        <div class="card mt-4">
                            <div class="card-header bg-dark text-white">
                                <h4 class="text-center py-2 mb-0">
                                    <?php 
                                        if ($_SESSION['account_type'] === 'company') {
                                            echo 'Please complete your company profile to unlock all features.';
                                        } else if ($_SESSION['account_type'] === 'student') {
                                            echo 'Please complete your student profile to unlock all available features.';
                                        } else {
                                            echo 'Please complete your profile to unlock all available features.';
                                        }
                                    ?>
                                </h4>
                            </div>
                            <div class="card-body">
                                <?php if ($_SESSION['account_type'] === 'company'): ?>
                                    <form id="companyForm">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="company_name" class="form-label">Company Name *</label>
                                                <input type="text" class="form-control" id="company_name" name="company_name" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="industry" class="form-label">Industry</label>
                                                <input type="text" class="form-control" id="industry" name="industry">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="website" class="form-label">Website</label>
                                                <input type="url" class="form-control" id="website" name="website">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="phone" class="form-label">Phone</label>
                                                <input type="tel" class="form-control" id="phone" name="phone">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="description" class="form-label">Description</label>
                                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="address" class="form-label">Address</label>
                                            <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                                        </div>
                                        <div class="d-flex justify-content-end">
                                            <!-- <button type="reset" class="btn btn-secondary me-2">Reset</button> -->
                                            <button type="submit" class="btn btn-primary">Save Profile</button>
                                        </div>
                                    </form>

                                <?php elseif ($_SESSION['account_type'] === 'student'): ?>
                                    <form id="studentForm">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="ssc_gpa" class="form-label">SSC GPA *</label>
                                                <input type="number" class="form-control" id="ssc_gpa" name="ssc_gpa" step="0.01" min="0" max="5" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="hsc_gpa" class="form-label">HSC GPA *</label>
                                                <input type="number" class="form-control" id="hsc_gpa" name="hsc_gpa" step="0.01" min="0" max="5" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="bachelor_cgpa" class="form-label">Bachelor CGPA</label>
                                                <input type="number" class="form-control" id="bachelor_cgpa" name="bachelor_cgpa" step="0.01" min="0" max="4">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="masters_cgpa" class="form-label">Masters CGPA</label>
                                                <input type="number" class="form-control" id="masters_cgpa" name="masters_cgpa" step="0.01" min="0" max="4">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="preferred_location" class="form-label">Preferred Location</label>
                                                <input type="text" class="form-control" id="preferred_location" name="preferred_location">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="preferred_subject" class="form-label">Preferred Subject</label>
                                                <input type="text" class="form-control" id="preferred_subject" name="preferred_subject">
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-end">
                                            <!-- <button type="reset" class="btn btn-secondary me-2">Reset</button> -->
                                            <button type="submit" class="btn btn-primary">Save Profile</button>
                                        </div>
                                    </form>

                                <?php else: ?>
                                    <div class="alert alert-danger text-center">
                                        <p class="mb-0">Something went wrong</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>  
    </div>      
    <?php include ROOT_PATH . "comp/Footer.php"; ?>
    <?php include ROOT_PATH . "file/js_file.php"; ?>
</body>
<script>
    // Handle form submission for both student and company
    document.addEventListener('DOMContentLoaded', function() {
        const studentForm = document.getElementById('studentForm');
        const companyForm = document.getElementById('companyForm');
        
        if (studentForm) {
            studentForm.addEventListener('submit', handleFormSubmit);
        }
        
        if (companyForm) {
            companyForm.addEventListener('submit', handleFormSubmit);
        }
    });

    function handleFormSubmit(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        
        // Show loading state
        submitBtn.disabled = true;
        submitBtn.textContent = 'Saving...';
        
        fetch('<?php echo $api_url?>/create/add_profile_info.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert(data.message, 'success');
                // Redirect after success
                setTimeout(() => {
                    window.location.href = '<?php echo $app_url;?>/page/profile/index.php?user_id=<?php echo $_SESSION['user_id']; ?>';
                }, 1500);
            } else {
                showAlert(data.message, 'danger');
            }
        })
        .catch(error => {
            showAlert('Server error try later', 'danger');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = form.id === 'studentForm' ? 'Save Student Profile' : 'Save Company Profile';
        });
    }

    function showAlert(message, type) {
        // Remove existing alerts
        const existingAlert = document.querySelector('.alert');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        // Create new alert
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show mt-3`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        // Insert after card header or at top of card body
        const cardBody = document.querySelector('.card-body');
        cardBody.insertBefore(alertDiv, cardBody.firstChild);
    }
</script>
</html>