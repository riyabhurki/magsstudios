<?php
include './db-creds.php';
session_start();

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(["success" => false, "message" => "Unauthorized access"]);
    exit();
}

// Check required POST data
if (!isset($_POST['supplements'], $_POST['trainee_id'], $_POST['form_id'])) {
    echo json_encode(["success" => false, "message" => "Missing required data"]);
    exit();
}

// Extract and validate data
$traineeID = intval($_POST['trainee_id']);
$supplements = json_decode($_POST['supplements'], true);
$formId = $_POST['form_id'];

if (!$supplements || !is_array($supplements)) {
    echo json_encode(["success" => false, "message" => "Invalid supplements data format"]);
    exit();
}

// Get the latest Nutrition Plan ID for this trainee (to link supplements to Nutrition Plan)
$dietPlanQuery = "SELECT planID FROM diet_plans_method2 WHERE traineeID = ? ORDER BY createdAt DESC LIMIT 1";
$dietPlanStmt = $link->prepare($dietPlanQuery);
$dietPlanStmt->bind_param("i", $traineeID);
$dietPlanStmt->execute();
$dietPlanResult = $dietPlanStmt->get_result();

if ($dietPlanResult->num_rows == 0) {
    echo json_encode(["success" => false, "message" => "No Nutrition Plan found for this trainee"]);
    exit();
}

$dietPlanData = $dietPlanResult->fetch_assoc();
$planID = $dietPlanData['planID'];

// Check if table exists, create if not
$checkTable = "SHOW TABLES LIKE 'trainee_supplements_method2'";
$tableExists = $link->query($checkTable);

if ($tableExists->num_rows == 0) {
    // Create the trainee_supplements_method2 table with all fields including plan_id
    $createTable = "CREATE TABLE trainee_supplements_method2 (
        id INT AUTO_INCREMENT PRIMARY KEY,
        plan_id INT NOT NULL,
        trainee_id INT NOT NULL,
        trainee_name VARCHAR(255) NOT NULL,
        supplement_ids JSON NOT NULL,
        supplement_names JSON NOT NULL,
        type JSON NOT NULL,
        quantities JSON NOT NULL,
        powers JSON,
        brands JSON,
        dosages JSON NOT NULL,
        links JSON,
        compositions JSON,
        form_id VARCHAR(100),
        prescription_date DATE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (trainee_id) REFERENCES trainee(traineeID),
        FOREIGN KEY (plan_id) REFERENCES diet_plans_method2(planID)
    )";
    
    if (!$link->query($createTable)) {
        echo json_encode(["success" => false, "message" => "Failed to create trainee_supplements_method2 table: " . $link->error]);
        exit();
    }
}

// Get trainee information
$traineeQuery = "SELECT traineeName FROM trainee WHERE traineeID = ?";
$traineeStmt = $link->prepare($traineeQuery);
$traineeStmt->bind_param("i", $traineeID);
$traineeStmt->execute();
$traineeResult = $traineeStmt->get_result();

if ($traineeResult->num_rows == 0) {
    echo json_encode(["success" => false, "message" => "Trainee not found"]);
    exit();
}

$traineeData = $traineeResult->fetch_assoc();
$traineeName = $traineeData['traineeName'];

// Prepare arrays for supplement information
$supplementIds = [];
$supplementNames = [];
$type = [];
$quantities = [];
$powers = [];
$brands = [];
$dosages = [];
$links = [];
$compositions = [];

foreach ($supplements as $supplement) {
    $supplementIds[] = $supplement['supplement_id'];
    $supplementNames[] = $supplement['supplement_name'];
    $type[] = $supplement['type'] ?? '';
    $quantities[] = $supplement['quantity'];
    $powers[] = $supplement['power'] ?? '';
    $brands[] = $supplement['brand'] ?? '';
    $dosages[] = is_array($supplement['dosage']) ? $supplement['dosage'] : [];
    $links[] = $supplement['link'] ?? '';
    $compositions[] = $supplement['composition'] ?? '';
}

// Convert arrays to JSON
$supplementIdsJson = json_encode($supplementIds);
$supplementNamesJson = json_encode($supplementNames);
$typeJson = json_encode($type);
$quantitiesJson = json_encode($quantities);
$powersJson = json_encode($powers);
$brandsJson = json_encode($brands);
$dosagesJson = json_encode($dosages);
$linksJson = json_encode($links);
$compositionsJson = json_encode($compositions);
$currentDate = date("Y-m-d");

// Insert data
$insertSql = "INSERT INTO trainee_supplements_method2 (
    plan_id, trainee_id, trainee_name, supplement_ids, supplement_names, type,
    quantities, powers, brands, dosages, links, compositions, form_id, prescription_date
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$insertStmt = $link->prepare($insertSql);
if (!$insertStmt) {
    echo json_encode([
        "success" => false,
        "message" => "Failed to prepare statement: " . $link->error
    ]);
    exit();
}

$insertStmt->bind_param(
    "iissssssssssss",
    $planID, $traineeID, $traineeName, $supplementIdsJson, $supplementNamesJson, $typeJson,
    $quantitiesJson, $powersJson, $brandsJson, $dosagesJson,
    $linksJson, $compositionsJson, $formId, $currentDate
);

if (!$insertStmt->execute()) {
    echo json_encode([
        "success" => false,
        "message" => "Failed to save supplements: " . $insertStmt->error,
        "debug_info" => [
            "plan_id" => $planID,
            "trainee_id" => $traineeID,
            "trainee_name" => $traineeName,
            "supplement_count" => count($supplements),
            "sql_error" => $insertStmt->error,
            "sql_errno" => $insertStmt->errno
        ]
    ]);
} else {
    $supplementPlanId = $link->insert_id;
    echo json_encode([
        "success" => true,
        "message" => "Supplements saved successfully",
        "supplement_id" => $supplementPlanId,
        "plan_id" => $planID
    ]);
}

$insertStmt->close();
$link->close();
?>