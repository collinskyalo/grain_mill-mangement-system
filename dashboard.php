<?php
session_start();
include("config/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
/* TOTAL REVENUE */
$revenue_query = "SELECT SUM(amount) AS total_revenue FROM payments";
$revenue_result = $conn->query($revenue_query);

if (!$revenue_result) {
    die("Revenue Query Error: " . $conn->error);
}

$revenue_data = $revenue_result->fetch_assoc();
$total_revenue = $revenue_data['total_revenue'] ?? 0;
?>

<?php
/* ===== SAFE DASHBOARD QUERIES ===== */

$totalFarmers = 0;
$result1 = $conn->query("SELECT COUNT(*) AS total FROM farmers");
if ($result1) {
  $row = $result1->fetch_assoc();
  $totalFarmers = $row['total'];
}

$totalDeliveries = 0;
$result2 = $conn->query("SELECT COUNT(*) AS total FROM deliveries");
if ($result2) {
  $row = $result2->fetch_assoc();
  $totalDeliveries = $row['total'];
}

$totalPayments = 0;
$result3 = $conn->query("SELECT COUNT(*) AS total FROM payments");
if ($result3) {
  $row = $result3->fetch_assoc();
  $totalPayments = $row['total'];
}

$totalRevenue = 0;
$result4 = $conn->query("SELECT SUM(total_payment) AS total FROM deliveries");
if ($result4) {
  $row = $result4->fetch_assoc();
  $totalRevenue = $row['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Dashboard — Grain Mill Management System</title>
<link rel="stylesheet" href="/grain_system/assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="dashboard-body">

<div class="dashboard-layout">

<!-- ===================== SIDEBAR ===================== -->
<aside class="sidebar">

<div class="sidebar-brand">

<div class="sidebar-logo-mark">

<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M12 2C12 2 6 7 6 13a6 6 0 0012 0c0-6-6-11-6-11z"/>
<path d="M12 13v9M9 16l3-3 3 3M8 10l4 3 4-3"
stroke="#fff" stroke-width="1.5" fill="none" stroke-linecap="round"/>
</svg>

</div>

<div class="sidebar-brand-text">
<span class="sidebar-name">GrainMill Pro</span>
<span class="sidebar-tagline">Admin Portal</span>
</div>

</div>

<div class="sidebar-section-label">Main Menu</div>

<?php $current_page = basename($_SERVER['PHP_SELF']); ?>

<nav class="sidebar-nav">

<a class="nav-item <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>" href="dashboard.php">
    <svg class="nav-icon" viewBox="0 0 24 24">
        <rect x="3" y="3" width="7" height="7"/>
        <rect x="14" y="3" width="7" height="7"/>
        <rect x="3" y="14" width="7" height="7"/>
        <rect x="14" y="14" width="7" height="7"/>
    </svg>
    Dashboard
</a>

<a class="nav-item <?= ($current_page == 'farmer.php') ? 'active' : '' ?>" href="farmer.php">
    <svg class="nav-icon" viewBox="0 0 24 24">
        <circle cx="8" cy="8" r="3"/>
        <path d="M2 21c0-4 4-6 6-6s6 2 6 6"/>
    </svg>
    Farmer Registration
</a>

<a class="nav-item <?= ($current_page == 'delivery.php') ? 'active' : '' ?>" href="delivery.php">
    <svg class="nav-icon" viewBox="0 0 24 24">
        <rect x="2" y="7" width="20" height="13"/>
    </svg>
    Grain Delivery
</a>

<a class="nav-item <?= ($current_page == 'payment.php') ? 'active' : '' ?>" href="payment.php">
    <svg class="nav-icon" viewBox="0 0 24 24">
        <rect x="2" y="5" width="20" height="14"/>
        <path d="M2 10h20"/>
    </svg>
    Payment Entry
</a>

<a class="nav-item <?= ($current_page == 'reports.php') ? 'active' : '' ?>" href="reports.php">
    <svg class="nav-icon" viewBox="0 0 24 24">
        <path d="M5 12h3v7H5zM10 5h3v14h-3zM15 9h3v10h-3z"/>
    </svg>
    Reports
</a>

</nav>

<hr class="sidebar-divider"/>

<div class="sidebar-logout" onclick="logout()">

<svg class="nav-icon" viewBox="0 0 24 24"
fill="none" stroke="currentColor"
stroke-width="1.8"
stroke-linecap="round"
stroke-linejoin="round">

<path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
<polyline points="16 17 21 12 16 7"/>
<line x1="21" y1="12" x2="9" y2="12"/>

</svg>

Logout

</div>
<script>
document.querySelectorAll(".nav-item").forEach(link => {
    link.addEventListener("click", function(e){
        document.querySelectorAll(".nav-item").forEach(l => l.classList.remove("active"));
        this.classList.add("active");
    });
});
</script>

</aside>

<!-- ===================== TOPBAR ===================== -->
<header class="topbar">

<div class="topbar-left">
<span class="topbar-page-title">Dashboard Overview</span>
</div>

<div class="topbar-right">

<div class="connection-badge online" id="connectionBadge">
<span class="connection-dot"></span>
Online
</div>

<div class="admin-badge">
<div class="admin-info">
<div class="admin-name admin-display-name">Admin</div>
<div class="admin-role">System Administrator</div>
</div>
<div class="admin-avatar">A</div>
</div>

<button class="topbar-logout" onclick="logout()">
Logout
</button>

</div>
</header>

<!-- ===================== MAIN CONTENT ===================== -->

<main class="main-content" id="dashboardHome">

<div class="page-header">
<div>
<h1 class="page-title">Dashboard</h1>
<p class="page-subtitle">Welcome back, <span class="admin-display-name">Admin</span>. Here's your system overview.</p>
</div>
</div>

<div class="stats-grid">

<div class="stat-card">
<div class="stat-value" id="dashFarmers"><?php echo $totalFarmers; ?></div>
<div class="stat-label">Registered Farmers</div>
<div class="stat-change">↑ Active</div>
</div>

<div class="stat-card">
<div class="stat-value" id="dashDeliveries"><?php echo $totalDeliveries; ?></div>
<div class="stat-label">Total Deliveries</div>
<div class="stat-change">↑ Recorded</div>
</div>

<div class="stat-card">
<div class="stat-value" id="dashPayments"><?php echo $totalPayments; ?></div>
<div class="stat-label">Payments Processed</div>
<div class="stat-change">↑ Completed</div>
</div>

<div class="stat-card">
<div class="stat-value" id="dashRevenue" style="font-size:1.6rem;">KES <?php echo number_format($totalRevenue,2); ?></div>
<div class="stat-label">Total Revenue</div>
<div class="stat-change">↑ Grain Value</div>
</div>

<div class="stat-card">
  <div class="stat-title">Total Profit</div>
  <div class="stat-value" id="dashboardProfit">KES 0</div>
</div>

</div>

<!-- Revenue Analytics Chart (ADDED) -->
<div class="card">
<div class="card-header">
<span class="card-title">Revenue Analytics</span>
</div>

<div class="card-body">
<canvas id="revenueChart" height="100"></canvas>
</div>
</div>

<div class="card">
<div class="card-header">
<span class="card-title">Monthly Grain Deliveries</span>
</div>

<div class="card-body">
<canvas id="monthlyChart" height="100"></canvas>
</div>
</div>

<div class="card">
<div class="card-header">
<span class="card-title">Top Farmers</span>
</div>

<div class="card-body">
<ul id="topFarmersList"></ul>
</div>
</div>

<!-- Quick Actions  -->

<div class="card">
<div class="card-header">
<span class="card-title">Quick Actions</span>
</div>

<div class="card-body">
<div class="actions-grid">

<a href="farmer.php" class="action-card">
<div class="action-card-title">Register Farmer</div>
<div class="action-card-desc">Add a new farmer to the system database</div>
</a>

<a href="delivery.php" class="action-card">
<div class="action-card-title">Record Delivery</div>
<div class="action-card-desc">Log a new grain delivery with quantities</div>
</a>

<a href="payment.php" class="action-card">
<div class="action-card-title">Record Payment</div>
<div class="action-card-desc">Enter a farmer payment transaction</div>
</a>

<a href="reports.php" class="action-card">
<div class="action-card-title">View Reports</div>
<div class="action-card-desc">Analyze summaries and delivery data</div>
</a>

</div>
</div>
</div>

</main>
</div>

<script src="/grain_system/assets/js/main.js"></script>

<script>

function loadDashboardStats(){

fetch("endpoints/get_dashboard_stats.php")
.then(res => res.json())
.then(data => {

document.getElementById("dashFarmers").innerText = data.farmers;
document.getElementById("dashDeliveries").innerText = data.deliveries;
document.getElementById("dashPayments").innerText = data.payments;

document.getElementById("dashRevenue").innerText =
"KES " + Number(data.revenue).toLocaleString(undefined,{minimumFractionDigits:2});

});

}

loadDashboardStats();
setInterval(loadDashboardStats,10000);

</script>

<script>

async function loadRevenueChart(){

try{

const response = await fetch("endpoints/get_revenue_chart.php");
const data = await response.json();

const labels = data.map(item => item.day);
const values = data.map(item => item.revenue);

const ctx = document.getElementById("revenueChart").getContext("2d");

new Chart(ctx,{
type:"line",
data:{
labels:labels,
datasets:[{
label:"Daily Revenue (KES)",
data:values,
borderWidth:2,
fill:true,
tension:0.3
}]
},
options:{
responsive:true,
plugins:{
legend:{
display:true
}
}
}
});

}catch(err){
console.error(err);
}

}

loadRevenueChart();

</script>

<script>

async function loadDashboardAnalytics(){

try{

const res = await fetch("endpoints/get_dashboard_analytics.php");
const data = await res.json();

/* ===== MONTHLY CHART ===== */

const months = data.monthly.map(m => m.month);
const totals = data.monthly.map(m => m.total);

const ctx = document.getElementById("monthlyChart").getContext("2d");

new Chart(ctx,{
type:"bar",
data:{
labels:months,
datasets:[{
label:"Grain Delivered (KG)",
data:totals
}]
},
options:{
responsive:true
}
});

/* ===== TOP FARMERS ===== */

let html = "";

data.topFarmers.forEach((farmer,index)=>{

html += `<li>
${index+1}. ${farmer.name} — ${farmer.total} KG
</li>`;

});

document.getElementById("topFarmersList").innerHTML = html;

}catch(e){
console.log(e);
}

}

loadDashboardAnalytics();

</script>
</body>
</html>