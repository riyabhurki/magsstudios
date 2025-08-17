<?php
require_once "./db-creds.php";
session_start();

// Check if admin is logged in
if ($_SESSION['admin-login'] != true) {
    header("Location: ./login.php");
    exit;
}

// Get plan ID and source table from cookies
$planID = isset($_COOKIE['d_delete_plan_id']) ? intval($_COOKIE['d_delete_plan_id']) : 0;
$sourceTable = isset($_COOKIE['d_delete_plan_source']) ? $_COOKIE['d_delete_plan_source'] : '';

// Allow only specific table names to prevent SQL injection
$allowedTables = ['diet_plans', 'diet_plans_method2'];

if ($planID > 0 && in_array($sourceTable, $allowedTables)) {
    // Delete from dependent table first
    if ($sourceTable === 'diet_plans') {
        $childStmt = $link->prepare("DELETE FROM trainee_supplements WHERE plan_id = ?");
    } elseif ($sourceTable === 'diet_plans_method2') {
        $childStmt = $link->prepare("DELETE FROM trainee_supplements_method2 WHERE plan_id = ?");
    }

    if (isset($childStmt)) {
        $childStmt->bind_param("i", $planID);
        $childStmt->execute();
        $childStmt->close();
    }

    // Now delete from the main Nutrition Plan table
    $stmt = $link->prepare("DELETE FROM `$sourceTable` WHERE planID = ?");
    $stmt->bind_param("i", $planID);

    if ($stmt->execute()) {
        $_SESSION['msg'] = "Nutrition Plan deleted successfully.";
    } else {
        $_SESSION['msg'] = "Failed to delete Nutrition Plan.";
    }

    $stmt->close();
} else {
    $_SESSION['msg'] = "Invalid request.";
}

header("Location: ./view-reports.php");
exit;
?>
