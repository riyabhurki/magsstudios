<?php
require_once "./db-creds.php";
session_start();

// Check admin authentication
if (!isset($_SESSION['admin-login']) || $_SESSION['admin-login'] !== true) {
    echo json_encode(["error" => "Unauthorized access"]);
    exit();
}

// Get supplement ID from request
$supplementId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($supplementId <= 0) {
    echo json_encode(['error' => 'Invalid supplement ID']);
    exit();
}

// Query to get full supplement details - add supplementLink and supplementComposition
$query = "SELECT 
    id, 
    supplementName, 
    supplementQuantity, 
    supplementPower, 
    supplementBrand,
    supplementType,
    supplementLink,
    supplementComposition
    FROM supplements 
    WHERE id = ?";

try {
    $stmt = $link->prepare($query);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $link->error);
    }
    
    $stmt->bind_param("i", $supplementId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $supplement = $result->fetch_assoc();
        
        // Extract numeric part of quantity (e.g., "2 capsules" -> 2)
        preg_match('/(\d+(\.\d+)?)/', $supplement['supplementQuantity'], $quantityMatch);
        $numericQuantity = isset($quantityMatch[1]) ? floatval($quantityMatch[1]) : 1; // Default to 1 if no number found
        
        // Extract numeric part of power (e.g., "500 mg" -> 500)
        preg_match('/(\d+(\.\d+)?)/', $supplement['supplementPower'], $powerMatch);
        $numericPower = isset($powerMatch[1]) ? floatval($powerMatch[1]) : 0;

        // Calculate totalPower (power * quantity)
        $supplement['totalPower'] = $numericPower * $numericQuantity;

        // Send full response including original values
        echo json_encode([
            'id' => $supplement['id'],
            'name' => $supplement['supplementName'],
            'quantity' => $supplement['supplementQuantity'], // Full string e.g., "2 capsules"
            'power' => $supplement['supplementPower'], // Full string e.g., "500 mg"
            'brand' => $supplement['supplementBrand'],
            'type' => $supplement['supplementType'],
            'totalPower' => $supplement['totalPower'], // Computed power per total quantity
            'link' => $supplement['supplementLink'] ?? '', // Include link field
            'composition' => $supplement['supplementComposition'] ?? '' // Include composition field
        ]);
    } else {
        echo json_encode(['error' => 'Supplement not found']);
    }

    $stmt->close();
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}

$link->close();
?>