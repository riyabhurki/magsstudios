<?php
require_once "./db-creds.php";
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(["success" => false, "message" => "Unauthorized access"]);
    exit();
}

if (
    !isset($_GET['traineeID']) || empty($_GET['traineeID']) ||
    !isset($_GET['createdAt']) || empty($_GET['createdAt'])
) {
    echo json_encode(["success" => false, "message" => "Trainee ID and Created At are required"]);
    exit();
}

$traineeID = intval($_GET['traineeID']);
$createdAt = $_GET['createdAt'];
$method = isset($_GET['method']) ? $_GET['method'] : null;

if (!$link) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit();
}

$query = "SELECT dp.*, t.traineeAge, t.traineeHeight 
          FROM diet_plans_method2 dp
          JOIN trainee t ON dp.traineeID = t.traineeID
          WHERE dp.traineeID = ? AND dp.createdAt = ?";
$stmt = $link->prepare($query);

if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Query preparation failed"]);
    exit();
}

$stmt->bind_param("is", $traineeID, $createdAt);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode(["success" => false, "message" => "No Nutrition Plan found for the selected trainee and date"]);
    exit();
}

$dietPlan = $result->fetch_assoc();

$foodIDs = explode(',', $dietPlan['foodIDs']);
$foodNames = explode(',', $dietPlan['foodNames']);
$foodQuantities = explode(',', $dietPlan['foodQuantities']);

$foodData = [];
$totalCalories = 0;
$totalProtein = 0;
$totalFat = 0;
$totalCarbs = 0;

$foodQuery = "SELECT * FROM food_items WHERE foodItemID = ?";
$foodStmt = $link->prepare($foodQuery);

foreach ($foodIDs as $index => $foodID) {
    $foodStmt->bind_param("i", $foodID);
    $foodStmt->execute();
    $foodResult = $foodStmt->get_result()->fetch_assoc();

    if ($foodResult) {
        $quantity = floatval($foodQuantities[$index]);
        $baseQuantity = floatval($foodResult['foodQuantity']);
        $multiplier = $baseQuantity > 0 ? $quantity / $baseQuantity : 0;

        $proteinValue = floatval($foodResult['foodProtein']) * $multiplier;
        $fatValue = floatval($foodResult['foodFat']) * $multiplier;
        $carbsValue = floatval($foodResult['foodCarbs']) * $multiplier;
        $caloriesValue = floatval($foodResult['foodCalories']) * $multiplier;

        $foodData[] = [
            'foodName' => $foodNames[$index],
            'quantity' => $quantity,
            'protein' => $proteinValue,
            'fat' => $fatValue,
            'carbs' => $carbsValue,
            'calories' => $caloriesValue,
            'foodNote' => str_replace(["\r\n", "\n", "\r"], "<br>", $foodResult['foodNote'] ?? '')
        ];

        $totalProtein += $proteinValue;
        $totalFat += $fatValue;
        $totalCarbs += $carbsValue;
        $totalCalories += $caloriesValue;
    }
}

// Updated supplement logic to use created_at
$supplementsData = [];
if ($method === 'method2') {
    $supplementsQuery = "SELECT supplement_names, supplement_ids, quantities, powers, brands, type, dosages, links, compositions, form_id, created_at 
                         FROM trainee_supplements_method2 
                         WHERE trainee_id = ? AND form_id = 'calculation-2' AND DATE(created_at) = DATE(?)";
} else {
    $supplementsQuery = "SELECT supplement_names, supplement_ids, quantities, powers, brands, type, dosages, links, compositions, form_id, created_at 
                         FROM trainee_supplements_method2 
                         WHERE trainee_id = ? AND DATE(created_at) = DATE(?)";
}

$supplementsStmt = $link->prepare($supplementsQuery);

if (!$supplementsStmt) {
    echo json_encode(["success" => false, "message" => "Supplements query preparation failed: " . $link->error]);
    exit();
}

if ($method === 'method2') {
    $supplementsStmt->bind_param("is", $traineeID, $createdAt);
} else {
    $supplementsStmt->bind_param("is", $traineeID, $createdAt);
}

$supplementsStmt->execute();
$supplementsResult = $supplementsStmt->get_result();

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

// Final response
$response = [
    'success' => true,
    'report' => [
        'traineeID' => $dietPlan['traineeID'],
        'traineeName' => $dietPlan['traineeName'],
        'planRequirement' => $dietPlan['planRequirement'],
        'createdAt' => $dietPlan['createdAt'], // Changed from planDate to createdAt
        'requiredCalories' => $dietPlan['targetProtein'] + $dietPlan['targetFat'] + $dietPlan['targetCarbs'],
        'requiredProtein' => $dietPlan['targetProtein'],
        'requiredFat' => $dietPlan['targetFat'],
        'requiredCarbs' => $dietPlan['targetCarbs'],
        'totalCalories' => $totalCalories,
        'totalProtein' => $totalProtein,
        'totalFat' => $totalFat,
        'totalCarbs' => $totalCarbs,
        'traineeAge' => $dietPlan['traineeAge'],
        'traineeHeight' => $dietPlan['traineeHeight'],
        'traineeCurrentWeight' => $dietPlan['currentWeight'],
        'traineeIdealWeight' => $dietPlan['idealWeight'],
        'proteinMultiple' => $dietPlan['proteinMultiple'],
        'fatMultiple' => $dietPlan['fatMultiple'],
        'carbsMultiple' => $dietPlan['carbsMultiple'],
        'proteinDifference' => $dietPlan['proteinDifference'],
        'fatDifference' => $dietPlan['fatDifference'],
        'carbsDifference' => $dietPlan['carbsDifference'],
        'foodData' => $foodData,
        'supplementsData' => $supplementsData
    ]
];

echo json_encode($response);
$link->close();
?>