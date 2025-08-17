<?php
require_once "./db-creds.php";
session_start();

$id = $_GET['id'];
mysqli_query($link, "DELETE FROM users WHERE id = '$id' AND role='owner'");
header("Location: view-owners.php");
exit();
