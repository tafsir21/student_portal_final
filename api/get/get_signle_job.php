
<?php
include '../../config.php';
header("Content-Type: application/json");

if (!isset($_GET['id'])) {
    echo json_encode(["success" => false, "message" => "Job ID is required"]);
    exit;
}

$job_id = intval($_GET['id']);

try {
    // Join job_postings with company_info
    $query = "SELECT j.*, 
                     c.company_name, 
                     c.website as company_website, 
                     c.description as company_description,
                     c.email as company_email,
                     c.industry
              FROM job_postings j
              JOIN company_info c ON j.company_id = c.id
              WHERE j.id = ?";

    $stmt = $pdo->prepare($query);
    $stmt->execute([$job_id]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($job) {
        echo json_encode(["success" => true, "data" => $job]);
    } else {
        echo json_encode(["success" => false, "message" => "Job not found"]);
    }

} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>