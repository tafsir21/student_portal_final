<?php
include '../../config.php'; // MUST contain $pdo (PDO connection)

header("Content-Type: application/json");

// SAFETY CHECK
if (!isset($pdo)) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed: PDO not found."
    ]);
    exit;
}

// GET PARAMS
$search = $_GET['search'] ?? '';
$group_type = $_GET['group_type'] ?? '';
$duration_years = $_GET['duration_years'] ?? '';
$tuition_min = $_GET['tuition_min'] ?? '';
$tuition_max = $_GET['tuition_max'] ?? '';
$filter_location = $_GET['location'] ?? '';
$ssc_gpa_f = $_GET['ssc_gpa'] ?? '';
$hsc_gpa_f = $_GET['hsc_gpa'] ?? '';
$bachelor_gpa_f = $_GET['bachelor_gpa'] ?? '';
$user_id = $_GET['user_id'] ?? null;

// BASE QUERY
$query = "SELECT subjects.*, 
                 university.university_name, 
                 university.location,
                 university.website
          FROM subjects
          INNER JOIN university ON subjects.university_id = university.id
          WHERE subjects.is_active = 1";

$params = [];

// SEARCH — (university, location, subject)
if (!empty($search)) {
    $query .= " AND (
                    university.university_name LIKE ? 
                    OR university.location LIKE ?
                    OR subjects.subject_name LIKE ?
                )";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}


// FILTERS
if (!empty($group_type)) {
    $query .= " AND subjects.group_type = ?";
    $params[] = $group_type;
}

if (!empty($duration_years)) {
    $query .= " AND subjects.duration_years = ?";
    $params[] = $duration_years;
}

if (!empty($filter_location)) {
    $query .= " AND university.location LIKE ?";
    $params[] = "%$filter_location%";
}

if (!empty($tuition_min)) {
    $query .= " AND subjects.tuition_fee >= ?";
    $params[] = $tuition_min;
}

if (!empty($tuition_max)) {
    $query .= " AND subjects.tuition_fee <= ?";
    $params[] = $tuition_max;
}

if (!empty($ssc_gpa_f)) {
    $query .= " AND subjects.min_ssc_gpa <= ?";
    $params[] = $ssc_gpa_f;
}

if (!empty($hsc_gpa_f)) {
    $query .= " AND subjects.min_hsc_gpa <= ?";
    $params[] = $hsc_gpa_f;
}

if (!empty($bachelor_gpa_f)) {
    $query .= " AND subjects.min_bachelor_cgpa <= ?";
    $params[] = $bachelor_gpa_f;
}

// RUN QUERY
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$all_universities = $stmt->fetchAll(PDO::FETCH_ASSOC);

// -------------------------------------------
// RECOMMENDATION SYSTEM (PDO VERSION)
// -------------------------------------------
$recommended = [];

if ($user_id) {
    $user_q = $pdo->prepare("SELECT * FROM student_info WHERE user_id = ? ORDER BY id DESC LIMIT 1");
    $user_q->execute([$user_id]);

    if ($user_q->rowCount() > 0) {

        $ud = $user_q->fetch(PDO::FETCH_ASSOC);

        $ssc = floatval($ud['ssc_gpa']);
        $hsc = floatval($ud['hsc_gpa']);
        $bachelor = floatval($ud['bachelor_cgpa']);
        $masters = floatval($ud['masters_cgpa']);
        $preferred_loc = strtolower(trim($ud['preferred_location']));

        foreach ($all_universities as $u) {

            $uni_location = strtolower(trim($u['location']));
            $loc_match = (strpos($uni_location, $preferred_loc) !== false);

            // MASTERS PROGRAM
            if ($u['min_bachelor_cgpa'] !== null) {
                if ($masters >= $u['min_bachelor_cgpa'] && $loc_match) {
                    $recommended[] = $u;
                }
            }

            // BACHELOR PROGRAM
            else {
                if ($ssc >= $u['min_ssc_gpa'] && $hsc >= $u['min_hsc_gpa'] && $loc_match) {
                    $recommended[] = $u;
                }
            }
        }
    }
}

// FINAL JSON OUTPUT
echo json_encode([
    "success" => true,
    "data" => [
        "all" => $all_universities,
        "recommended" => $recommended
    ]
]);
exit;
?>
