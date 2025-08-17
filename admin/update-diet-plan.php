<?php
// Include your database connection file
include('db-creds.php');

// Turn on error reporting during development (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set JSON response header
header('Content-Type: application/json');

// Only handle POST requests
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $traineeID = isset($_POST['traineeID']) ? intval($_POST['traineeID']) : null;
    $planID = isset($_POST['planID']) ? intval($_POST['planID']) : null;

    if ($traineeID && $planID) {
        // Prepare the query to get Nutrition Plan and related food items
        $query = "
          SELECT dp.planID, dp.traineeID, dp.foodIDs, dp.foodQuantities,
       fi.foodItemID, fi.foodName, fi.foodProtein, fi.foodFat, fi.foodCarbs,
       fi.foodQuantity AS baseQuantity, fi.foodLink

            FROM diet_plans dp
            LEFT JOIN food_items fi ON FIND_IN_SET(fi.foodItemID, dp.foodIDs) > 0
            WHERE dp.traineeID = ? AND dp.planID = ?
        ";

        if ($stmt = mysqli_prepare($link, $query)) {
            mysqli_stmt_bind_param($stmt, "ii", $traineeID, $planID);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            $foodDetails = [];

            // Get first row to extract foodIDs and quantities
            $firstRow = mysqli_fetch_assoc($result);

            if ($firstRow) {
                $foodIDs = explode(',', $firstRow['foodIDs']);
                $dietQuantities = explode(',', $firstRow['foodQuantities']);

                // Reset pointer to process all rows again
                mysqli_data_seek($result, 0);

                while ($row = mysqli_fetch_assoc($result)) {
                    if (!isset($row['foodItemID']) || !in_array($row['foodItemID'], $foodIDs)) {
                        continue;
                    }

                    $foodItemID = $row['foodItemID'];
                    $index = array_search($foodItemID, $foodIDs);

                    if ($index !== false && isset($dietQuantities[$index])) {
                        $dietQuantity = floatval($dietQuantities[$index]);
                        $baseQuantity = floatval($row['baseQuantity']) ?: 1;

                        // Scale nutrients based on actual quantity
                        $scaledProtein = ($row['foodProtein'] / $baseQuantity) * $dietQuantity;
                        $scaledFat = ($row['foodFat'] / $baseQuantity) * $dietQuantity;
                        $scaledCarbs = ($row['foodCarbs'] / $baseQuantity) * $dietQuantity;

                        $foodDetails[] = [
                            'foodId' => $foodItemID,
                            'foodName' => $row['foodName'],
                            'foodLink' => $row['foodLink'] ?? '',
                            'foodQuantity' => $dietQuantity,
                            'foodProtein' => round($scaledProtein, 2),
                            'foodFat' => round($scaledFat, 2),
                            'foodCarbs' => round($scaledCarbs, 2)
                        ];
                    }
                }

                echo json_encode([
                    'success' => true,
                    'data' => ['foodDetails' => $foodDetails]
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'No Nutrition Plan found for the given trainee and plan.'
                ]);
            }

            mysqli_stmt_close($stmt);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to prepare query.'
            ]);
        }

        mysqli_close($link);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Trainee ID and Plan ID are required.'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
}
?>