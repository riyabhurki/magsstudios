<?php
include './db-creds.php'; // Use a separate file for DB connection

$traineeID = $_GET['traineeID'];

$query = "SELECT * FROM trainee WHERE traineeID = ?";
$stmt = $link->prepare($query);
$stmt->bind_param("i", $traineeID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode($result->fetch_assoc());
} else {
    echo json_encode(["error" => "Trainee not found"]);
}

$link->close();
?>
