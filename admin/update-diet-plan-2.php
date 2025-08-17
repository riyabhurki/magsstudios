<?php
// Enable error logging
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'diet_plan_errors.log');

// Set JSON header
header('Content-Type: application/json');

// Function to log errors
function logError($message)
{
    error_log(date('[Y-m-d H:i:s] ') . $message . "\n", 3, 'diet_plan_errors.log');
}

// Function to send JSON response
function sendJsonResponse($success, $message, $data = null)
{
    $response = [
        "success" => $success,
        "message" => $message
    ];
    if ($data !== null) {
        $response = array_merge($response, $data);
    }
    echo json_encode($response);
    exit();
}

try {
    include './db-creds.php';
    session_start();

    // Check admin authentication
    if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
        logError("Unauthorized access attempt");
        sendJsonResponse(false, "Unauthorized access");
    }

    // Receive JSON data
    $json = file_get_contents("php://input");
    if ($json === false) {
        logError("Failed to read input data");
        sendJsonResponse(false, "Failed to read input data");
    }

    $data = json_decode($json, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        logError("JSON decode error: " . json_last_error_msg());
        sendJsonResponse(false, "Invalid JSON data: " . json_last_error_msg());
    }

    if (!$data || !isset($data['planID']) || !isset($data['traineeID']) || !isset($data['foods']) || !isset($data['nutrition'])) {
        logError("Missing required fields in data");
        sendJsonResponse(false, "Invalid data format: Missing required fields");
    }

    // Extract data
    $planID = intval($data['planID']);
    $traineeID = intval($data['traineeID']);
    $foods = $data['foods'];
    $nutrition = $data['nutrition'];

    // Verify database connection
    if (!isset($link) || !$link) {
        logError("Database connection failed");
        sendJsonResponse(false, "Database connection failed");
    }

    // Get trainee information
    $traineeQuery = "SELECT traineeName, traineeRequirement, traineeCurrentWeight, traineeIdealWeight FROM trainee WHERE traineeID = ?";
    $traineeStmt = $link->prepare($traineeQuery);
    if (!$traineeStmt) {
        logError("Failed to prepare trainee query: " . $link->error);
        sendJsonResponse(false, "Database error: " . $link->error);
    }

    $traineeStmt->bind_param("i", $traineeID);
    if (!$traineeStmt->execute()) {
        logError("Failed to execute trainee query: " . $traineeStmt->error);
        sendJsonResponse(false, "Failed to fetch trainee data: " . $traineeStmt->error);
    }

    $traineeResult = $traineeStmt->get_result();
    if ($traineeResult->num_rows == 0) {
        logError("Trainee not found: ID " . $traineeID);
        sendJsonResponse(false, "Trainee not found");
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

    // Start transaction
    $link->autocommit(FALSE);

    // Update Nutrition Plan
    $updateSql = "UPDATE diet_plans_method2 SET 
        traineeName = ?,
        planRequirement = ?,
        foodIDs = ?,
        foodNames = ?,
        foodQuantities = ?,
        totalCalories = ?,
        totalProtein = ?,
        totalFat = ?,
        totalCarbs = ?,
        targetProtein = ?,
        targetFat = ?,
        targetCarbs = ?,
        proteinMultiple = ?,
        fatMultiple = ?,
        carbsMultiple = ?,
        proteinDifference = ?,
        fatDifference = ?,
        carbsDifference = ?,
        idealWeight = ?,
        currentWeight = ?
        WHERE planID = ? AND traineeID = ?";

    $updateStmt = $link->prepare($updateSql);
    if (!$updateStmt) {
        throw new Exception("Failed to prepare update statement: " . $link->error);
    }

    $updateStmt->bind_param(
        "sssssdddddddddddddddii",
        $traineeName,
        $planRequirement,
        $foodIDsString,
        $foodNamesString,
        $foodQuantitiesString,
        $totalCalories,
        $totalProteinGrams,
        $totalFatGrams,
        $totalCarbsGrams,
        $targetProtein,
        $targetFat,
        $targetCarbs,
        $proteinMultiple,
        $fatMultiple,
        $carbsMultiple,
        $proteinDifference,
        $fatDifference,
        $carbsDifference,
        $idealWeight,
        $currentWeight,
        $planID,
        $traineeID
    );

    if (!$updateStmt->execute()) {
        throw new Exception("Failed to update Nutrition Plan: " . $updateStmt->error);
    }

    // Handle supplements if provided
    if (isset($data['supplements']) && is_array($data['supplements'])) {
        // Delete existing supplements
        $deleteSql = "DELETE FROM trainee_supplements_method2 WHERE plan_id = ?";
        $deleteStmt = $link->prepare($deleteSql);
        if (!$deleteStmt) {
            throw new Exception("Failed to prepare delete supplements statement: " . $link->error);
        }
        $deleteStmt->bind_param("i", $planID);
        if (!$deleteStmt->execute()) {
            throw new Exception("Failed to delete existing supplements: " . $deleteStmt->error);
        }

        // Insert new supplements if any
        if (!empty($data['supplements'])) {
            // Prepare arrays for supplement information
            $supplementIds = [];
            $supplementNames = [];
            $type = [];
            $quantities = [];
            $powers = [];
            $brands = [];
            $dosages = [];
            $links = [];
            $compositions = [];

            foreach ($data['supplements'] as $supplement) {
                $supplementIds[] = $supplement['supplement_id'];
                $supplementNames[] = $supplement['supplement_name'];
                $type[] = $supplement['type'] ?? '';
                $quantities[] = $supplement['quantity'];
                $powers[] = $supplement['power'] ?? '';
                $brands[] = $supplement['brand'] ?? '';
                $dosages[] = is_array($supplement['dosage']) ? $supplement['dosage'] : [];
                $links[] = $supplement['link'] ?? '';
                $compositions[] = $supplement['composition'] ?? '';
            }

            // Convert arrays to JSON
            $supplementIdsJson = json_encode($supplementIds);
            $supplementNamesJson = json_encode($supplementNames);
            $typeJson = json_encode($type);
            $quantitiesJson = json_encode($quantities);
            $powersJson = json_encode($powers);
            $brandsJson = json_encode($brands);
            $dosagesJson = json_encode($dosages);
            $linksJson = json_encode($links);
            $compositionsJson = json_encode($compositions);
            $currentDate = date("Y-m-d");

            // Insert new supplements
            // Insert new supplements
            $insertSql = "INSERT INTO trainee_supplements_method2 (
    plan_id, trainee_id, trainee_name, supplement_ids, supplement_names, type,
    quantities, powers, brands, dosages, links, compositions, prescription_date, form_id
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $insertStmt = $link->prepare($insertSql);
            if (!$insertStmt) {
                throw new Exception("Failed to prepare insert supplements statement: " . $link->error);
            }

            $formID = 'calculation-2';

            $insertStmt->bind_param(
                "iissssssssssss",
                $planID,
                $traineeID,
                $traineeName,
                $supplementIdsJson,
                $supplementNamesJson,
                $typeJson,
                $quantitiesJson,
                $powersJson,
                $brandsJson,
                $dosagesJson,
                $linksJson,
                $compositionsJson,
                $currentDate,
                $formID
            );

            if (!$insertStmt->execute()) {
                throw new Exception("Failed to insert supplements: " . $insertStmt->error);
            }

        }
    }

    // Commit transaction
    if (!$link->commit()) {
        throw new Exception("Failed to commit transaction: " . $link->error);
    }

    // Return success response
    sendJsonResponse(true, "Nutrition Plan and supplements updated successfully", [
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

} catch (Exception $e) {
    logError("Exception caught: " . $e->getMessage());

    // Rollback transaction on error
    if (isset($link)) {
        $link->rollback();
    }

    // Return error response
    sendJsonResponse(false, "Server error: " . $e->getMessage());
} catch (Error $e) {
    logError("PHP Error caught: " . $e->getMessage());

    // Rollback transaction on error
    if (isset($link)) {
        $link->rollback();
    }

    // Return error response
    sendJsonResponse(false, "Server error: " . $e->getMessage());
} finally {
    // Close statements if they exist
    if (isset($updateStmt))
        $updateStmt->close();
    if (isset($deleteStmt))
        $deleteStmt->close();
    if (isset($insertStmt))
        $insertStmt->close();
    if (isset($traineeStmt))
        $traineeStmt->close();

    // Close connection
    if (isset($link)) {
        $link->autocommit(TRUE);
        $link->close();
    }
}