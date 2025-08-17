<?php 
    $updateid = $_COOKIE['d_update_id'];
    //echo $updateid;
    $_SESSION['update-id'] = $updateid;
    header('Location: ./update-trainee-record.php');
?>