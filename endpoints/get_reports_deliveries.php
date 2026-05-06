<?php
include("../config/config.php");

/* ================= FILTER CONDITIONS ================= */
$where = [];

// Date range filter
if(!empty($_GET['start_date']) && !empty($_GET['end_date'])){
    $start = $conn->real_escape_string($_GET['start_date']);
    $end = $conn->real_escape_string($_GET['end_date']);
    $where[] = "DATE(delivery_date) BETWEEN '$start' AND '$end'";
}

// Farmer filter
if(!empty($_GET['farmer_id'])) {
    $farmer_id = intval($_GET['farmer_id']);
    $where[] = "farmer_id = $farmer_id";
}

// Grain type filter
if(!empty($_GET['grain_type'])) {
    $grain_type = $conn->real_escape_string($_GET['grain_type']);
    $where[] = "grain_type = '$grain_type'";
}

// Combine WHERE clauses
$where_sql = "";
if(!empty($where)) {
    $where_sql = "WHERE " . implode(" AND ", $where);
}

/* ================= FETCH DELIVERIES ================= */
$sql = "
    SELECT 
        d.id, 
        f.full_name, 
        d.grain_type, 
        d.quantity, 
        d.price_per_kg AS rate, 
        d.total_amount, 
        d.delivery_date
    FROM deliveries d
    LEFT JOIN farmers f ON d.farmer_id = f.id
    $where_sql
    ORDER BY d.delivery_date DESC
";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(["error" => $conn->error]);
    exit();
}

/* ================= RETURN JSON ================= */
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>