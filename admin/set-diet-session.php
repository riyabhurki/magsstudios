<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['diet_plan_id'] = $_POST['planId'];
    $_SESSION['diet_trainee_id'] = $_POST['traineeId'];
    $_SESSION['diet_plan_method'] = $_POST['method'];

    // Redirect based on method
    if ($_POST['method'] === 'Method 1') {
        echo './update-calculation-1.php';
    } elseif ($_POST['method'] === 'Method 2') {
        echo './update-calculation-2.php';
    } else {
        echo 'error';
    }
}
?>
