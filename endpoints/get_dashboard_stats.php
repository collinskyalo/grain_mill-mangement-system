<?php
include("../config/config.php");

$data = [
    "farmers" => 0,
    "deliveries" => 0,
    "payments" => 0,
    "revenue" => 0
];

$q1 = $conn->query("SELECT COUNT(*) AS total FROM farmers");
if($q1){
    $data["farmers"] = $q1->fetch_assoc()['total'];
}

$q2 = $conn->query("SELECT COUNT(*) AS total FROM deliveries");
if($q2){
    $data["deliveries"] = $q2->fetch_assoc()['total'];
}

$q3 = $conn->query("SELECT COUNT(*) AS total FROM payments");
if($q3){
    $data["payments"] = $q3->fetch_assoc()['total'];
}

$q4 = $conn->query("SELECT SUM(total_payment) AS total FROM deliveries");
if($q4){
    $data["revenue"] = $q4->fetch_assoc()['total'] ?? 0;
}

header("Content-Type: application/json");
echo json_encode($data);
?>