<?php
// Get the full current URL path
$current_path = $_SERVER['REQUEST_URI'];

// Remove trailing slash for consistency
$current_path = rtrim($current_path, '/');

// Define the base admin path
$admin_base = '/studentportal/admin';

$nav_links = [
    $admin_base . '/index.php' => ['title' => 'Dashboard',  'icon' => 'bi-speedometer2', 'path' => $app_url . '/admin/index.php'],
    $admin_base . '/page/university/index.php' => ['title' => 'University', 'icon' => 'bi-building',  'path' => $app_url . '/admin/page/university/index.php'],
    $admin_base . '/page/subjects/index.php' => ['title' => 'Subjects', 'icon' => 'bi-pen',  'path' => $app_url . '/admin/page/subjects/index.php'],
    $admin_base . '/page/quizzes/index.php' => ['title' => 'Quizzes', 'icon' => 'bi-card-checklist',  'path' => $app_url . '/admin/page/quizzes/index.php'],
    // $admin_base . '/page/notice/index.php' => ['title' => 'Notice', 'icon' => 'bi bi-info-circle',  'path' => $app_url . '/admin/page/notice/index.php'],
    // $admin_base . '/page/jobs/index.php' => ['title' => 'Jobs', 'icon' => 'bi-briefcase',  'path' => $app_url . '/admin/page/jobs/index.php'],
    // $admin_base . '/page/students/index.php' => ['title' => 'Students', 'icon' => 'bi-people',  'path' => $app_url . '/admin/page/students/index.php'],
    // $admin_base . '/page/company/index.php' => ['title' => 'Company', 'icon' => 'bi-building-gear',  'path' => $app_url . '/admin/page/company/index.php'],
];
?>
<div class="d-flex flex-column p-3 border-end h-100">
    <h4 class="mb-3 p-3">Admin Panel</h4>
    <ul class="nav nav-pills flex-column">
        <?php foreach($nav_links as $path_pattern => $data): ?>
            <li class="nav-item mb-2">
                <a class="nav-link fs-5 <?php 
                    $is_active = false;
                    
                    // Direct match for the path pattern
                    if (strpos($current_path, $path_pattern) !== false) {
                        $is_active = true;
                    }
                    
                    // Special case for dashboard - match root admin URL
                    if ($path_pattern === $admin_base . '/index.php') {
                        if ($current_path === $admin_base || $current_path === $admin_base . '/') {
                            $is_active = true;
                        }
                    }
                    
                    echo $is_active ? 'active text-white fw-bold' : 'text-dark';
                ?>" href="<?php echo $data['path']?>">
                    <i class="me-1 fs-5 bi <?php echo $data['icon']; ?>"></i> <?php echo $data['title']?>
                </a>
            </li>
        <?php endforeach; ?>
        <li>
            <a class="nav-link fs-5 text-danger" href="<?php echo $page_url; ?>/logout.php"><i class="me-1 bi bi-box-arrow-left"></i> Logout</a>
        </li>
    </ul>
</div>