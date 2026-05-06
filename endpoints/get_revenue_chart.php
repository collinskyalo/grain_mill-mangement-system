<?php
include("../config/config.php");

$data = [];

$sql = "SELECT DATE(created_at) as day, SUM(total_payment) as revenue
        FROM deliveries
        GROUP BY DATE(created_at)
        ORDER BY DATE(created_at) ASC";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

header("Content-Type: application/json");
echo json_encode($data);
?>