<?php
include("../config/config.php");

$input = json_decode(file_get_contents('php://input'), true);

$farmer = trim($input['farmerName'] ?? '');
$deliveryId = trim($input['deliveryId'] ?? '');
$amount = floatval($input['amount'] ?? 0);
$paymentDate = $input['paymentDate'] ?? '';

if (!$farmer || !$deliveryId || !$amount || !$paymentDate) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

$id = 'PAY-' . rand(10000, 99999);

$stmt = $conn->prepare("INSERT INTO payments (id, farmer_name, delivery_id, amount, payment_date) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssds", $id, $farmer, $deliveryId, $amount, $paymentDate);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'id' => $id]);
} else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
}
?>