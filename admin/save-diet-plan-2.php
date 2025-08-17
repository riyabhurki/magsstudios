<?php
include './db-creds.php';
session_start();

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(["success" => false, "message" => "Unauthorized access"]);
    exit();
}

// Receive JSON data
$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['traineeID']) || !isset($data['foods']) || !isset($data['nutrition'])) {
    echo json_encode(["success" => false, "message" => "Invalid data format"]);
    exit();
}

// Extract data
$traineeID = intval($data['traineeID']);
$foods = $data['foods'];
$nutrition = $data['nutrition'];

// Check if table exists, create if not
$checkTable = "SHOW TABLES LIKE 'diet_plans_method2'";
$tableExists = $link->query($checkTable);

if ($tableExists->num_rows == 0) {
    // Create the diet_plans_method2 table
    $createTable = "CREATE TABLE diet_plans_method2 (
        planID INT AUTO_INCREMENT PRIMARY KEY,
        traineeID INT NOT NULL,
        traineeName VARCHAR(255) NOT NULL,
        planRequirement VARCHAR(255),
        planDate DATE NOT NULL,
        foodIDs TEXT NOT NULL,
        foodNames TEXT NOT NULL,
        foodQuantities TEXT NOT NULL,
        totalCalories DECIMAL(10,2) NOT NULL,
        totalProtein DECIMAL(10,2) NOT NULL,
        totalFat DECIMAL(10,2) NOT NULL,
        totalCarbs DECIMAL(10,2) NOT NULL,
        targetProtein DECIMAL(10,2) NOT NULL,
        targetFat DECIMAL(10,2) NOT NULL,
        targetCarbs DECIMAL(10,2) NOT NULL,
        proteinMultiple DECIMAL(5,2) NOT NULL,
        fatMultiple DECIMAL(5,2) NOT NULL,
        carbsMultiple DECIMAL(5,2) NOT NULL,
        proteinDifference DECIMAL(10,2) NOT NULL,
        fatDifference DECIMAL(10,2) NOT NULL,
        carbsDifference DECIMAL(10,2) NOT NULL,
        idealWeight DECIMAL(10,2),
        currentWeight DECIMAL(10,2),
        createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (traineeID) REFERENCES trainee(traineeID)
    )";
    
    if (!$link->query($createTable)) {
        echo json_encode(["success" => false, "message" => "Failed to create diet_plans_method2 table: " . $link->error]);
        exit();
    }
}

// Get trainee information
$traineeQuery = "SELECT traineeName, traineeRequirement, traineeCurrentWeight, traineeIdealWeight FROM trainee WHERE traineeID = ?";
$traineeStmt = $link->prepare($traineeQuery);
$traineeStmt->bind_param("i", $traineeID);
$traineeStmt->execute();
$traineeResult = $traineeStmt->get_result();

if ($traineeResult->num_rows == 0) {
    echo json_encode(["success" => false, "message" => "Trainee not found"]);
    exit();
}

$traineeData = $traineeResult->fetch_assoc();
$traineeName = $traineeData['traineeName'];
$planRequirement = $traineeData['traineeRequirement'];
$currentWeight = floatval($traineeData['traineeCurrentWeight']);
$idealWeight = floatval($traineeData['traineeIdealWeight']);

// Prepare arrays for food information
$foodIDs = [];
$foodNames = [];
$foodQuantities = [];

// Calculate totals from selected foods
$totalProteinGrams = 0;
$totalFatGrams = 0;
$totalCarbsGrams = 0;
$totalProteinCalories = 0;
$totalFatCalories = 0;
$totalCarbsCalories = 0;
$totalCalories = 0;

// Process food items
foreach ($foods as $food) {
    // Add to arrays
    $foodIDs[] = $food['foodItemID'];
    $foodNames[] = $food['foodName'];
    $foodQuantities[] = $food['quantity'];
    
    // Add to totals
    $proteinGrams = floatval($food['proteinGrams']);
    $fatGrams = floatval($food['fatGrams']);
    $carbsGrams = floatval($food['carbsGrams']);
    
    $totalProteinGrams += $proteinGrams;
    $totalFatGrams += $fatGrams;
    $totalCarbsGrams += $carbsGrams;
    
    $totalProteinCalories += floatval($food['proteinCalories']);
    $totalFatCalories += floatval($food['fatCalories']);
    $totalCarbsCalories += floatval($food['carbsCalories']);
}

// Calculate total calories
$totalCalories = $totalProteinCalories + $totalFatCalories + $totalCarbsCalories;

// Get target nutrients from nutrition data
$targetProtein = floatval($nutrition['proteinGrams']);
$targetFat = floatval($nutrition['fatGrams']);
$targetCarbs = floatval($nutrition['carbsGrams']);

// Get multiples from nutrition data
$proteinMultiple = floatval($nutrition['proteinMultiple']);
$fatMultiple = floatval($nutrition['fatMultiple']);
$carbsMultiple = floatval($nutrition['carbsMultiple']);

// Calculate differences
$proteinDifference = $totalProteinGrams - $targetProtein;
$fatDifference = $totalFatGrams - $targetFat;
$carbsDifference = $totalCarbsGrams - $targetCarbs;

// Convert arrays to comma-separated strings
$foodIDsString = implode(",", $foodIDs);
$foodNamesString = implode(",", $foodNames);
$foodQuantitiesString = implode(",", $foodQuantities);

// Current date in YYYY-MM-DD format
$currentDate = date("Y-m-d");

// Insert Nutrition Plan
$insertSql = "INSERT INTO diet_plans_method2 (
                traineeID, traineeName, planRequirement, planDate,
                foodIDs, foodNames, foodQuantities,
                totalCalories, totalProtein, totalFat, totalCarbs,
                targetProtein, targetFat, targetCarbs,
                proteinMultiple, fatMultiple, carbsMultiple,
                proteinDifference, fatDifference, carbsDifference,
                idealWeight, currentWeight
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$insertStmt = $link->prepare($insertSql);
$insertStmt->bind_param(
    "issssssddddddddddddddd",
    $traineeID, $traineeName, $planRequirement, $currentDate,
    $foodIDsString, $foodNamesString, $foodQuantitiesString,
    $totalCalories, $totalProteinGrams, $totalFatGrams, $totalCarbsGrams,
    $targetProtein, $targetFat, $targetCarbs,
    $proteinMultiple, $fatMultiple, $carbsMultiple,
    $proteinDifference, $fatDifference, $carbsDifference,
    $idealWeight, $currentWeight
);

if ($insertStmt->execute()) {
    $planID = $link->insert_id;
    echo json_encode([
        "success" => true, 
        "message" => "Nutrition Plan saved successfully",
        "planID" => $planID,
        "nutritionData" => [
            "totalCalories" => $totalCalories,
            "totalProteinGrams" => $totalProteinGrams,
            "totalFatGrams" => $totalFatGrams,
            "totalCarbsGrams" => $totalCarbsGrams,
            "proteinDifference" => $proteinDifference,
            "fatDifference" => $fatDifference,
            "carbsDifference" => $carbsDifference
        ]
    ]);
} else {
    echo json_encode([
        "success" => false, 
        "message" => "Failed to save Nutrition Plan: " . $insertStmt->error
    ]);
}

$link->close();
?>