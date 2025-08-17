<?php 
require_once './db-creds.php';
session_start();

$deleteID = $_COOKIE['d_delete_id'] ?? null;

if (!$deleteID) {
    echo "<script>alert('Error: No ID provided.'); window.history.back();</script>";
    exit;
}

// Escape ID
$deleteID = mysqli_real_escape_string($link, $deleteID);

// Delete from child tables (order matters)
$queries = [
    "DELETE FROM diet_plans WHERE traineeID = '$deleteID'",
    "DELETE FROM diet_plans_method2 WHERE traineeID = '$deleteID'",
    "DELETE FROM trainee_supplements WHERE trainee_id = '$deleteID'",
    "DELETE FROM trainee_supplements_method2 WHERE trainee_id = '$deleteID'"
];

// Execute all deletes from child tables
foreach ($queries as $query) {
    if (!mysqli_query($link, $query)) {
        echo "<script>alert('Error deleting related data: " . mysqli_error($link) . "'); window.history.back();</script>";
        exit;
    }
}

// Delete from main table
$deleteTraineeQuery = "DELETE FROM trainee WHERE traineeID = '$deleteID'";
if (mysqli_query($link, $deleteTraineeQuery)) {
    echo '<script>
            alert("Trainee and related records deleted successfully!");
            window.location.replace("./view-all-trainee-records.php");
          </script>';
} else {
    echo "<script>alert('Error deleting trainee: " . mysqli_error($link) . "'); window.history.back();</script>";
}
?>
