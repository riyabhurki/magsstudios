<?php 
require_once './db-creds.php';
session_start();

// Check if user is logged in (owner or admin)
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    echo "<script>alert('Access denied. Please log in.'); window.location.href = './login.php';</script>";
    exit;
}

$deleteID = $_COOKIE['d_delete_id'] ?? null;

if (!$deleteID) {
    echo "<script>alert('Error: No ID provided.'); window.history.back();</script>";
    exit;
}

// Escape ID
$deleteID = mysqli_real_escape_string($link, $deleteID);

// Delete from child tables first (if any related tables exist)
// Note: Add any child table deletion queries here if your studio has related tables
// For example:
// $queries = [
//     "DELETE FROM studio_equipment WHERE studioID = '$deleteID'",
//     "DELETE FROM studio_bookings WHERE studioID = '$deleteID'",
//     "DELETE FROM studio_trainers WHERE studioID = '$deleteID'"
// ];

// If you have child tables, uncomment and modify the following block:
/*
foreach ($queries as $query) {
    if (!mysqli_query($link, $query)) {
        echo "<script>alert('Error deleting related data: " . mysqli_error($link) . "'); window.history.back();</script>";
        exit;
    }
}
*/

// Delete from main studio table
// Adjust the table name and column name according to your database schema
$deleteStudioQuery = "DELETE FROM studio WHERE studioID = '$deleteID'";

if (mysqli_query($link, $deleteStudioQuery)) {
    echo '<script>
            alert("Studio record deleted successfully!");
            window.location.replace("./view-all-studios.php");
          </script>';
} else {
    echo "<script>alert('Error deleting studio: " . mysqli_error($link) . "'); window.history.back();</script>";
}
?>