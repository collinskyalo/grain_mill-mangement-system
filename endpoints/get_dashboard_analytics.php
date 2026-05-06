<?php
include("../config/config.php");

$response = [];

/* ===== MONTHLY DELIVERIES ===== */

$monthly = [];
$sql = "SELECT DATE_FORMAT(created_at,'%Y-%m') AS month,
        SUM(quantity) AS total
        FROM deliveries
        GROUP BY month
        ORDER BY month ASC";

$result = $conn->query($sql);

if($result){
    while($row = $result->fetch_assoc()){
        $monthly[] = $row;
    }
}

$response["monthly"] = $monthly;


/* ===== TOP FARMERS ===== */

$farmers = [];
$sql2 = "SELECT f.name, SUM(d.quantity) AS total
         FROM deliveries d
         JOIN farmers f ON d.farmer_id = f.id
         GROUP BY d.farmer_id
         ORDER BY total DESC
         LIMIT 5";

$result2 = $conn->query($sql2);

if($result2){
    while($row = $result2->fetch_assoc()){
        $farmers[] = $row;
    }
}

$response["topFarmers"] = $farmers;

header("Content-Type: application/json");
echo json_encode($response);
?>