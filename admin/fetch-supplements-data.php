<?php
require_once "./db-creds.php";
session_start();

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

// Fetch supplements data
$query = "SELECT * FROM trainee_supplements_method2 WHERE plan_id = ?";
$stmt = $link->prepare($query);
$stmt->bind_param("i", $planID);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Return the supplements data
    echo json_encode($row);
} else {
    echo json_encode(['error' => 'Supplements not found']);
}

$stmt->close();
$link->close();
?> 