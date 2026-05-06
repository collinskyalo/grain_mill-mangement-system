<?php
include("../config/config.php");

$paid = $conn->query("SELECT COUNT(*) as total FROM deliveries WHERE payment_status='Paid'")->fetch_assoc();
$pending = $conn->query("SELECT COUNT(*) as total FROM deliveries WHERE payment_status='Pending'")->fetch_assoc();

echo json_encode([
    'paid' => $paid['total'] ?? 0,
    'pending' => $pending['total'] ?? 0
]);
?>