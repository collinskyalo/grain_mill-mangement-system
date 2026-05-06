<?php
include("../config/config.php");

$where = [];

if (!empty($_GET['start_date']) && !empty($_GET['end_date'])) {
    $where[] = "DATE(delivery_date) BETWEEN '{$_GET['start_date']}' AND '{$_GET['end_date']}'";
}

$where_sql = $where ? "WHERE " . implode(" AND ", $where) : "";

$res = $conn->query("
    SELECT 
        DATE(delivery_date) as date,
        SUM(profit) as profit
    FROM deliveries
    $where_sql
    GROUP BY DATE(delivery_date)
    ORDER BY date ASC
");

$data = [];

while($row = $res->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);