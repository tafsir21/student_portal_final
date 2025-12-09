<?php
// Get the full current URL path
error_reporting(0);
$current_path = $_SERVER['REQUEST_URI'];
$current_path = rtrim($current_path, '/');

// Define the base paths
$base_path = '/studentportal';
$admin_base = '/studentportal/admin';

// Navigation links with full path patterns for active state checking
  if($_SESSION['account_type'] === "student"){
    $nav_links = [
        $base_path . '/index.php' => ['title' => 'Home', 'icon' => 'bi-house', 'path' => $app_url . '/index.php'],
        $base_path . '/page/about.php' => ['title' => 'About', 'icon' => 'bi-info-circle', 'path' => $app_url . '/page/about.php'],
        $base_path . '/page/university.php' => ['title' => 'University', 'icon' => 'bi-building', 'path' => $app_url . '/page/university.php'],
        $base_path . '/page/jobs.php' => ['title' => 'Jobs', 'icon' => 'bi-briefcase', 'path' => $app_url . '/page/jobs.php']
    ];
  }else {
    $nav_links = [
        $base_path . '/index.php' => ['title' => 'Home', 'icon' => 'bi-house', 'path' => $app_url . '/index.php'],
        $base_path . '/page/about.php' => ['title' => 'About', 'icon' => 'bi-info-circle', 'path' => $app_url . '/page/about.php'],
        $base_path . '/page/university.php' => ['title' => 'University', 'icon' => 'bi-building', 'path' => $app_url . '/page/university.php'],
        $base_path . '/page/jobs.php' => ['title' => 'Jobs', 'icon' => 'bi-briefcase', 'path' => $app_url . '/page/jobs.php']
    ];
  }

    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as total, AVG(score) as avg FROM quiz_results WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $q_stats = $stmt->fetch(PDO::FETCH_ASSOC);
        if($q_stats) {
            $user_stats['total_taken'] = $q_stats['total'];
            $user_stats['avg_score'] = number_format((float)$q_stats['avg'], 1);
        }
    } catch (Exception $e) {}
?>

<!--------------------- DESKTOP NAVBAR --------------------->
<nav class="navbar-for-pc navbar navbar-expand-lg bg-light shadow-sm app-nav p-0">
  <!-- Profile incomplete banner -->
  <?php 
    if (!$has_info && $isSignedIn) {
      ?>
        <style>
          .page-body {
              padding-top: 170px!important;
              padding-bottom: 120px;
          }
        </style>
        <p class="mb-0 text-center fw-bold py-2">Your profile is incomplete. <a href="<?php echo $page_url?>/profile/complete-account.php">Complete your profile</a> to access all features.</p>
      <?php
    }
  ?>

  <div class="container py-2">
    <!-- Left: Logo -->
    <a class="navbar-brand fw-bold" href="<?php echo $app_url ?? '/'; ?>">
      <img src="<?php echo $app_url; ?>/lib/image/logo/full_logo.png" class="img-fluid navbar-logo" alt="">
    </a>

    <!-- Right: Nav Links + Quiz Button + Profile -->
    <div class="d-flex align-items-center app-nav-link">

      <?php foreach($nav_links as $path_pattern => $data): ?>
        <?php
          $is_active = false;
          
          // Direct match for the path pattern
          if (strpos($current_path, $path_pattern) !== false) {
            $is_active = true;
          }
          
          // Special case for home - match root URL
          if ($path_pattern === $base_path . '/index.php') {
            if ($current_path === $base_path || $current_path === $base_path . '/') {
              $is_active = true;
            }
          }
        ?>
        <a class="position-relative app-nav-url nav-link text-capitalize fw-bold px-3 d-flex align-items-center justify-content-center <?php echo $is_active ? 'app-nav-url-active' : ''; ?>" 
           href="<?php echo $data['path']; ?>">
          <span class="pt-1"><?php echo $data['title']; ?></span>
          <div class="navlink_bar"></div>
        </a>
      <?php endforeach; ?>

      <?php 
        if ($has_info && $isSignedIn) {
          if ($_SESSION['account_type'] === "student") {
            ?>
              <a class="btn btn-dark mx-2 ms-3 btn-app" href="<?php echo $page_url; ?>/quiz.php">
                <i class="bi bi-file-text"></i> Quiz Test
              </a>
              <a class="btn btn-dark mx-2 ms-2 btn-app" href="<?php echo $page_url; ?>/cv-maker.php">
                <i class="bi bi-pen"></i> CV Maker
              </a>
              <?php $display_score = isset($user_stats['avg_score']) ? $user_stats['avg_score'] : '0.0'; ?>

              <li class="nav-item d-flex align-items-center ms-2">
                  <a href="#" class="score-badge-btn" title="View Quiz Performance">
                      <i class="bi bi-trophy-fill"></i>
                      <span><?= $display_score ?></span>
                  </a>
              </li>
            <?php
          } else if ($_SESSION['account_type'] === "company") {
            ?>
              <a class="btn btn-dark mx-2 ms-4 btn-app" href="<?php echo $page_url; ?>/profile/manage-job.php
              ">
                <i class="bi bi-plus"></i> Post Job
              </a>
            <?php
          }else {
            ?>
              <a class="btn btn-dark mx-2 ms-4 btn-app" href="<?php echo $app_url; ?>/admin/index.php">
                Dashboard
              </a>
            <?php            
          }
        }
      ?>

      <?php 
        if ($isSignedIn) {
          ?> 
            <!-- Profile Dropdown -->
            <div class="navbar-list dropdown">
              <button class="btn dropdown-toggle" type="button" id="profileDropdownDesktop" data-bs-toggle="dropdown" aria-expanded="false">
                <img class="border profile-pic profile-pic-sm rounded-circle" 
                    src="<?php echo $lib_url?>/image/user-pp.jpg" 
                    alt="Profile">
              </button>
              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdownDesktop">
                <li><a class="dropdown-item" href="<?php echo $page_url?>/profile/index.php?user_id=<?php echo $_SESSION['user_id']; ?>">My Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?php echo $page_url; ?>/logout.php">Logout</a></li>
              </ul>
            </div>
          <?php
        } else if($isAdmin) {
          ?>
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
          <?php
        } else {
          ?>
            <a href="<?php echo $page_url; ?>/signin.php" class="btn btn-primary">Sign In</a>
          <?php
        }
      ?>

    </div>
  </div>
</nav>

<!--------------------- MOBILE TOP NAVBAR --------------------->
<nav class="navbar-for-mobile navbar navbar-expand-lg bg-light shadow-sm app-nav p-0 d-lg-none">
  <div class="container py-2">
    <div class="d-flex align-items-center justify-content-between w-100 pe-1">
      <a class="navbar-brand fw-bold" href="<?php echo $app_url ?? '/'; ?>">
        <img src="<?php echo $app_url; ?>/lib/image/logo/full_logo.png" class="img-fluid navbar-logo" alt="">
      </a>
      <div class="">


      <?php 
        if ($isSignedIn) {
          ?> 
            <div class="d-flex align-items-center">
            <?php 
              if ($has_info && $isSignedIn) {
                if ($_SESSION['account_type'] === "student") {
                  ?>
                    <?php $display_score = isset($user_stats['avg_score']) ? $user_stats['avg_score'] : '0.0'; ?>

                    <li class="nav-item d-flex align-items-center ms-2">
                        <a href="#" class="score-badge-btn" title="View Quiz Performance">
                            <i class="bi bi-trophy-fill"></i>
                            <span><?= $display_score ?></span>
                        </a>
                    </li>
                  <?php
                } else if ($_SESSION['account_type'] === "company") {
                  ?>
                    <a class="btn btn-dark mx-2 ms-4 btn-app" href="<?php echo $page_url; ?>/profile/manage-job.php
                    ">
                      <i class="bi bi-plus"></i> Post Job
                    </a>
                  <?php
                }else {
                  ?>
                    <a class="btn btn-dark mx-2 ms-4 btn-app" href="<?php echo $app_url; ?>/admin/index.php">
                      Dashboard
                    </a>
                  <?php            
                }
              }
            ?>
            <!-- Profile Dropdown -->
            <div class="navbar-list dropdown">
              <button class="btn dropdown-toggle" type="button" id="profileDropdownDesktop" data-bs-toggle="dropdown" aria-expanded="false">
                <img class="border profile-pic profile-pic-sm rounded-circle" 
                    src="<?php echo $lib_url?>/image/user-pp.jpg" 
                    alt="Profile">
              </button>
              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdownDesktop">
                <li><a class="dropdown-item" href="<?php echo $page_url?>/profile/index.php?user_id=<?php echo $_SESSION['user_id']; ?>">My Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?php echo $page_url; ?>/logout.php">Logout</a></li>
              </ul>
            </div>
            </div>
          <?php
        } else if($isAdmin) {
          ?>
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
          <?php
        } else {
          ?>
            <a href="<?php echo $page_url; ?>/signin.php" class="btn btn-primary">Sign In</a>
          <?php
        }
      ?>
      </div>
    
    </div>
  </div>
</nav>

<!--------------------- MOBILE BOTTOM BAR --------------------->
<?php 
  if ($_SESSION['account_type'] === "student") {
    ?>

    <nav class="bottombar-for-mobile navbar fixed-bottom bg-light shadow-lg app-bottombar p-0 d-lg-none">
      <div class="d-flex bottom-bar-buttons w-100 justify-content-around">

        <?php
          // Mobile bottom bar active states
          $is_quiz_active = strpos($current_path, $base_path . '/page/quiz.php') !== false;
          $is_university_active = strpos($current_path, $base_path . '/page/university.php') !== false;
          $is_home_active = strpos($current_path, $base_path . '/index.php') !== false || $current_path === $base_path || $current_path === $base_path . '/';
          $is_jobs_active = strpos($current_path, $base_path . '/page/jobs.php') !== false;
          $is_cv_active = strpos($current_path, $base_path . '/page/cv-maker.php') !== false;
        ?>

        <a href="<?php echo $app_url; ?>/page/quiz.php" class="btn btn-bottom-bar btn-app flex-fill text-center py-3 <?php echo $is_quiz_active ? 'btn-bottom-bar-active' : ''; ?>">
          <i class="bi bi-file-text fs-5"></i><br>
          <span class="small">Quiz Test</span>
        </a>

        <a href="<?php echo $app_url; ?>/page/university.php" class="btn btn-bottom-bar btn-app flex-fill text-center py-3 <?php echo $is_university_active ? 'btn-bottom-bar-active' : ''; ?>">
          <i class="bi bi-building fs-5"></i><br>
          <span class="small">University</span>
        </a>

        <a href="<?php echo $app_url; ?>/index.php" class="btn btn-bottom-bar btn-app flex-fill text-center py-3 <?php echo $is_home_active ? 'btn-bottom-bar-active' : ''; ?>">
          <i class="bi bi-house fs-5"></i><br>
          <span class="small">Home</span>
        </a>

        <a href="<?php echo $app_url; ?>/page/jobs.php" class="btn btn-bottom-bar btn-app flex-fill text-center py-3 <?php echo $is_jobs_active ? 'btn-bottom-bar-active' : ''; ?>">
          <i class="bi bi-person-workspace fs-5"></i><br>
          <span class="small">Jobs</span>
        </a>
        <a href="<?php echo $app_url; ?>/page/cv-maker.php" class="btn btn-bottom-bar btn-app flex-fill text-center py-3 <?php echo $is_cv_active ? 'btn-bottom-bar-active' : ''; ?>">
          <i class="bi bi-pen fs-5"></i><br>
          <span class="small">Create CV</span>
        </a>
      </div>
    </nav>

    <?php
  }else {
    ?>

    <nav class="bottombar-for-mobile navbar fixed-bottom bg-light shadow-lg app-bottombar p-0 d-lg-none">
      <div class="d-flex bottom-bar-buttons w-100 justify-content-around">

        <?php
          // Mobile bottom bar active states
          $is_home_active = strpos($current_path, $base_path . '/index.php') !== false || $current_path === $base_path || $current_path === $base_path . '/';
          $is_jobs_active = strpos($current_path, $base_path . '/page/jobs.php') !== false;
        ?>

        <a href="<?php echo $app_url; ?>/index.php" class="btn btn-bottom-bar btn-app flex-fill text-center py-3 <?php echo $is_home_active ? 'btn-bottom-bar-active' : ''; ?>">
          <i class="bi bi-house fs-5"></i><br>
          <span class="small">Home</span>
        </a>

        <a href="<?php echo $app_url; ?>/page/jobs.php" class="btn btn-bottom-bar btn-app flex-fill text-center py-3 <?php echo $is_jobs_active ? 'btn-bottom-bar-active' : ''; ?>">
          <i class="bi bi-person-workspace fs-5"></i><br>
          <span class="small">Jobs</span>
        </a>
      </div>
    </nav>

    <?php
  }
?>

