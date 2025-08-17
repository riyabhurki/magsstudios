<?php
require_once './db-creds.php';
session_start();

// Set header to return JSON
header('Content-Type: application/json');

// Check if admin is logged in
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Check if plan_id is provided
if (!isset($_GET['plan_id'])) {
    echo json_encode(['success' => false, 'message' => 'Plan ID is required']);
    exit;
}

$planID = mysqli_real_escape_string($link, $_GET['plan_id']);

// Query to fetch details from trainee_supplements table for the given plan_id
$query = "SELECT *
          FROM trainee_supplements
          WHERE plan_id = ?";

try {
    $stmt = mysqli_prepare($link, $query);
    if (!$stmt) {
        throw new Exception("Query preparation failed: " . mysqli_error($link));
    }

    mysqli_stmt_bind_param($stmt, "s", $planID);

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Query execution failed: " . mysqli_stmt_error($stmt));
    }

    $result = mysqli_stmt_get_result($stmt);
    if (!$result) {
        throw new Exception("Failed to get result: " . mysqli_error($link));
    }

    $supplements = [];
    while ($row = mysqli_fetch_assoc($result)) {
        // Convert JSON strings to arrays
        $supplement_ids = json_decode($row['supplement_ids'], true) ?? [];
        $supplement_names = json_decode($row['supplement_names'], true) ?? [];
        $types = json_decode($row['type'], true) ?? [];
        $quantities = json_decode($row['quantities'], true) ?? [];
        $powers = json_decode($row['powers'], true) ?? [];
        $brands = json_decode($row['brands'], true) ?? [];
        $dosages = json_decode($row['dosages'], true) ?? [];
        $links = json_decode($row['links'], true) ?? [];
        $compositions = json_decode($row['compositions'], true) ?? [];

        // Create supplement objects for each supplement in the arrays
        for ($i = 0; $i < count($supplement_ids); $i++) {
            $supplements[] = [
                'supplement_id' => $supplement_ids[$i] ?? '',
                'supplement_name' => $supplement_names[$i] ?? '',
                'type' => $types[$i] ?? '',
                'quantity' => $quantities[$i] ?? '',
                'power' => $powers[$i] ?? '',
                'brand' => $brands[$i] ?? '',
                'dosage' => $dosages[$i] ?? [],
                'link' => $links[$i] ?? '',
                'composition' => $compositions[$i] ?? ''
            ];
        }
    }

    echo json_encode([
        'success' => true,
        'supplements' => $supplements
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($stmt)) {
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);
}
?>
