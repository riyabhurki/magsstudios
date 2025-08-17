<?php 
    $updatefoodid = $_COOKIE['d_update_food_id'];
    //echo $updateid;
    $_SESSION['update-food-id'] = $updatefoodid;
    header('Location: ./update-food-item.php');
?>