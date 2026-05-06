<?php
include("../config/config.php");

header('Content-Type: application/json');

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
    $grain_type = $conn->real_escape_string($_GET['grain_type']);
    $where[] = "grain_type = '$grain_type'";
}

/* BUILD WHERE CLAUSE */
$where_sql = "";
if (!empty($where)) {
    $where_sql = "WHERE " . implode(" AND ", $where);
}

/* ================= TOTAL FARMERS ================= */
$res1 = $conn->query("SELECT COUNT(*) AS total FROM farmers");
$total_farmers = $res1->fetch_assoc()['total'] ?? 0;

/* ================= TOTAL DELIVERIES ================= */
$res2 = $conn->query("SELECT COUNT(*) AS total FROM deliveries $where_sql");
$total_deliveries = $res2->fetch_assoc()['total'] ?? 0;

/* ================= TOTAL GRAIN ================= */
$res3 = $conn->query("SELECT SUM(quantity) AS total FROM deliveries $where_sql");
$total_grain = $res3->fetch_assoc()['total'] ?? 0;

/* ================= TOTAL PAYMENTS (FIXED WITH FILTER) ================= */
$res4 = $conn->query("
    SELECT SUM(p.amount) AS total 
    FROM payments p
    LEFT JOIN deliveries d ON p.delivery_id = d.id
    $where_sql
");
$total_payments = $res4->fetch_assoc()['total'] ?? 0;

/* ================= TOTAL PROFIT ================= */
$res5 = $conn->query("SELECT SUM(profit) AS total FROM deliveries $where_sql");
$total_profit = $res5->fetch_assoc()['total'] ?? 0;

/* ================= DAILY / WEEKLY / MONTHLY ================= */

/* DAILY */
$daily = $conn->query("
    SELECT 
        SUM(quantity) AS qty, 
        SUM(total_amount) AS amount
    FROM deliveries
    WHERE DATE(delivery_date) = CURDATE()
")->fetch_assoc();

/* WEEKLY */
$weekly = $conn->query("
    SELECT 
        SUM(quantity) AS qty, 
        SUM(total_amount) AS amount
    FROM deliveries
    WHERE YEARWEEK(delivery_date,1) = YEARWEEK(CURDATE(),1)
")->fetch_assoc();

/* MONTHLY */
$monthly = $conn->query("
    SELECT 
        SUM(quantity) AS qty, 
        SUM(total_amount) AS amount
    FROM deliveries
    WHERE MONTH(delivery_date) = MONTH(CURDATE()) 
    AND YEAR(delivery_date) = YEAR(CURDATE())
")->fetch_assoc();

/* ================= JSON OUTPUT ================= */
echo json_encode([
    'farmers' => $total_farmers,
    'deliveries' => $total_deliveries,
    'grain' => $total_grain,
    'payments' => $total_payments,
    'profit' => $total_profit,

    'daily_qty' => $daily['qty'] ?? 0,
    'daily_amount' => $daily['amount'] ?? 0,

    'weekly_qty' => $weekly['qty'] ?? 0,
    'weekly_amount' => $weekly['amount'] ?? 0,

    'monthly_qty' => $monthly['qty'] ?? 0,
    'monthly_amount' => $monthly['amount'] ?? 0
]);
?>