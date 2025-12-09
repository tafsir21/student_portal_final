<?php
    // Get the full current URL path
    $current_path = $_SERVER['REQUEST_URI'];

    // Remove trailing slash for consistency
    $current_path = rtrim($current_path, '/');

    // Define the base admin path
    $profile_base = '/studentportal/page/profile';

    if ($own_profile) {
        if ($_SESSION['account_type'] === "student") {
            $nav_links = [
                $profile_base . '/index.php' => ['title' => 'My Profile',  'icon' => 'bi-speedometer2', 'path' => $app_url . '/page/profile/index.php?user_id=' . $_SESSION['user_id']],
                $profile_base . '/edit-account.php' => ['title' => 'Edit Profile',  'icon' => 'bi-speedometer2', 'path' => $app_url . '/page/profile/edit-account.php'],
            ];
        }else if($_SESSION['account_type'] === "company"){
            $nav_links = [
                $profile_base . '/index.php' => ['title' => 'My Profile',  'icon' => 'bi-speedometer2', 'path' => $app_url . '/page/profile/index.php?user_id=' . $_SESSION['user_id']],
                $profile_base . '/edit-account.php' => ['title' => 'Edit Profile',  'icon' => 'bi-speedometer2', 'path' => $app_url . '/page/profile/edit-account.php'],
                $profile_base . '/manage-job.php' => ['title' => 'Jobs',  'icon' => 'bi-speedometer2', 'path' => $app_url . '/page/profile/manage-job.php'],
            ];            
        }else {
            $nav_links = [
                $profile_base . '/index.php' => ['title' => 'My Profile',  'icon' => 'bi-speedometer2', 'path' => $app_url . '/page/profile/index.php?user_id=' . $_SESSION['user_id']],
                $profile_base . '/edit-account.php' => ['title' => 'Edit Profile',  'icon' => 'bi-speedometer2', 'path' => $app_url . '/page/profile/edit-account.php'],
            ];          
        }
    }else {
        $nav_links = [
            $profile_base . '/index.php' => ['title' => 'Profile',  'icon' => 'bi-speedometer2', 'path' => $app_url . '/page/profile/index.php?user_id=' . $_SESSION['user_id']],
        ];        
    }

?>
<div class="d-flex flex-column p-3 border-end h-100">
    <style>
        .page-body{
            padding-top: 80px!important;
            padding-bottom: 120px;
        }
    </style>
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
                    if ($path_pattern === $profile_base . '/index.php') {
                        if ($current_path === $profile_base || $current_path === $profile_base . '/') {
                            $is_active = true;
                        }
                    }
                    
                    echo $is_active ? 'active text-white fw-bold' : 'text-dark';
                ?>" href="<?php echo $data['path']?>">
                    <i class="me-1 fs-5 bi <?php echo $data['icon']; ?>"></i> <?php echo $data['title']?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>