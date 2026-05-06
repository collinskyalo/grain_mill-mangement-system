<?php
include("../config/config.php");

$where = [];

if (!empty($_GET['start_date']) && !empty($_GET['end_date'])) {
    $where[] = "DATE(delivery_date) BETWEEN '{$_GET['start_date']}' AND '{$_GET['end_date']}'";
}

$where_sql = $where ? "WHERE " . implode(" AND ", $where) : "";

$paid = $conn->query("
    SELECT COUNT(*) as total 
    FROM deliveries 
    $where_sql AND payment_status='Paid'
")->fetch_assoc()['total'] ?? 0;

$pending = $conn->query("
    SELECT COUNT(*) as total 
    FROM deliveries 
    $where_sql AND payment_status='Pending'
")->fetch_assoc()['total'] ?? 0;

echo json_encode([
    "paid" => $paid,
    "pending" => $pending
]);