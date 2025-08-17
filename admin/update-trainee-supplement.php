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
if (!isset($data['supplementId']) || !isset($data['traineeId']) || !isset($data['newDetails'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing supplement ID, trainee ID, or new details'
    ]);
    exit();
}

$supplementId = $data['supplementId'];
$traineeId = $data['traineeId'];
$newDetails = $data['newDetails']; // Expected to be an associative array with keys: name, type, quantity, power, brand, dosage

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
        dosages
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

    // Flag to track if the supplement was found and updated
    $supplementUpdated = false;

    // Iterate through each row and process the supplement update
    while ($row = $result->fetch_assoc()) {
        // Decode existing JSON arrays
        $supplementIds = json_decode($row['supplement_ids'], true) ?: [];
        $supplementNames = json_decode($row['supplement_names'], true) ?: [];
        $types = json_decode($row['type'], true) ?: [];
        $quantities = json_decode($row['quantities'], true) ?: [];
        $powers = json_decode($row['powers'], true) ?: [];
        $brands = json_decode($row['brands'], true) ?: [];
        $dosages = json_decode($row['dosages'], true) ?: [];

        // Find the index of the supplement to update
        $indexToUpdate = false;
        foreach ($supplementIds as $index => $existingId) {
            if ($existingId === $supplementId) {
                $indexToUpdate = $index;
                break;
            }
        }

        if ($indexToUpdate !== false) {
            // Update the supplement details at the found index
            if (isset($newDetails['name'])) {
                $supplementNames[$indexToUpdate] = $newDetails['name'];
            }
            if (isset($newDetails['type'])) {
                $types[$indexToUpdate] = $newDetails['type'];
            }
            if (isset($newDetails['quantity'])) {
                $quantities[$indexToUpdate] = $newDetails['quantity'];
            }
            if (isset($newDetails['power'])) {
                $powers[$indexToUpdate] = $newDetails['power'];
            }
            if (isset($newDetails['brand'])) {
                $brands[$indexToUpdate] = $newDetails['brand'];
            }
            if (isset($newDetails['dosage'])) {
                $dosages[$indexToUpdate] = $newDetails['dosage'];
            }

            // Prepare update query to save changes back to the database
            $updateQuery = "UPDATE trainee_supplements SET 
                supplement_names = ?, 
                type = ?, 
                quantities = ?, 
                powers = ?, 
                brands = ?, 
                dosages = ?
                WHERE id = ?";  // Update only this specific row using its unique ID

            $updateStmt = $link->prepare($updateQuery);
            $updateStmt->bind_param(
                "ssssssi",
                json_encode($supplementNames),
                json_encode($types),
                json_encode($quantities),
                json_encode($powers),
                json_encode($brands),
                json_encode($dosages),
                $row['id']  // Use the unique row ID for updating only this row
            );

            if ($updateStmt->execute()) {
                $supplementUpdated = true;  // Set the flag to indicate success
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update database: ' . $link->error
                ]);
                exit();
            }

            // Close statement for this row update
            $updateStmt->close();
        }
    }

    // After processing all rows, send the final response
    if ($supplementUpdated) {
        echo json_encode([
            'success' => true,
            'message' => 'Supplement updated successfully',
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
