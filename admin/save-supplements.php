<?php
include './db-creds.php';
session_start();

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(["success" => false, "message" => "Unauthorized access"]);
    exit();
}

// Validate required POST data
if (!isset($_POST['supplements'], $_POST['trainee_id'], $_POST['form_id'])) {
    echo json_encode(["success" => false, "message" => "Missing required data"]);
    exit();
}

$traineeID = intval($_POST['trainee_id']);
$supplements = json_decode($_POST['supplements'], true);
$formId = $_POST['form_id'];

if (!is_array($supplements)) {
    echo json_encode(["success" => false, "message" => "Invalid supplements data format"]);
    exit();
}

// Get latest Nutrition Plan ID for the trainee
$dietPlanStmt = $link->prepare("SELECT planID FROM diet_plans WHERE traineeID = ? ORDER BY planID DESC LIMIT 1");
$dietPlanStmt->bind_param("i", $traineeID);
$dietPlanStmt->execute();
$dietPlanResult = $dietPlanStmt->get_result();

if ($dietPlanResult->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "No Nutrition Plan found for this trainee"]);
    exit();
}
$planID = $dietPlanResult->fetch_assoc()['planID'];

// Get trainee name
$traineeStmt = $link->prepare("SELECT traineeName FROM trainee WHERE traineeID = ?");
$traineeStmt->bind_param("i", $traineeID);
$traineeStmt->execute();
$traineeResult = $traineeStmt->get_result();

if ($traineeResult->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "Trainee not found"]);
    exit();
}
$traineeName = $traineeResult->fetch_assoc()['traineeName'];

// Prepare supplement data
$fields = ['supplement_id', 'supplement_name', 'type', 'quantity', 'power', 'brand', 'dosage', 'link', 'composition'];
$data = array_fill_keys($fields, []);

foreach ($supplements as $supplement) {
    foreach ($fields as $field) {
        $value = $supplement[$field] ?? '';
        if ($field === 'dosage') {
            $data[$field][] = is_array($value) ? $value : [];
        } else {
            $data[$field][] = $value;
        }
    }
}

// Encode to JSON
$jsonData = array_map('json_encode', $data);
$currentDate = date("Y-m-d");

// Ensure required table and columns exist (can be moved to a setup script)
$checkTable = "SHOW TABLES LIKE 'trainee_supplements'";
if ($link->query($checkTable)->num_rows == 0) {
    $createTable = "CREATE TABLE trainee_supplements (
        id INT AUTO_INCREMENT PRIMARY KEY,
        plan_id INT,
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
        FOREIGN KEY (trainee_id) REFERENCES trainee(traineeID)
    )";
    if (!$link->query($createTable)) {
        echo json_encode(["success" => false, "message" => "Table creation failed: " . $link->error]);
        exit();
    }
} else {
    // Ensure necessary columns exist
    $requiredColumns = ['links', 'compositions', 'form_id', 'plan_id'];
    foreach ($requiredColumns as $column) {
        $result = $link->query("SHOW COLUMNS FROM trainee_supplements LIKE '$column'");
        if ($result->num_rows === 0) {
            $type = ($column === 'form_id') ? "VARCHAR(100)" : ($column === 'plan_id' ? "INT" : "JSON");
            $after = ($column === 'form_id') ? 'compositions' : ($column === 'compositions' ? 'links' : 'dosages');
            $link->query("ALTER TABLE trainee_supplements ADD COLUMN $column $type AFTER $after");
        }
    }
}

// Insert supplements data
$insertSql = "INSERT INTO trainee_supplements (
    plan_id, trainee_id, trainee_name, supplement_ids, supplement_names, type,
    quantities, powers, brands, dosages, links, compositions, form_id, prescription_date
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$insertStmt = $link->prepare($insertSql);
$insertStmt->bind_param(
    "iissssssssssss",
    $planID, $traineeID, $traineeName,
    $jsonData['supplement_id'], $jsonData['supplement_name'], $jsonData['type'],
    $jsonData['quantity'], $jsonData['power'], $jsonData['brand'],
    $jsonData['dosage'], $jsonData['link'], $jsonData['composition'],
    $formId, $currentDate
);

if ($insertStmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Supplements saved successfully",
        "supplement_id" => $link->insert_id,
        "plan_id" => $planID
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Insert failed: " . $insertStmt->error
    ]);
}

$link->close();
?>
