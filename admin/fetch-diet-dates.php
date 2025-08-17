<?php
require_once "./db-creds.php";
session_start();

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(["success" => false, "message" => "Unauthorized access"]);
    exit();
}

// Check if traineeID is provided
if (!isset($_GET['traineeID']) || empty($_GET['traineeID'])) {
    echo json_encode(["success" => false, "message" => "Trainee ID is required"]);
    exit();
}

// Check if method is provided
if (!isset($_GET['method']) || empty($_GET['method'])) {
    echo json_encode(["success" => false, "message" => "Method is required"]);
    exit();
}

$traineeID = intval($_GET['traineeID']);
$method = $_GET['method'];

// Determine table name based on method
$tableName = '';
switch ($method) {
    case 'method1':
        $tableName = 'diet_plans';
        break;
    case 'method2':
        $tableName = 'diet_plans_method2';
        break;
    default:
        echo json_encode(["success" => false, "message" => "Invalid method specified"]);
        exit();
}

// If createdAt is provided, fetch the specific Nutrition Plan
if (isset($_GET['createdAt']) && !empty($_GET['createdAt'])) {
    $createdAt = $_GET['createdAt'];
    
    // Query to get Nutrition Plan details from the appropriate table
    $query = "SELECT * FROM $tableName WHERE traineeID = ? AND createdAt = ?";
    $stmt = $link->prepare($query);
    $stmt->bind_param("is", $traineeID, $createdAt);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $report = $result->fetch_assoc();
        
        // Get food item details
        $foodData = [];
        $foodIDs = explode(",", $report['foodIDs']);
        $foodNames = explode(",", $report['foodNames']);
        $foodQuantities = explode(",", $report['foodQuantities']);
        
        // Get full details from food_items table for each food
        $foodDetailsQuery = "SELECT * FROM food_items WHERE foodItemID = ?";
        $foodStmt = $link->prepare($foodDetailsQuery);
        
        for ($i = 0; $i < count($foodIDs); $i++) {
            $foodID = intval($foodIDs[$i]);
            $foodStmt->bind_param("i", $foodID);
            $foodStmt->execute();
            $foodResult = $foodStmt->get_result();
            
            if ($foodResult && $foodResult->num_rows > 0) {
                $food = $foodResult->fetch_assoc();
                
                // Calculate nutrient values based on quantity
                $quantity = floatval($foodQuantities[$i]);
                $baseQuantity = floatval($food['foodQuantity']);
                $multiplier = $quantity / $baseQuantity;
                
                $foodData[] = [
                    'foodID' => $foodID,
                    'foodName' => $foodNames[$i],
                    'quantity' => $foodQuantities[$i],
                    'protein' => floatval($food['foodProtein']) * $multiplier,
                    'fat' => floatval($food['foodFat']) * $multiplier,
                    'carbs' => floatval($food['foodCarbs']) * $multiplier,
                    'fiber' => isset($food['foodFiber']) ? floatval($food['foodFiber']) * $multiplier : 0,
                    'calories' => isset($food['foodCalories']) ? floatval($food['foodCalories']) * $multiplier : 0
                ];
            }
        }
        
        // Add food data to report
        $report['foodData'] = $foodData;
        $report['method'] = $method; // Include method in response
        
        echo json_encode([
            "success" => true,
            "report" => $report
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "No Nutrition Plan found for the selected trainee and date"
        ]);
    }
} else {
    // Just fetch available dates for the trainee from the appropriate table
    $query = "SELECT DISTINCT createdAt FROM $tableName WHERE traineeID = ? ORDER BY createdAt DESC";
    $stmt = $link->prepare($query);
    $stmt->bind_param("i", $traineeID);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $dates = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $dates[] = $row;
        }
        echo json_encode($dates);
    } else {
        echo json_encode([]);
    }
}

$link->close();
?>