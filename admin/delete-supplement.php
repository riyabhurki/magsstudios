<?php
require_once "./db-creds.php";
session_start();

if ($_SESSION['admin-login'] != true) {
    header("Location: ./login.php");
    exit();
}

// Get supplement ID from cookie or direct GET parameter
$supplement_id = 0;
if (isset($_COOKIE['d_delete_supplement_id'])) {
    $supplement_id = intval($_COOKIE['d_delete_supplement_id']);
} elseif (isset($_GET['id'])) {
    $supplement_id = intval($_GET['id']);
}

// If no ID is set, redirect to all supplements
if ($supplement_id <= 0) {
    header("Location: ./view-all-supplements.php");
    exit();
}

// Delete the supplement
$sql = "DELETE FROM supplements WHERE id = $supplement_id";
if (mysqli_query($link, $sql)) {
    // Clear the cookie
    setcookie('d_delete_supplement_id', '', time() - 3600, '/');
    
    echo '<script>
        alert("Supplement deleted successfully!");
        window.location.href = "view-all-supplements.php";
    </script>';
} else {
    echo '<script>
        alert("Error deleting supplement: ' . mysqli_error($link) . '");
        window.location.href = "view-all-supplements.php";
    </script>';
}
?>