<?php
include '../../config.php'; // contains $pdo

header("Content-Type: application/json");

// SAFETY CHECK
if (!isset($pdo)) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed."
    ]);
    exit;
}

// GET PARAMETERS
$search = $_GET['search'] ?? '';
$job_type = $_GET['job_type'] ?? '';
$location = $_GET['location'] ?? '';
$user_id = $_GET['user_id'] ?? null;

// BASE QUERY
$query = "SELECT job_postings.*, company_info.company_name 
          FROM job_postings
          INNER JOIN company_info ON company_info.id = job_postings.company_id
          WHERE job_postings.is_active = 1";

$params = [];

// SEARCH: title, company, skills
if (!empty($search)) {
    $query .= " AND (
        job_postings.job_title LIKE ?
        OR company_info.company_name LIKE ?
        OR job_postings.skills LIKE ?
    )";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// FILTER: Job Type
if (!empty($job_type)) {
    $query .= " AND job_postings.job_type = ?";
    $params[] = $job_type;
}

// FILTER: Location
if (!empty($location)) {
    $query .= " AND job_postings.location LIKE ?";
    $params[] = "%$location%";
}

// EXECUTE QUERY
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$all_jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --------------------------------------------
// RECOMMENDATION SYSTEM
// --------------------------------------------
$recommended = [];

if ($user_id) {
    // Get student info
    $user_q = $pdo->prepare("SELECT * FROM student_info WHERE user_id = ? LIMIT 1");
    $user_q->execute([$user_id]);

    if ($user_q->rowCount() > 0) {
        $ud = $user_q->fetch(PDO::FETCH_ASSOC);

        $preferred_loc = strtolower(trim($ud['preferred_location'] ?? ''));

        foreach ($all_jobs as $job) {

            $job_loc = strtolower(trim($job['location']));
            $loc_match = (!empty($preferred_loc) && strpos($job_loc, $preferred_loc) !== false);

            // Add recommended jobs
            if ($loc_match) {
                $recommended[] = $job;
            }
        }
    }
}

// OUTPUT JSON
echo json_encode([
    "success" => true,
    "data" => $all_jobs  // front-end expects "data" (not nested)
]);

exit;
?>
