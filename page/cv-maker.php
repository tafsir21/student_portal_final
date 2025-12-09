<?php 
    include '../config.php';
    include '../route.php';

    auth_check($page_url);
    auth_info_check($page_url, $has_info);

    $user_id = $_SESSION['user_id'];
    $message = "";
    $msg_type = "";

    // -------------------------
    // 1. HANDLE FORM SUBMISSION
    // -------------------------
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $pdo->beginTransaction();

            // A. Insert or Update Master Record
            $stmt = $pdo->prepare("SELECT id FROM cv_master WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $existing = $stmt->fetch();

            $master_fields = [
                $_POST['full_name'], $_POST['professional_title'], $_POST['phone'], 
                $_POST['address'], $_POST['linkedin'], $_POST['github'], 
                $_POST['website'], $_POST['summary'], $_POST['skills'], $_POST['languages']
            ];

            if ($existing) {
                $cv_id = $existing['id'];
                $sql = "UPDATE cv_master SET full_name=?, professional_title=?, phone=?, address=?, linkedin=?, github=?, website=?, summary=?, skills=?, languages=? WHERE id=?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([...$master_fields, $cv_id]);
            } else {
                $sql = "INSERT INTO cv_master (user_id, full_name, professional_title, phone, address, linkedin, github, website, summary, skills, languages) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$user_id, ...$master_fields]);
                $cv_id = $pdo->lastInsertId();
            }

            // B. Handle Education
            $pdo->prepare("DELETE FROM cv_education WHERE cv_id = ?")->execute([$cv_id]);
            if (isset($_POST['edu_inst'])) {
                $edu_stmt = $pdo->prepare("INSERT INTO cv_education (cv_id, institution, degree, start_date, end_date, description) VALUES (?,?,?,?,?,?)");
                for ($i = 0; $i < count($_POST['edu_inst']); $i++) {
                    if(!empty($_POST['edu_inst'][$i])) {
                        $edu_stmt->execute([
                            $cv_id, $_POST['edu_inst'][$i], $_POST['edu_degree'][$i], 
                            $_POST['edu_start'][$i], $_POST['edu_end'][$i], $_POST['edu_desc'][$i]
                        ]);
                    }
                }
            }

            // C. Handle Experience
            $pdo->prepare("DELETE FROM cv_experience WHERE cv_id = ?")->execute([$cv_id]);
            if (isset($_POST['exp_comp'])) {
                $exp_stmt = $pdo->prepare("INSERT INTO cv_experience (cv_id, company_name, job_title, location, start_date, end_date, description) VALUES (?,?,?,?,?,?,?)");
                for ($i = 0; $i < count($_POST['exp_comp']); $i++) {
                    if(!empty($_POST['exp_comp'][$i])) {
                        $exp_stmt->execute([
                            $cv_id, $_POST['exp_comp'][$i], $_POST['exp_title'][$i], $_POST['exp_loc'][$i],
                            $_POST['exp_start'][$i], $_POST['exp_end'][$i], $_POST['exp_desc'][$i]
                        ]);
                    }
                }
            }

            $pdo->commit();
            $message = "CV Saved Successfully! You can now download it.";
            $msg_type = "success";

        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "Error saving CV: " . $e->getMessage();
            $msg_type = "danger";
        }
    }

    // -------------------------
    // 2. FETCH DATA
    // -------------------------
    $user_stmt = $pdo->prepare("SELECT u.username, u.email, s.* FROM users u LEFT JOIN student_info s ON u.id = s.user_id WHERE u.id = ?");
    $user_stmt->execute([$user_id]);
    $user_info = $user_stmt->fetch(PDO::FETCH_ASSOC);

    $cv_stmt = $pdo->prepare("SELECT * FROM cv_master WHERE user_id = ?");
    $cv_stmt->execute([$user_id]);
    $cv = $cv_stmt->fetch(PDO::FETCH_ASSOC);

    $cv_id = $cv['id'] ?? null;
    $educations = [];
    $experiences = [];

    if ($cv_id) {
        $educations = $pdo->query("SELECT * FROM cv_education WHERE cv_id = $cv_id")->fetchAll(PDO::FETCH_ASSOC);
        $experiences = $pdo->query("SELECT * FROM cv_experience WHERE cv_id = $cv_id")->fetchAll(PDO::FETCH_ASSOC);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Maker | StudentPortal</title>
    <?php include ROOT_PATH . "file/css_file.php"; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        .form-section { background: #fff; border-radius: 8px; padding: 25px; margin-bottom: 25px; border: 1px solid #eef0f3; }
        .form-section h5 { color: #0d6efd; font-weight: 700; margin-bottom: 20px; border-bottom: 2px solid #f0f2f5; padding-bottom: 10px; }
        .dynamic-row { background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 15px; border: 1px dashed #ced4da; }
        .btn-remove { color: #dc3545; cursor: pointer; float: right; }
        
        /* 2. Styles for the Hidden CV Template (International Standard) */
        #cv-template {
            width: 100%;
            max-width: 800px;
            background: #fff;
            padding: 40px;
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: none; /* Hidden on screen, visible to PDF generator */
        }
        .cv-header { border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 20px; }
        .cv-name { font-size: 32px; font-weight: 800; text-transform: uppercase; color: #2c3e50; }
        .cv-title { font-size: 18px; color: #7f8c8d; font-weight: 600; margin-top: 5px; }
        .cv-contact { font-size: 14px; margin-top: 10px; color: #555; }
        .cv-section-title { font-size: 16px; font-weight: 700; text-transform: uppercase; border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-top: 25px; margin-bottom: 15px; color: #2c3e50; }
        .cv-item { margin-bottom: 15px; }
        .cv-item-title { font-weight: 700; font-size: 15px; }
        .cv-item-subtitle { font-style: italic; color: #666; font-size: 14px; }
        .cv-item-date { float: right; font-size: 13px; color: #888; }
        .cv-item-desc { font-size: 14px; line-height: 1.5; margin-top: 5px; color: #444; }
        .cv-skills-list span { display: inline-block; background: #eee; padding: 2px 8px; border-radius: 4px; font-size: 12px; margin-right: 5px; margin-bottom: 5px; }
    </style>
</head>
<body class="bg-light">
    <?php include ROOT_PATH . "comp/Navbar.php"; ?>

    <div class="page-body">
        <section class="mb-5 pb-4">
            <div class="container">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="display-6 fw-bold text-dark">CV Builder</h2>
                        <p class="text-muted">Create your professional profile</p>
                    </div>
                    <?php if($cv_id): ?>
                        <button onclick="downloadPDF()" class="btn btn-dark btn-lg">
                            <i class="bi bi-download me-2"></i>Download PDF
                        </button>
                    <?php endif; ?>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show" role="alert">
                        <?= $message ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-section shadow-sm">
                        <h5><i class="bi bi-person-lines-fill me-2"></i>Personal Details</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control" value="<?= $cv['full_name'] ?? $user_info['username'] ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Title</label>
                                <input type="text" name="professional_title" class="form-control" value="<?= $cv['professional_title'] ?? '' ?>" placeholder="Software Engineer">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?= $cv['phone'] ?? '' ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control bg-light" value="<?= $user_info['email'] ?>" readonly>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control" value="<?= $cv['address'] ?? '' ?>">
                            </div>
                            <div class="col-md-4"><label class="form-label">LinkedIn</label><input type="url" name="linkedin" class="form-control" value="<?= $cv['linkedin'] ?? '' ?>"></div>
                            <div class="col-md-4"><label class="form-label">GitHub</label><input type="url" name="github" class="form-control" value="<?= $cv['github'] ?? '' ?>"></div>
                            <div class="col-md-4"><label class="form-label">Website</label><input type="url" name="website" class="form-control" value="<?= $cv['website'] ?? '' ?>"></div>
                            <div class="col-12"><label class="form-label">Summary</label><textarea name="summary" class="form-control" rows="3"><?= $cv['summary'] ?? '' ?></textarea></div>
                        </div>
                    </div>

                    <div class="form-section shadow-sm">
                        <h5><i class="bi bi-mortarboard-fill me-2"></i>Education</h5>
                        <div id="education-container">
                            <?php foreach($educations as $index => $edu): ?>
                                <div class="dynamic-row">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="fw-bold text-secondary">#<?= $index+1 ?></span>
                                        <i class="bi bi-trash btn-remove" onclick="this.parentElement.parentElement.remove()"></i>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-6"><input type="text" name="edu_inst[]" class="form-control" value="<?= $edu['institution'] ?>"></div>
                                        <div class="col-md-6"><input type="text" name="edu_degree[]" class="form-control" value="<?= $edu['degree'] ?>"></div>
                                        <div class="col-md-3"><input type="text" name="edu_start[]" class="form-control" value="<?= $edu['start_date'] ?>"></div>
                                        <div class="col-md-3"><input type="text" name="edu_end[]" class="form-control" value="<?= $edu['end_date'] ?>"></div>
                                        <div class="col-md-6"><input type="text" name="edu_desc[]" class="form-control" value="<?= $edu['description'] ?>"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addEducation()">+ Add</button>
                    </div>

                    <div class="form-section shadow-sm">
                        <h5><i class="bi bi-briefcase-fill me-2"></i>Experience</h5>
                        <div id="experience-container">
                            <?php foreach($experiences as $index => $exp): ?>
                                <div class="dynamic-row">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="fw-bold text-secondary">#<?= $index+1 ?></span>
                                        <i class="bi bi-trash btn-remove" onclick="this.parentElement.parentElement.remove()"></i>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-6"><input type="text" name="exp_comp[]" class="form-control" value="<?= $exp['company_name'] ?>"></div>
                                        <div class="col-md-6"><input type="text" name="exp_title[]" class="form-control" value="<?= $exp['job_title'] ?>"></div>
                                        <div class="col-md-4"><input type="text" name="exp_loc[]" class="form-control" value="<?= $exp['location'] ?>"></div>
                                        <div class="col-md-4"><input type="text" name="exp_start[]" class="form-control" value="<?= $exp['start_date'] ?>"></div>
                                        <div class="col-md-4"><input type="text" name="exp_end[]" class="form-control" value="<?= $exp['end_date'] ?>"></div>
                                        <div class="col-12"><textarea name="exp_desc[]" class="form-control" rows="2"><?= $exp['description'] ?></textarea></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addExperience()">+ Add</button>
                    </div>

                    <div class="form-section shadow-sm">
                        <h5><i class="bi bi-tools me-2"></i>Skills & Languages</h5>
                        <div class="row g-3">
                            <div class="col-md-12"><label class="form-label">Skills</label><textarea name="skills" class="form-control" rows="2"><?= $cv['skills'] ?? '' ?></textarea></div>
                            <div class="col-md-12"><label class="form-label">Languages</label><input type="text" name="languages" class="form-control" value="<?= $cv['languages'] ?? '' ?>"></div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mb-5">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold"><i class="bi bi-save me-2"></i> Save Changes</button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <div id="cv-template-container" style="display: none;">
        <div id="cv-template">
            <div class="cv-header">
                <div class="cv-name"><?= $cv['full_name'] ?? 'Your Name' ?></div>
                <div class="cv-title"><?= $cv['professional_title'] ?? 'Professional Title' ?></div>
                <div class="cv-contact">
                    <?= $user_info['email'] ?> 
                    <?= $cv['phone'] ? ' | ' . $cv['phone'] : '' ?>
                    <?= $cv['address'] ? ' | ' . $cv['address'] : '' ?>
                </div>
                <div class="cv-contact">
                    <?= $cv['linkedin'] ? 'LinkedIn: ' . $cv['linkedin'] : '' ?>
                    <?= $cv['github'] ? ' | GitHub: ' . $cv['github'] : '' ?>
                </div>
            </div>

            <?php if(!empty($cv['summary'])): ?>
                <div class="cv-section-title">Professional Summary</div>
                <div class="cv-item-desc"><?= nl2br($cv['summary']) ?></div>
            <?php endif; ?>

            <?php if(!empty($experiences)): ?>
                <div class="cv-section-title">Experience</div>
                <?php foreach($experiences as $exp): ?>
                    <div class="cv-item">
                        <span class="cv-item-date"><?= $exp['start_date'] ?> - <?= $exp['end_date'] ?></span>
                        <div class="cv-item-title"><?= $exp['job_title'] ?></div>
                        <div class="cv-item-subtitle"><?= $exp['company_name'] ?> - <?= $exp['location'] ?></div>
                        <div class="cv-item-desc"><?= nl2br($exp['description']) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if(!empty($educations)): ?>
                <div class="cv-section-title">Education</div>
                <?php foreach($educations as $edu): ?>
                    <div class="cv-item">
                        <span class="cv-item-date"><?= $edu['start_date'] ?> - <?= $edu['end_date'] ?></span>
                        <div class="cv-item-title"><?= $edu['degree'] ?></div>
                        <div class="cv-item-subtitle"><?= $edu['institution'] ?></div>
                        <div class="cv-item-desc"><?= $edu['description'] ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <div class="cv-section-title">Skills & Languages</div>
            <div class="cv-skills-list">
                <?php foreach(explode(',', $cv['skills'] ?? '') as $skill): ?>
                    <?php if(trim($skill)): ?><span><?= trim($skill) ?></span><?php endif; ?>
                <?php endforeach; ?>
            </div>
            <div class="cv-item-desc mt-2">
                <strong>Languages:</strong> <?= $cv['languages'] ?>
            </div>
        </div>
    </div>

    <?php include ROOT_PATH . "comp/Footer.php"; ?>
    <?php include ROOT_PATH . "file/js_file.php"; ?>

    <script>
        function addEducation() {
            const container = document.getElementById('education-container');
            const html = `<div class="dynamic-row"><div class="row g-2"><div class="col-md-6"><input type="text" name="edu_inst[]" class="form-control" placeholder="Institution"></div><div class="col-md-6"><input type="text" name="edu_degree[]" class="form-control" placeholder="Degree"></div><div class="col-md-3"><input type="text" name="edu_start[]" class="form-control" placeholder="Start"></div><div class="col-md-3"><input type="text" name="edu_end[]" class="form-control" placeholder="End"></div><div class="col-md-6"><input type="text" name="edu_desc[]" class="form-control" placeholder="Desc"></div></div></div>`;
            container.insertAdjacentHTML('beforeend', html);
        }

        function addExperience() {
            const container = document.getElementById('experience-container');
            const html = `<div class="dynamic-row"><div class="row g-2"><div class="col-md-6"><input type="text" name="exp_comp[]" class="form-control" placeholder="Company"></div><div class="col-md-6"><input type="text" name="exp_title[]" class="form-control" placeholder="Job Title"></div><div class="col-md-4"><input type="text" name="exp_loc[]" class="form-control" placeholder="Loc"></div><div class="col-md-4"><input type="text" name="exp_start[]" class="form-control" placeholder="Start"></div><div class="col-md-4"><input type="text" name="exp_end[]" class="form-control" placeholder="End"></div><div class="col-12"><textarea name="exp_desc[]" class="form-control" rows="2"></textarea></div></div></div>`;
            container.insertAdjacentHTML('beforeend', html);
        }

        // 5. DOWNLOAD PDF FUNCTION
        function downloadPDF() {
            // Get the element
            const element = document.getElementById('cv-template');
            
            // Clone it to make it visible for the PDF generator (workaround for display:none)
            const clone = element.cloneNode(true);
            clone.style.display = 'block';
            
            // PDF Options
            const opt = {
                margin:       [10, 10, 10, 10], // top, left, bottom, right
                filename:     'My_CV.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2 },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            // Generate
            html2pdf().set(opt).from(clone).save();
        }
    </script>
</body>
</html>