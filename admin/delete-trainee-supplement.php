<?php
header('Content-Type: application/json');

// Include your database connection
require_once "./db-creds.php";
session_start();

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(["success" => false, "message" => "Unauthorized access"]);
    exit();
}

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit();
}

// Get the raw POST data
$data = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($data['supplementId']) || !isset($data['traineeId'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing supplement ID or trainee ID'
    ]);
    exit();
}

$supplementId = $data['supplementId'];
$traineeId = $data['traineeId'];

try {
    // Fetch all rows for the given trainee ID
    $fetchQuery = "SELECT
        id,
        supplement_ids,
        supplement_names,
        type,
        quantities,
        powers,
        brands,
        dosages,
        links,
        compositions
    FROM trainee_supplements
    WHERE trainee_id = ?";

    $fetchStmt = $link->prepare($fetchQuery);
    $fetchStmt->bind_param("i", $traineeId);
    $fetchStmt->execute();
    $result = $fetchStmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'No supplements found for this trainee'
        ]);
        exit();
    }

    $supplementFoundAndDeleted = false;  // Flag to track if the supplement was found and deleted

    // Iterate through each row and process the supplement deletion
    while ($row = $result->fetch_assoc()) {
        // Decode existing JSON arrays
        $supplementIds = json_decode($row['supplement_ids'], true) ?: [];
        $supplementNames = json_decode($row['supplement_names'], true) ?: [];
        $types = json_decode($row['type'], true) ?: [];
        $quantities = json_decode($row['quantities'], true) ?: [];
        $powers = json_decode($row['powers'], true) ?: [];
        $brands = json_decode($row['brands'], true) ?: [];
        $dosages = json_decode($row['dosages'], true) ?: [];
        $links = json_decode($row['links'], true) ?: [];
        $compositions = json_decode($row['compositions'], true) ?: [];

        // Find the index of the supplement to remove
        $indexToRemove = false;
        foreach ($supplementIds as $index => $existingId) {
            if ($existingId === $supplementId) {
                $indexToRemove = $index;
                break;
            }
        }

        if ($indexToRemove !== false) {
            // Remove the supplement at the found index from all arrays
            array_splice($supplementIds, $indexToRemove, 1);
            array_splice($supplementNames, $indexToRemove, 1);
            array_splice($types, $indexToRemove, 1);
            array_splice($quantities, $indexToRemove, 1);
            array_splice($powers, $indexToRemove, 1);
            array_splice($brands, $indexToRemove, 1);
            array_splice($dosages, $indexToRemove, 1);
            array_splice($links, $indexToRemove, 1);
            array_splice($compositions, $indexToRemove, 1);
            
            // Check if arrays are now empty
            if (empty($supplementIds)) {
                // Delete the entire row if no supplements are left
                $deleteQuery = "DELETE FROM trainee_supplements WHERE id = ?";
                $deleteStmt = $link->prepare($deleteQuery);
                $deleteStmt->bind_param("i", $row['id']);
                
                if ($deleteStmt->execute()) {
                    $supplementFoundAndDeleted = true;
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Failed to delete row: ' . $link->error
                    ]);
                    exit();
                }
                
                $deleteStmt->close();
            } else {
                // Update the row with the remaining supplements
                $updateQuery = "UPDATE trainee_supplements SET 
                    supplement_ids = ?, 
                    supplement_names = ?, 
                    type = ?, 
                    quantities = ?, 
                    powers = ?, 
                    brands = ?, 
                    dosages = ?,
                    links = ?,
                    compositions = ?
                    WHERE id = ?";

                $updateStmt = $link->prepare($updateQuery);
                $updateStmt->bind_param(
                    "sssssssssi",
                    json_encode($supplementIds),
                    json_encode($supplementNames),
                    json_encode($types),
                    json_encode($quantities),
                    json_encode($powers),
                    json_encode($brands),
                    json_encode($dosages),
                    json_encode($links),
                    json_encode($compositions),
                    $row['id']
                );

                if ($updateStmt->execute()) {
                    $supplementFoundAndDeleted = true;
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Failed to update database: ' . $link->error
                    ]);
                    exit();
                }

                $updateStmt->close();
            }
        }
    }

    // After processing all rows, send the final response
    if ($supplementFoundAndDeleted) {
        echo json_encode([
            'success' => true,
            'message' => 'Supplement deleted successfully',
            'supplementId' => $supplementId
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Specific supplement not found in any rows for this trainee',
            'supplementId' => $supplementId
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred: ' . $e->getMessage()
    ]);
}

$link->close();
exit();
?>