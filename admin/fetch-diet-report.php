<?php
require_once "./db-creds.php";
session_start();

// Ensure clean JSON response
ob_start();
header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check database connection
if (!isset($link) || $link->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed: " . $link->connect_error]);
    exit();
}

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(["success" => false, "message" => "Unauthorized access"]);
    exit();
}

// Validate input - change planDate to createdAt
if (!isset($_GET['traineeID']) || empty($_GET['traineeID']) || !isset($_GET['createdAt']) || empty($_GET['createdAt'])) {
    echo json_encode(["success" => false, "message" => "Trainee ID and Created At are required"]);
    exit();
}

$traineeID = intval($_GET['traineeID']);
$createdAt = $_GET['createdAt'];
$method = $_GET['method'] ?? null;

// Log requests
$logFile = 'debug.log';
file_put_contents($logFile, "Request: traineeID=$traineeID, createdAt=$createdAt\n", FILE_APPEND);

// Query to get Nutrition Plan details - use createdAt instead of planDate
$query = "SELECT dp.*, t.traineeName, t.traineeAge, t.traineeHeight, 
                 t.traineeCurrentWeight, t.traineeIdealWeight, t.traineeDailyCalorieRecommendation
          FROM diet_plans dp 
          JOIN trainee t ON dp.traineeID = t.traineeID
          WHERE dp.traineeID = ? AND dp.createdAt = ?";
$stmt = $link->prepare($query);

if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Query preparation failed: " . $link->error]);
    exit();
}

$stmt->bind_param("is", $traineeID, $createdAt);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $report = $result->fetch_assoc();

    // Additional trainee details
    $report['age'] = $report['traineeAge'];
    $report['height'] = $report['traineeHeight'];
    $report['currentWeight'] = $report['traineeCurrentWeight'];
    $report['idealWeight'] = $report['traineeIdealWeight'];

    // Get food item details
    $foodData = [];
    $foodIDs = !empty($report['foodIDs']) ? explode(",", $report['foodIDs']) : [];
    $foodNames = !empty($report['foodNames']) ? explode(",", $report['foodNames']) : [];
    $foodQuantities = !empty($report['foodQuantities']) ? explode(",", $report['foodQuantities']) : [];

    $foodDetailsQuery = "SELECT * FROM food_items WHERE foodItemID = ?";
    $foodStmt = $link->prepare($foodDetailsQuery);

    if (!$foodStmt) {
        echo json_encode(["success" => false, "message" => "Food query preparation failed: " . $link->error]);
        exit();
    }

    $totalProtein = 0;
    $totalFat = 0;
    $totalCarbs = 0;
    $totalFiber = 0;
    $totalCalories = 0;

    for ($i = 0; $i < count($foodIDs); $i++) {
        if (empty($foodIDs[$i]))
            continue;

        $foodID = intval($foodIDs[$i]);
        $foodStmt->bind_param("i", $foodID);

        if (!$foodStmt->execute()) {
            error_log("Food query execution failed for ID $foodID: " . $foodStmt->error);
            continue;
        }

        $foodResult = $foodStmt->get_result();

        if ($foodResult && $foodResult->num_rows > 0) {
            $food = $foodResult->fetch_assoc();

            $baseQuantity = floatval($food['foodQuantity']);
            $actualQuantity = isset($foodQuantities[$i]) ? floatval($foodQuantities[$i]) : $baseQuantity;

            // Prevent division by zero
            $scalingFactor = ($baseQuantity > 0) ? ($actualQuantity / $baseQuantity) : 1;

            $baseQuantity = floatval($food['foodQuantity']);
            $actualQuantity = isset($foodQuantities[$i]) ? floatval($foodQuantities[$i]) : $baseQuantity;

            // Prevent division by zero
            $scalingFactor = ($baseQuantity > 0) ? ($actualQuantity / $baseQuantity) : 1;

            $proteinValue = floatval($food['foodProtein']) * $scalingFactor;
            $fatValue = floatval($food['foodFat']) * $scalingFactor;
            $carbsValue = floatval($food['foodCarbs']) * $scalingFactor;
            $fiberValue = floatval($food['foodFiber']) * $scalingFactor;
            $caloriesValue = isset($food['foodCalories']) ? floatval($food['foodCalories']) * $scalingFactor : 0;

            $totalProtein += $proteinValue;
            $totalFat += $fatValue;
            $totalCarbs += $carbsValue;
            $totalFiber += $fiberValue;
            $totalCalories += $caloriesValue;

            $foodData[] = [
                'foodID' => $foodID,
                'foodName' => $foodNames[$i] ?? '-',
                'quantity' => $actualQuantity,
                'protein' => round($proteinValue, 2),
                'fat' => round($fatValue, 2),
                'carbs' => round($carbsValue, 2),
                'fiber' => round($fiberValue, 2),
                'calories' => round($caloriesValue, 2),
                'foodNote' => str_replace(["\r\n", "\n", "\r"], "<br>", $food['foodNote'] ?? ''),
                'foodLink' => $food['foodLink'] ?? ''
            ];

        }
    }

    // Add food data and totals to report
    $report['foodData'] = $foodData;
    $report['totalProtein'] = $totalProtein;
    $report['totalFat'] = $totalFat;
    $report['totalCarbs'] = $totalCarbs;
    $report['totalFiber'] = $totalFiber;
    $report['totalCalories'] = $totalCalories;

    // Get supplement details - use created_at instead of form_id matching
    if ($method === 'method1') {
        $supplementsQuery = "SELECT supplement_names, supplement_ids, quantities, powers, brands, type, dosages, links, compositions, form_id, created_at 
                             FROM trainee_supplements 
                             WHERE trainee_id = ? AND form_id = 'calculation-1' AND DATE(created_at) = DATE(?)";
    } else {
        $supplementsQuery = "SELECT supplement_names, supplement_ids, quantities, powers, brands, type, dosages, links, compositions, form_id, created_at 
                             FROM trainee_supplements 
                             WHERE trainee_id = ? AND DATE(created_at) = DATE(?)";
    }

    $supplementsStmt = $link->prepare($supplementsQuery);

    if (!$supplementsStmt) {
        echo json_encode(["success" => false, "message" => "Supplements query preparation failed: " . $link->error]);
        exit();
    }

    if ($method === 'method1') {
        $supplementsStmt->bind_param("is", $traineeID, $createdAt);
    } else {
        $supplementsStmt->bind_param("is", $traineeID, $createdAt);
    }
    
    $supplementsStmt->execute();
    $supplementsResult = $supplementsStmt->get_result();
    $supplementsData = [];

    if ($supplementsResult && $supplementsResult->num_rows > 0) {
        while ($row = $supplementsResult->fetch_assoc()) {
            $supplementIds = json_decode($row['supplement_ids'], true) ?? [$row['supplement_ids']];
            $supplementNames = json_decode($row['supplement_names'], true);
            $type = json_decode($row['type'], true);
            $quantities = json_decode($row['quantities'], true);
            $powers = json_decode($row['powers'], true);
            $brands = json_decode($row['brands'], true);
            $dosages = json_decode($row['dosages'], true);
            $links = json_decode($row['links'], true);
            $compositions = json_decode($row['compositions'], true);
            $formid = $row['form_id'];
            $createdAtSupplement = $row['created_at']; // new field

            $numSupplements = is_array($supplementNames) ? count($supplementNames) : 0;

            for ($i = 0; $i < $numSupplements; $i++) {
                $supplementsData[] = [
                    'id' => $supplementIds[$i] ?? null,
                    'name' => $supplementNames[$i] ?? '-',
                    'type' => $type[$i] ?? '-',
                    'quantity' => $quantities[$i] ?? '-',
                    'power' => $powers[$i] ?? '-',
                    'brand' => $brands[$i] ?? '-',
                    'dosage' => isset($dosages[$i]) ? implode(", ", (array) $dosages[$i]) : '-',
                    'links' => $links[$i] ?? '-',
                    'compositions' => $compositions[$i] ?? '-',
                    'formid' => $formid,
                    'created_at' => $createdAtSupplement
                ];
            }
        }
    }

    // Add supplements data to the report
    $report['supplementsData'] = $supplementsData;

    // Final JSON response
    ob_end_clean();
    echo json_encode(["success" => true, "report" => $report]);
    exit();

}

// If no data found
echo json_encode(["success" => false, "message" => "No data found"]);
$link->close();
?>