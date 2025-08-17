<?php
// Include database credentials
require_once "./db-creds.php";
session_start();

// Set response content type to JSON
header("Content-Type: application/json; charset=UTF-8");

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(["success" => false, "message" => "Unauthorized access"]);
    exit();
}

// Only allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(["success" => false, "message" => "Only GET method is allowed"]);
    exit;
}

// Initialize response array
$response = [
    "success" => false,
    "message" => "",
    "plans" => []
];

try {
    // Use the existing connection from db-creds.php
    $conn = $link;
    
    // Initialize query parts
    $where_clauses = [];
    $params = [];
    $param_types = "";
    
    // Process query parameters
    
    // Filter by planID (specific plan)
    if (isset($_GET['planID']) && !empty($_GET['planID'])) {
        $where_clauses[] = "planID = ?";
        $params[] = $_GET['planID'];
        $param_types .= "i"; // integer
    }
    
    // Filter by traineeID
    if (isset($_GET['traineeID']) && !empty($_GET['traineeID'])) {
        $where_clauses[] = "traineeID = ?";
        $params[] = $_GET['traineeID'];
        $param_types .= "i"; // integer
    }
    
    // Filter by traineeName (partial match)
    if (isset($_GET['traineeName']) && !empty($_GET['traineeName'])) {
        $where_clauses[] = "traineeName LIKE ?";
        $params[] = "%" . $_GET['traineeName'] . "%";
        $param_types .= "s"; // string
    }
    
    // Filter by planRequirement (partial match)
    if (isset($_GET['planRequirement']) && !empty($_GET['planRequirement'])) {
        $where_clauses[] = "planRequirement LIKE ?";
        $params[] = "%" . $_GET['planRequirement'] . "%";
        $param_types .= "s"; // string
    }
    
    // Filter by date range
    if (isset($_GET['startDate']) && !empty($_GET['startDate'])) {
        $where_clauses[] = "planDate >= ?";
        $params[] = $_GET['startDate'];
        $param_types .= "s"; // string
    }
    
    if (isset($_GET['endDate']) && !empty($_GET['endDate'])) {
        $where_clauses[] = "planDate <= ?";
        $params[] = $_GET['endDate'];
        $param_types .= "s"; // string
    }
    
    // Handle sorting
    $orderBy = "planDate DESC"; // Default sort
    if (isset($_GET['sortBy']) && !empty($_GET['sortBy'])) {
        $allowedSortFields = ["planID", "traineeID", "traineeName", "planDate", "totalCalories", "totalProtein", "totalFat", "totalCarbs", "createdAt"];
        $sortField = in_array($_GET['sortBy'], $allowedSortFields) ? $_GET['sortBy'] : "planDate";
        
        $sortOrder = (isset($_GET['sortOrder']) && strtoupper($_GET['sortOrder']) === "ASC") ? "ASC" : "DESC";
        $orderBy = "$sortField $sortOrder";
    }
    
    // Handle pagination
    $limit = 10; // Default limit
    if (isset($_GET['limit']) && !empty($_GET['limit']) && is_numeric($_GET['limit'])) {
        $limit = min(abs(intval($_GET['limit'])), 100); // Cap at 100 for performance
    }
    
    $offset = 0; // Default offset
    if (isset($_GET['page']) && !empty($_GET['page']) && is_numeric($_GET['page'])) {
        $page = max(1, intval($_GET['page']));
        $offset = ($page - 1) * $limit;
    }
    
    // Build SQL query
    $sql = "SELECT * FROM diet_plans";
    
    if (!empty($where_clauses)) {
        $sql .= " WHERE " . implode(" AND ", $where_clauses);
    }
    
    $sql .= " ORDER BY $orderBy LIMIT $limit OFFSET $offset";
    
    // Get total count for pagination
    $countSql = "SELECT COUNT(*) as total FROM diet_plans";
    if (!empty($where_clauses)) {
        $countSql .= " WHERE " . implode(" AND ", $where_clauses);
    }
    
    // Prepare and execute count query
    $countStmt = $conn->prepare($countSql);
    if (!empty($params)) {
        $countStmt->bind_param($param_types, ...$params);
    }
    $countStmt->execute();
    $totalResult = $countStmt->get_result();
    $totalRow = $totalResult->fetch_assoc();
    $totalCount = $totalRow['total'];
    $countStmt->close();
    
    // Prepare and execute main query
    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($param_types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Fetch all plans
    $plans = [];
    while ($row = $result->fetch_assoc()) {
        // Convert stored JSON strings back to arrays
        $row['foodIDs'] = explode(',', $row['foodIDs']);
        $row['foodNames'] = explode(',', $row['foodNames']);
        $row['foodQuantities'] = explode(',', $row['foodQuantities']);
        
        // Convert numeric strings to actual numbers
        $numericFields = ['totalCalories', 'totalProtein', 'totalFat', 'totalCarbs', 
                         'requiredCalories', 'requiredProtein', 'requiredFat', 'requiredCarbs',
                         'calorieDifference', 'proteinDifference', 'fatDifference', 'carbsDifference'];
        
        foreach ($numericFields as $field) {
            $row[$field] = floatval($row[$field]);
        }
        
        $plans[] = $row;
    }
    
    // Prepare response
    $response['success'] = true;
    $response['message'] = count($plans) . " Nutrition Plans found";
    $response['plans'] = $plans;
    $response['pagination'] = [
        'total' => $totalCount,
        'page' => $offset / $limit + 1,
        'pages' => ceil($totalCount / $limit),
        'limit' => $limit
    ];
    
    $stmt->close();
    $conn->close();
    
    // Send successful response
    echo json_encode($response);
    
} catch (Exception $e) {
    // Handle any errors
    $response['message'] = "Database error: " . $e->getMessage();
    echo json_encode($response);
}
?>