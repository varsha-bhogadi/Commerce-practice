<?php
global $conn;
header("Content-Type: application/json");
require_once "../db.php";

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

// Check minimum 3 characters
if (strlen($query) < 3) {
    echo json_encode(["success" => false, "message" => "Type at least 3 characters"]);
    exit;
}

// Block % and _ characters
if (strpos($query, '%') !== false || strpos($query, '_') !== false) {
    echo json_encode(["success" => false, "message" => "Invalid characters! Avoid % or _"]);
    exit;
}

// Clean input
$clean_query = preg_replace('/[^\p{L}\p{N}\s\-\.\']/u', '', $query);
$search_term = '%' . $conn->real_escape_string($clean_query) . '%';

// Search in database
//$sql = "SELECT id, sku, name, category, price FROM products WHERE name LIKE ? OR sku LIKE ? ORDER BY name LIMIT 10";
$sql = "SELECT id, sku, name, category, price FROM products WHERE name LIKE ? OR sku LIKE ? OR category LIKE ? ORDER BY name LIMIT 10";
$stmt = $conn->prepare($sql);
//$stmt->bind_param("ss", $search_term, $search_term);
$stmt->bind_param("sss", $search_term, $search_term, $search_term);
$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode(["success" => true, "count" => count($products), "data" => $products]);
$stmt->close();
$conn->close();