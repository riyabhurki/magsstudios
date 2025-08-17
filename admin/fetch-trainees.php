<?php
require_once "./db-creds.php";
session_start();

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(["error" => "Unauthorized access"]);
    exit();
}

// Query to get all trainees
$query = "SELECT traineeID, traineeName FROM trainee ORDER BY traineeName";
$result = $link->query($query);

$trainees = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $trainees[] = $row;
    }
}

// Return as JSON
echo json_encode($trainees);
$link->close();
?>