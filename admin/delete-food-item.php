<?php
require_once './db-creds.php';
session_start();

$deleteid = isset($_COOKIE['d_delete_id']) ? $_COOKIE['d_delete_id'] : null;
$deleteid2 = $_COOKIE['d_delete_id'];
$sql = "DELETE FROM food_items WHERE foodItemID=$deleteid2";
if (mysqli_query($link, $sql)) {
    echo '<script>
                alert("Record Deleted Successfully !");
                window.location.replace("./view-all-food-items.php");
              </script>';
} else {
    echo "<script>alert('Error: " . mysqli_error($link) . "'); window.history.back();</script>";
}
?>