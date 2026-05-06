<?php
include("../config/config.php");

$input = json_decode(file_get_contents('php://input'), true);

$farmer = trim($input['farmerName'] ?? '');
$grain = trim($input['grainType'] ?? '');
$quantity = floatval($input['quantity'] ?? 0);
$price = floatval($input['pricePerKg'] ?? 0);

if (!$farmer || !$grain || !$quantity || !$price) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

$total = $quantity * $price;
$id = 'DLV-' . rand(10000, 99999);

$stmt = $conn->prepare("INSERT INTO deliveries (id, farmer_name, grain_type, quantity, price_per_kg, total_payment) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssddd", $id, $farmer, $grain, $quantity, $price, $total);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'id' => $id]);
} else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
}
?>