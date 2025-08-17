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

if (!$data || !isset($data['traineeID']) || !isset($data['foods'])) {
    echo json_encode(["success" => false, "message" => "Invalid data format"]);
    exit();
}

// Extract data
$traineeID = intval($data['traineeID']);
$foods = $data['foods'];
$formData = $data['formData']; // Get form data from the request

// First, update the trainee information in the trainee table
$updateTraineeQuery = "UPDATE trainee SET 
                      traineeRequirement = ?,
                      traineeDailyCalorieRecommendation = ?,
                      traineeDailyProteinIntake = ?,
                      traineeDailyFatIntake = ?,
                      traineeDailyCarbsIntake = ?,
                      traineeProteinCalories = ?,
                      traineeFatCalories = ?,
                      traineeCarbsCalories = ?,
                      traineeProteinQuantity = ?,
                      traineeFatQuantity = ?,
                      traineeCarbsQuantity = ?
                      WHERE traineeID = ?";
                      
$updateTraineeStmt = $link->prepare($updateTraineeQuery);
$updateTraineeStmt->bind_param(
    "sddddddddddi",
    $formData['traineeRequirement'],
    $formData['traineeCalorieRecommendation'],
    $formData['traineeDailyProteinIntake'],
    $formData['traineeDailyFatIntake'],
    $formData['traineeDailyCarbsIntake'],
    $formData['traineeProteinCalories'],
    $formData['traineeFatCalories'],
    $formData['traineeCarbsCalories'],
    $formData['traineeProteinQuantity'],
    $formData['traineeFatQuantity'],
    $formData['traineeCarbsQuantity'],
    $traineeID
);

// Execute the trainee update
if (!$updateTraineeStmt->execute()) {
    echo json_encode([
        "success" => false, 
        "message" => "Failed to update trainee data: " . $updateTraineeStmt->error
    ]);
    exit();
}

// Check if table exists, create if not
$checkTable = "SHOW TABLES LIKE 'diet_plans'";
$tableExists = $link->query($checkTable);

if ($tableExists->num_rows == 0) {
    // Create the diet_plans table
    $createTable = "CREATE TABLE diet_plans (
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
        requiredCalories DECIMAL(10,2) NOT NULL,
        requiredProtein DECIMAL(10,2) NOT NULL,
        requiredFat DECIMAL(10,2) NOT NULL,
        requiredCarbs DECIMAL(10,2) NOT NULL,
        calorieDifference DECIMAL(10,2) NOT NULL,
        proteinDifference DECIMAL(10,2) NOT NULL,
        fatDifference DECIMAL(10,2) NOT NULL,
        carbsDifference DECIMAL(10,2) NOT NULL,
        createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (traineeID) REFERENCES trainee(traineeID)
    )";
    
    if (!$link->query($createTable)) {
        echo json_encode(["success" => false, "message" => "Failed to create diet_plans table: " . $link->error]);
        exit();
    }
}

// Get trainee information (fetch the name and now use the updated requirement value)
$traineeQuery = "SELECT traineeName FROM trainee WHERE traineeID = ?";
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
$planRequirement = $formData['traineeRequirement']; // Use the value from form data

// Use the values from the form data (which have been updated in the database)
$requiredCalories = floatval($formData['traineeCalorieRecommendation']);
$requiredProtein = floatval($formData['traineeProteinCalories']);
$requiredFat = floatval($formData['traineeFatCalories']);
$requiredCarbs = floatval($formData['traineeCarbsCalories']);

// Prepare arrays for food information
$foodIDs = [];
$foodNames = [];
$foodQuantities = [];

// Calculate totals
$totalCalories = 0;
$totalProtein = 0;
$totalFat = 0;
$totalCarbs = 0;

// Process food items
foreach ($foods as $food) {
    // Fetch food name if not provided
    if (!isset($food['foodName'])) {
        $foodQuery = "SELECT foodName FROM food_items WHERE foodItemID = ?";
        $foodStmt = $link->prepare($foodQuery);
        $foodStmt->bind_param("i", $food['foodItemID']);
        $foodStmt->execute();
        $foodResult = $foodStmt->get_result();
        
        if ($foodResult->num_rows > 0) {
            $foodRow = $foodResult->fetch_assoc();
            $food['foodName'] = $foodRow['foodName'];
        } else {
            $food['foodName'] = "Unknown Food";
        }
    }
    
    // Add to arrays
    $foodIDs[] = $food['foodItemID'];
    $foodNames[] = $food['foodName'];
    $foodQuantities[] = $food['quantity'];
    
    // Add to totals
    $totalProtein += floatval($food['protein']);
    $totalFat += floatval($food['fat']);
    $totalCarbs += floatval($food['carbs']);
}

// Calculate total calories and differences
$totalCalories = $totalProtein * 4 + $totalFat * 9 + $totalCarbs * 4; // Fixed calorie calculation
$calorieDifference = $totalCalories - $requiredCalories;
$proteinDifference = $totalProtein - floatval($formData['traineeProteinQuantity']);
$fatDifference = $totalFat - floatval($formData['traineeFatQuantity']);
$carbsDifference = $totalCarbs - floatval($formData['traineeCarbsQuantity']);

// Convert arrays to comma-separated strings
$foodIDsString = implode(",", $foodIDs);
$foodNamesString = implode(",", $foodNames);
$foodQuantitiesString = implode(",", $foodQuantities);

// Current date in YYYY-MM-DD format
$currentDate = date("Y-m-d");

// Insert Nutrition Plan
$insertSql = "INSERT INTO diet_plans (
                traineeID, traineeName, planRequirement, planDate,
                foodIDs, foodNames, foodQuantities,
                totalCalories, totalProtein, totalFat, totalCarbs,
                requiredCalories, requiredProtein, requiredFat, requiredCarbs,
                calorieDifference, proteinDifference, fatDifference, carbsDifference
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$insertStmt = $link->prepare($insertSql);
$insertStmt->bind_param(
    "issssssdddddddddddd",
    $traineeID, $traineeName, $planRequirement, $currentDate,
    $foodIDsString, $foodNamesString, $foodQuantitiesString,
    $totalCalories, $totalProtein, $totalFat, $totalCarbs,
    $requiredCalories, $requiredProtein, $requiredFat, $requiredCarbs,
    $calorieDifference, $proteinDifference, $fatDifference, $carbsDifference
);

if ($insertStmt->execute()) {
    $planID = $link->insert_id;
    echo json_encode([
        "success" => true, 
        "message" => "Diet plan saved successfully",
        "planID" => $planID,
        "nutritionData" => [
            "totalCalories" => $totalCalories,
            "totalProtein" => $totalProtein,
            "totalFat" => $totalFat,
            "totalCarbs" => $totalCarbs,
            "calorieDifference" => $calorieDifference,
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