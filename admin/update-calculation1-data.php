<?php
require_once "./db-creds.php";
session_start();

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Check if required data is provided
if (!isset($_POST['trainee_id']) || !isset($_POST['plan_id']) || !isset($_POST['supplements']) || !isset($_POST['trainee_data']) || !isset($_POST['plan_data']) || !isset($_POST['food_items'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required data']);
    exit();
}

$trainee_id = mysqli_real_escape_string($link, $_POST['trainee_id']);
$plan_id = mysqli_real_escape_string($link, $_POST['plan_id']);
$supplements = json_decode($_POST['supplements'], true);
$trainee_data = json_decode($_POST['trainee_data'], true);
$plan_data = json_decode($_POST['plan_data'], true);
$food_items = json_decode($_POST['food_items'], true);

if (!$supplements || !$trainee_data || !$plan_data || !$food_items) {
    echo json_encode(['success' => false, 'message' => 'Invalid data format']);
    exit();
}

// Start transaction
mysqli_begin_transaction($link);

try {
    // 1. Update trainee data
    $trainee_update = "UPDATE trainee SET 
        traineeDailyCalorieRecommendation = '" . mysqli_real_escape_string($link, $trainee_data['traineeDailyCalorieRecommendation']) . "',
        traineeDailyProteinIntake = '" . mysqli_real_escape_string($link, $trainee_data['traineeDailyProteinIntake']) . "',
        traineeDailyFatIntake = '" . mysqli_real_escape_string($link, $trainee_data['traineeDailyFatIntake']) . "',
        traineeDailyCarbsIntake = '" . mysqli_real_escape_string($link, $trainee_data['traineeDailyCarbsIntake']) . "',
        traineeProteinCalories = '" . mysqli_real_escape_string($link, $trainee_data['traineeProteinCalories']) . "',
        traineeFatCalories = '" . mysqli_real_escape_string($link, $trainee_data['traineeFatCalories']) . "',
        traineeCarbsCalories = '" . mysqli_real_escape_string($link, $trainee_data['traineeCarbsCalories']) . "',
        traineeProteinQuantity = '" . mysqli_real_escape_string($link, $trainee_data['traineeProteinQuantity']) . "',
        traineeFatQuantity = '" . mysqli_real_escape_string($link, $trainee_data['traineeFatQuantity']) . "',
        traineeCarbsQuantity = '" . mysqli_real_escape_string($link, $trainee_data['traineeCarbsQuantity']) . "'
        WHERE traineeID = '$trainee_id'";

    if (!mysqli_query($link, $trainee_update)) {
        throw new Exception('Error updating trainee data: ' . mysqli_error($link));
    }

    // 2. Update Nutrition Plan data
    $plan_update = "UPDATE diet_plans SET 
        planRequirement = '" . mysqli_real_escape_string($link, $plan_data['planRequirement']) . "',
        requiredCalories = '" . mysqli_real_escape_string($link, $plan_data['planCalorieRecommendation']) . "',
        requiredProtein = '" . mysqli_real_escape_string($link, $plan_data['planProteinQuantity']) . "',
        requiredFat = '" . mysqli_real_escape_string($link, $plan_data['planFatQuantity']) . "',
        requiredCarbs = '" . mysqli_real_escape_string($link, $plan_data['planCarbsQuantity']) . "',
        foodIDs = '" . mysqli_real_escape_string($link, implode(',', array_column($food_items, 'foodItemID'))) . "',
        foodNames = '" . mysqli_real_escape_string($link, implode(',', array_column($food_items, 'foodName'))) . "',
        foodQuantities = '" . mysqli_real_escape_string($link, implode(',', array_column($food_items, 'quantity'))) . "'
        WHERE planID = '$plan_id' AND traineeID = '$trainee_id'";

    if (!mysqli_query($link, $plan_update)) {
        throw new Exception('Error updating Nutrition Plan: ' . mysqli_error($link));
    }

    // 3. Update supplements
    // First, delete existing supplements for this plan
    $delete_query = "DELETE FROM trainee_supplements WHERE plan_id = '$plan_id' AND trainee_id = '$trainee_id'";
    if (!mysqli_query($link, $delete_query)) {
        throw new Exception('Error deleting existing supplements: ' . mysqli_error($link));
    }

    // Prepare arrays for bulk insert
    $supplement_ids = [];
    $supplement_names = [];
    $types = [];
    $quantities = [];
    $powers = [];
    $brands = [];
    $dosages = [];
    $links = [];
    $compositions = [];

    foreach ($supplements as $supplement) {
        $supplement_ids[] = $supplement['supplement_id'];
        $supplement_names[] = $supplement['supplement_name'];
        $types[] = $supplement['type'];
        $quantities[] = $supplement['quantity'];
        $powers[] = $supplement['power'];
        $brands[] = $supplement['brand'];
        $dosages[] = is_array($supplement['dosage']) ? implode(',', $supplement['dosage']) : $supplement['dosage'];
        $links[] = $supplement['link'] ?? '';
        $compositions[] = $supplement['composition'] ?? '';
    }

    // Insert new supplements with all required fields
    $insert_query = "INSERT INTO trainee_supplements (
        trainee_id, 
        trainee_name,
        supplement_ids, 
        supplement_names, 
        type, 
        quantities, 
        powers, 
        brands, 
        dosages, 
        plan_id,
        links,
        compositions,
        prescription_date,
        form_id
    ) VALUES (
        '$trainee_id',
        (SELECT traineeName FROM trainee WHERE traineeID = '$trainee_id'),
        '" . mysqli_real_escape_string($link, json_encode($supplement_ids)) . "',
        '" . mysqli_real_escape_string($link, json_encode($supplement_names)) . "',
        '" . mysqli_real_escape_string($link, json_encode($types)) . "',
        '" . mysqli_real_escape_string($link, json_encode($quantities)) . "',
        '" . mysqli_real_escape_string($link, json_encode($powers)) . "',
        '" . mysqli_real_escape_string($link, json_encode($brands)) . "',
        '" . mysqli_real_escape_string($link, json_encode($dosages)) . "',
        '$plan_id',
        '" . mysqli_real_escape_string($link, json_encode($links)) . "',
        '" . mysqli_real_escape_string($link, json_encode($compositions)) . "',
        NOW(),
        'calculation-1'
    )";


    if (!mysqli_query($link, $insert_query)) {
        throw new Exception('Error inserting supplements: ' . mysqli_error($link));
    }

    // Commit transaction
    mysqli_commit($link);
    echo json_encode(['success' => true, 'message' => 'All data updated successfully']);

} catch (Exception $e) {
    // Rollback transaction on error
    mysqli_rollback($link);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

mysqli_close($link);
?>