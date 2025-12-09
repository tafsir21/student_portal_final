<?php
    include '../../config.php';

    header('Content-Type: application/json');

    try {
        // Get search query parameter
        $search = isset($_GET['q']) ? trim($_GET['q']) : '';
        
        // Prepare SQL query
        if (!empty($search)) {
            $sql = "SELECT * FROM university 
                    WHERE university_name LIKE :search 
                    OR location LIKE :search 
                    OR website LIKE :search 
                    ORDER BY created_at DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['search' => '%' . $search . '%']);
        } else {
            $sql = "SELECT * FROM university ORDER BY created_at DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
        }
        
        $universities = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Success response
        echo json_encode([
            'success' => true,
            'data' => $universities,
            'count' => count($universities),
            'search_query' => $search
        ]);

    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false, 
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
?>