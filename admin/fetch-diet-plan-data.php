<?php
require_once "./db-creds.php";
session_start();

// Set JSON header
header('Content-Type: application/json');

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(['error' => 'Unauthorized access']);
    exit();
}

// Get plan ID from request
$planID = isset($_GET['planID']) ? intval($_GET['planID']) : 0;

if (!$planID) {
    echo json_encode(['error' => 'Invalid plan ID']);
    exit();
}

try {
    // Fetch Nutrition Plan data
    $query = "SELECT * FROM diet_plans_method2 WHERE planID = ?";
    $stmt = $link->prepare($query);

    if (!$stmt) {
        throw new Exception("Database prepare error: " . $link->error);
    }

    $stmt->bind_param("i", $planID);

    if (!$stmt->execute()) {
        throw new Exception("Database execute error: " . $stmt->error);
    }

    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Parse comma-separated strings into arrays
        $foodIDs = explode(',', $row['foodIDs']);
        $foodNames = explode(',', $row['foodNames']);
        $foodQuantities = explode(',', $row['foodQuantities']);

        // Fetch food items details
        $foodItems = [];
        if (!empty($foodIDs)) {
            $placeholders = str_repeat('?,', count($foodIDs) - 1) . '?';
            $foodQuery = "SELECT * FROM food_items WHERE foodItemID IN ($placeholders)";
            $foodStmt = $link->prepare($foodQuery);

            if (!$foodStmt) {
                throw new Exception("Food items prepare error: " . $link->error);
            }

            $types = str_repeat('i', count($foodIDs));
            $foodStmt->bind_param($types, ...$foodIDs);

            if (!$foodStmt->execute()) {
                throw new Exception("Food items execute error: " . $foodStmt->error);
            }

            $foodResult = $foodStmt->get_result();
            while ($food = $foodResult->fetch_assoc()) {
                $foodItems[$food['foodItemID']] = $food;
            }
            $foodStmt->close();
        }

        // Calculate scaled nutrient values for each food item
        $scaledFoodItems = [];
        for ($i = 0; $i < count($foodIDs); $i++) {
            $foodID = $foodIDs[$i];
            $quantity = floatval($foodQuantities[$i]);


            if (isset($foodItems[$foodID])) {
                $food = $foodItems[$foodID];
                $baseQuantity = floatval($food['foodQuantity']) ?: 1;
                $ratio = $quantity / $baseQuantity;

                $scaledFoodItems[] = [
                    'foodItemID' => $foodID,
                    'foodName' => $foodNames[$i],
                    'foodLink' => $food['foodLink'],
                    'quantity' => $quantity,
                    'proteinGrams' => round($food['foodProtein'] * $ratio, 1),
                    'fatGrams' => round($food['foodFat'] * $ratio, 1),
                    'carbsGrams' => round($food['foodCarbs'] * $ratio, 1),
                    'proteinCalories' => round($food['foodProtein'] * $ratio * 4),
                    'fatCalories' => round($food['foodFat'] * $ratio * 9),
                    'carbsCalories' => round($food['foodCarbs'] * $ratio * 4)
                ];
            }
        }

        // Prepare the response
        $response = [
            'planID' => $row['planID'],
            'traineeID' => $row['traineeID'],
            'proteinMultiple' => floatval($row['proteinMultiple']),
            'fatMultiple' => floatval($row['fatMultiple']),
            'carbsMultiple' => floatval($row['carbsMultiple']),
            'totalCalories' => floatval($row['totalCalories']),
            'totalProtein' => floatval($row['totalProtein']),
            'totalFat' => floatval($row['totalFat']),
            'totalCarbs' => floatval($row['totalCarbs']),
            'targetProtein' => floatval($row['targetProtein']),
            'targetFat' => floatval($row['targetFat']),
            'targetCarbs' => floatval($row['targetCarbs']),
            'proteinDifference' => floatval($row['proteinDifference']),
            'fatDifference' => floatval($row['fatDifference']),
            'carbsDifference' => floatval($row['carbsDifference']),
            'idealWeight' => floatval($row['idealWeight']),
            'currentWeight' => floatval($row['currentWeight']),
            'foodItems' => $scaledFoodItems
        ];

        echo json_encode($response);
    } else {
        echo json_encode(['error' => 'Diet plan not found']);
    }

    $stmt->close();
    $link->close();
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>