<?php 
    include '../../config.php';
    include '../../route.php';

    auth_check($page_url);
    auth_info_check($page_url, $has_info);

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
                            <h2>Edit Profile</h2>
                        </div>
                        <div class="row justify-content-center">
                            <div class="col-lg-8 col-md-10">
                                <div class="card mt-4">
                                    <div class="card-body">
                                        <div id="message"></div>
                                        
                                        <?php if ($_SESSION['account_type'] === 'company'): ?>
                                            <form id="companyForm">
                                                <input type="hidden" name="id" value="<?php echo $user_data['id'] ?? ''; ?>">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="company_name" class="form-label">Company Name *</label>
                                                        <input type="text" class="form-control" id="company_name" name="company_name" 
                                                               value="<?php echo htmlspecialchars($user_data['company_name'] ?? ''); ?>" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="industry" class="form-label">Industry</label>
                                                        <input type="text" class="form-control" id="industry" name="industry"
                                                               value="<?php echo htmlspecialchars($user_data['industry'] ?? ''); ?>">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="website" class="form-label">Website</label>
                                                        <input type="url" class="form-control" id="website" name="website"
                                                               value="<?php echo htmlspecialchars($user_data['website'] ?? ''); ?>">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="phone" class="form-label">Phone</label>
                                                        <input type="tel" class="form-control" id="phone" name="phone"
                                                               value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>">
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="description" class="form-label">Description</label>
                                                    <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($user_data['description'] ?? ''); ?></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="address" class="form-label">Address</label>
                                                    <textarea class="form-control" id="address" name="address" rows="2"><?php echo htmlspecialchars($user_data['address'] ?? ''); ?></textarea>
                                                </div>
                                                <div class="d-flex justify-content-end">
                                                    <button type="reset" class="btn btn-secondary me-2">Reset</button>
                                                    <button type="submit" class="btn btn-primary">Update Company Profile</button>
                                                </div>
                                            </form>

                                        <?php elseif ($_SESSION['account_type'] === 'student'): ?>
                                            <form id="studentForm">
                                                <input type="hidden" name="id" value="<?php echo $user_data['id'] ?? ''; ?>">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="ssc_gpa" class="form-label">SSC GPA *</label>
                                                        <input type="number" class="form-control" id="ssc_gpa" name="ssc_gpa" step="0.01" min="0" max="5" 
                                                               value="<?php echo htmlspecialchars($user_data['ssc_gpa'] ?? ''); ?>" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="hsc_gpa" class="form-label">HSC GPA *</label>
                                                        <input type="number" class="form-control" id="hsc_gpa" name="hsc_gpa" step="0.01" min="0" max="5"
                                                               value="<?php echo htmlspecialchars($user_data['hsc_gpa'] ?? ''); ?>" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="bachelor_cgpa" class="form-label">Bachelor CGPA</label>
                                                        <input type="number" class="form-control" id="bachelor_cgpa" name="bachelor_cgpa" step="0.01" min="0" max="4"
                                                               value="<?php echo htmlspecialchars($user_data['bachelor_cgpa'] ?? ''); ?>">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="masters_cgpa" class="form-label">Masters CGPA</label>
                                                        <input type="number" class="form-control" id="masters_cgpa" name="masters_cgpa" step="0.01" min="0" max="4"
                                                               value="<?php echo htmlspecialchars($user_data['masters_cgpa'] ?? ''); ?>">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="preferred_location" class="form-label">Preferred Location</label>
                                                        <input type="text" class="form-control" id="preferred_location" name="preferred_location"
                                                               value="<?php echo htmlspecialchars($user_data['preferred_location'] ?? ''); ?>">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="preferred_subject" class="form-label">Preferred Subject</label>
                                                        <input type="text" class="form-control" id="preferred_subject" name="preferred_subject"
                                                               value="<?php echo htmlspecialchars($user_data['preferred_subject'] ?? ''); ?>">
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-end">
                                                    <button type="reset" class="btn btn-secondary me-2">Reset</button>
                                                    <button type="submit" class="btn btn-primary">Update Student Profile</button>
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
                </div>
            </div>
        </section>  
    </div>      
    <?php include ROOT_PATH . "comp/Footer.php"; ?>
    <?php include ROOT_PATH . "file/js_file.php"; ?>
    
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
            const messageDiv = document.getElementById('message');
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.textContent = 'Updating...';
            messageDiv.innerHTML = '';
            
            fetch('<?php echo $api_url?>/update/update_profile.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage(data.message, 'success');
                    // Redirect after success
                    setTimeout(() => {
                        window.location.href = '<?php echo $app_url?>/page/profile/index.php?user_id=<?php echo $_SESSION['user_id']; ?>';
                    }, 1500);
                } else {
                    showMessage(data.message, 'danger');
                }
            })
            .catch(error => {
                showMessage('Server error try later', 'danger');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = form.id === 'studentForm' ? 'Update Student Profile' : 'Update Company Profile';
            });
        }

        function showMessage(message, type) {
            const messageDiv = document.getElementById('message');
            messageDiv.innerHTML = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
        }
    </script>
</body>
</html>