<?php
require_once "./db-creds.php";
session_start();

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(["error" => "Unauthorized access"]);
    exit();
}

// Query to get all supplements
$query = "SELECT id, supplementName FROM supplements ORDER BY supplementName";
$result = $link->query($query);

$supplements = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $supplements[] = $row;
    }
}

// Return as JSON
echo json_encode($supplements);
$link->close();
?>