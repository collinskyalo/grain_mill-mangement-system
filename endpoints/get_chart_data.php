<?php
include("../config/config.php");

/* ================= FILTER CONDITIONS ================= */
$where = [];

if (!empty($_GET['start_date']) && !empty($_GET['end_date'])) {
    $start = $conn->real_escape_string($_GET['start_date']);
    $end = $conn->real_escape_string($_GET['end_date']);
    $where[] = "DATE(delivery_date) BETWEEN '$start' AND '$end'";
}

if (!empty($_GET['farmer_id'])) {
    $farmer_id = intval($_GET['farmer_id']);
    $where[] = "farmer_id = $farmer_id";
}

if (!empty($_GET['grain_type'])) {
    $grain = $conn->real_escape_string($_GET['grain_type']);
    $where[] = "grain_type = '$grain'";
}

$where_sql = "";
if (!empty($where)) {
    $where_sql = "WHERE " . implode(" AND ", $where);
}
$compare = isset($_GET['compare']);

if ($compare && !empty($_GET['start_date']) && !empty($_GET['end_date'])) {

    $start = new DateTime($_GET['start_date']);
    $end = new DateTime($_GET['end_date']);

    $interval = $start->diff($end)->days;

    // Shift both dates backward
    $start->modify("-$interval days");
    $end->modify("-$interval days");

    $_GET['start_date'] = $start->format("Y-m-d");
    $_GET['end_date'] = $end->format("Y-m-d");
}
/* ================= CHART QUERY ================= */
$sql = "
SELECT 
    DATE(delivery_date) as date,
    SUM(quantity) as total_quantity
FROM deliveries
$where_sql
GROUP BY DATE(delivery_date)
ORDER BY DATE(delivery_date) ASC
";

$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);