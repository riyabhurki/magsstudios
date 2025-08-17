<?php
include './db-creds.php';
session_start();

if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(["success" => false, "message" => "Unauthorized access"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['planID'], $data['traineeID'], $data['foods'], $data['formData'])) {
    echo json_encode(["success" => false, "message" => "Invalid data format"]);
    exit();
}

$planID = intval($data['planID']);
$traineeID = intval($data['traineeID']);
$foods = $data['foods'];
$formData = $data['formData'];

// === Update Trainee Info ===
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

if (!$updateTraineeStmt->execute()) {
    echo json_encode(["success" => false, "message" => "Failed to update trainee data: " . $updateTraineeStmt->error]);
    exit();
}

// === Get trainee name ===
$traineeQuery = "SELECT traineeName FROM trainee WHERE traineeID = ?";
$traineeStmt = $link->prepare($traineeQuery);
$traineeStmt->bind_param("i", $traineeID);
$traineeStmt->execute();
$traineeResult = $traineeStmt->get_result();

if ($traineeResult->num_rows == 0) {
    echo json_encode(["success" => false, "message" => "Trainee not found"]);
    exit();
}
$traineeName = $traineeResult->fetch_assoc()['traineeName'];
$planRequirement = $formData['traineeRequirement'];

$requiredCalories = floatval($formData['traineeCalorieRecommendation']);
$requiredProtein = floatval($formData['traineeProteinCalories']);
$requiredFat = floatval($formData['traineeFatCalories']);
$requiredCarbs = floatval($formData['traineeCarbsCalories']);

// === Food processing ===
$foodIDs = [];
$foodNames = [];
$foodQuantities = [];

$totalCalories = $totalProtein = $totalFat = $totalCarbs = 0;

foreach ($foods as $food) {
    if (!isset($food['foodName'])) {
        $foodQuery = "SELECT foodName FROM food_items WHERE foodItemID = ?";
        $foodStmt = $link->prepare($foodQuery);
        $foodStmt->bind_param("i", $food['foodItemID']);
        $foodStmt->execute();
        $foodResult = $foodStmt->get_result();
        $food['foodName'] = ($foodResult->num_rows > 0) ? $foodResult->fetch_assoc()['foodName'] : "Unknown Food";
    }

    $foodIDs[] = $food['foodItemID'];
    $foodNames[] = $food['foodName'];
    $foodQuantities[] = $food['quantity'];

    $totalProtein += floatval($food['protein']);
    $totalFat += floatval($food['fat']);
    $totalCarbs += floatval($food['carbs']);
}

$totalCalories = $totalProtein * 4 + $totalFat * 9 + $totalCarbs * 4;
$calorieDifference = $totalCalories - $requiredCalories;
$proteinDifference = $totalProtein - floatval($formData['traineeProteinQuantity']);
$fatDifference = $totalFat - floatval($formData['traineeFatQuantity']);
$carbsDifference = $totalCarbs - floatval($formData['traineeCarbsQuantity']);

$foodIDsString = implode(",", $foodIDs);
$foodNamesString = implode(",", $foodNames);
$foodQuantitiesString = implode(",", $foodQuantities);

$updateSql = "UPDATE diet_plans SET 
    traineeName = ?, planRequirement = ?, planDate = CURDATE(),
    foodIDs = ?, foodNames = ?, foodQuantities = ?,
    totalCalories = ?, totalProtein = ?, totalFat = ?, totalCarbs = ?,
    requiredCalories = ?, requiredProtein = ?, requiredFat = ?, requiredCarbs = ?,
    calorieDifference = ?, proteinDifference = ?, fatDifference = ?, carbsDifference = ?
    WHERE planID = ? AND traineeID = ?";

$updateStmt = $link->prepare($updateSql);
$updateStmt->bind_param(
    "ssssssssddddddddii",
    $traineeName, $planRequirement,
    $foodIDsString, $foodNamesString, $foodQuantitiesString,
    $totalCalories, $totalProtein, $totalFat, $totalCarbs,
    $requiredCalories, $requiredProtein, $requiredFat, $requiredCarbs,
    $calorieDifference, $proteinDifference, $fatDifference, $carbsDifference,
    $planID, $traineeID
);

if ($updateStmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Nutrition Plan updated successfully",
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
        "message" => "Failed to update Nutrition Plan: " . $updateStmt->error
    ]);
}

$link->close();
?>
