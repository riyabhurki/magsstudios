<?php
include './db-creds.php';

$query = "SELECT foodItemID, foodName, foodProtein, foodFat, foodCarbs, foodQuantity, foodLink FROM food_items ORDER BY foodName ASC";
$result = $link->query($query);

$foodItems = [];
while ($row = $result->fetch_assoc()) {
    $foodItems[] = $row;
}

echo json_encode($foodItems);

$link->close();
?>