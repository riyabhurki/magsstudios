<?php
// Include database credentials
require_once "./db-creds.php";

// Set header to indicate JSON response
header('Content-Type: application/json');

// Start session
session_start();

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(['error' => 'Unauthorized access']);
    exit();
}

// Check if trainee ID is provided
if (!isset($_GET['traineeID']) || empty($_GET['traineeID'])) {
    echo json_encode(['error' => 'Trainee ID is required']);
    exit();
}

$traineeID = intval($_GET['traineeID']);

try {
    // Check if database connection is successful
    if (mysqli_connect_errno()) {
        throw new Exception("Database connection failed: " . mysqli_connect_error());
    }

    // Fetch trainee data from database
    $sql = "SELECT * FROM trainee WHERE traineeID = ?";
    $stmt = mysqli_prepare($link, $sql);
    
    if (!$stmt) {
        throw new Exception("Failed to prepare statement: " . mysqli_error($link));
    }
    
    mysqli_stmt_bind_param($stmt, "i", $traineeID);
    
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Failed to execute statement: " . mysqli_stmt_error($stmt));
    }
    
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        // Direct output of mysqli_fetch_assoc can have encoding issues
        // Convert to array first, then encode as JSON
        $trainee = mysqli_fetch_assoc($result);
        // Make sure we get a valid JSON string
        $json = json_encode($trainee);
        
        // Check for JSON encoding errors
        if ($json === false) {
            throw new Exception("JSON encoding failed: " . json_last_error_msg());
        }
        
        echo $json;
    } else {
        echo json_encode(['error' => 'Trainee not found']);
    }

    mysqli_stmt_close($stmt);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>