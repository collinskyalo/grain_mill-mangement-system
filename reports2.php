<?php
session_start();
include("config/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

/* FETCH FARMERS FOR FILTER */
$farmers = $conn->query("SELECT id, full_name FROM farmers");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reports — Grain Mill Management System</title>

<link rel="stylesheet" href="/grain_system/assets/css/style.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.filter-bar {
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    align-items:center;
}

.quick-btn {
    background:#f1f1f1;
    border:none;
    padding:6px 12px;
    border-radius:6px;
    cursor:pointer;
}

.quick-btn:hover {
    background:#ddd;
}

.report-card-value {
    font-size: 1.6rem;
    font-weight: bold;
    color: #2e7d32;
}
</style>

</head>

<body class="dashboard-body">

<div class="dashboard-layout">

<!-- SIDEBAR -->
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

<nav class="sidebar-nav">

<a class="nav-item" href="dashboard.php" data-page="dashboard.php">

<svg class="nav-icon" viewBox="0 0 24 24" fill="none"
stroke="currentColor" stroke-width="1.8"
stroke-linecap="round" stroke-linejoin="round">

<rect x="3" y="3" width="7" height="7"/>
<rect x="14" y="3" width="7" height="7"/>
<rect x="14" y="14" width="7" height="7"/>
<rect x="3" y="14" width="7" height="7"/>

</svg>

Dashboard
<?php $current_page = basename($_SERVER['PHP_SELF']); ?>

<a class="nav-item <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>" href="/grain_system/dashboard.php">Dashboard</a>

<a class="nav-item <?= ($current_page == 'farmer.php') ? 'active' : '' ?>" href="/grain_system/farmer.php">Farmer Registration</a>

<a class="nav-item <?= ($current_page == 'delivery.php') ? 'active' : '' ?>" href="/grain_system/delivery.php">Grain Delivery</a>

<a class="nav-item <?= ($current_page == 'payment.php') ? 'active' : '' ?>" href="/grain_system/payment.php">Payment Entry</a>

<a class="nav-item <?= ($current_page == 'reports.php') ? 'active' : '' ?>" href="/grain_system/reports.php">Reports</a>

</a>

<a class="nav-item active" href="farmer.php" data-page="farmer.php">

<svg class="nav-icon" viewBox="0 0 24 24"
fill="none" stroke="currentColor"
stroke-width="1.8"
stroke-linecap="round"
stroke-linejoin="round">

<path d="M16 11c1.657 0 3-1.343 3-3s-1.343-3-3-3"/>
<path d="M8 11a3 3 0 110-6 3 3 0 010 6z"/>
<path d="M22 21c0-2.761-2.686-5-6-5"/>
<path d="M2 21c0-2.761 2.686-5 6-5s6 2.239 6 5"/>

</svg>

Farmer Registration

</a>

<a class="nav-item" href="delivery.php" data-page="delivery.php">

<svg class="nav-icon" viewBox="0 0 24 24"
fill="none" stroke="currentColor"
stroke-width="1.8"
stroke-linecap="round"
stroke-linejoin="round">

<path d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/>
<path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/>

</svg>

Grain Delivery

</a>

<a class="nav-item" href="payment.php" data-page="payment.php">

<svg class="nav-icon" viewBox="0 0 24 24"
fill="none" stroke="currentColor"
stroke-width="1.8"
stroke-linecap="round"
stroke-linejoin="round">

<rect x="2" y="5" width="20" height="14" rx="2"/>
<path d="M2 10h20"/>

</svg>

Payment Entry

</a>

<a class="nav-item" href="reports.php" data-page="reports.php">

<svg class="nav-icon" viewBox="0 0 24 24"
fill="none" stroke="currentColor"
stroke-width="1.8"
stroke-linecap="round"
stroke-linejoin="round">

<path d="M9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/>
<path d="M3 3h18v18H3V3z"/>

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

</aside>

<!-- TOPBAR -->
<header class="topbar">
<div class="topbar-left">
<span class="topbar-page-title">Reports & Analytics</span>
</div>
</header>

<!-- MAIN -->
<main class="main-content">

<div class="page-header">
<h1 class="page-title">System Reports</h1>
<p class="page-subtitle">Analytics and insights</p>
</div>

<!-- EXPORT -->
<a href="endpoints/export_report.php" class="btn btn-primary" style="margin-bottom:15px;">
Export Report to PDF
</a>

<a href="endpoints/export_excel.php" class="action-card">
  Export to Excel
</a>

<!-- FILTERS -->
<div class="card" style="margin-bottom:20px;">
<div class="card-body filter-bar">

<input type="date" id="start_date" class="form-input">
<input type="date" id="end_date" class="form-input">

<select id="farmer_id" class="form-select">
<option value="">All Farmers</option>
<?php while($f = $farmers->fetch_assoc()){ ?>
<option value="<?= $f['id']; ?>"><?= $f['full_name']; ?></option>
<?php } ?>
</select>

<select id="grain_type" class="form-select">
<option value="">All Grains</option>
<option value="Maize">Maize</option>
<option value="Wheat">Wheat</option>
<option value="Sorghum">Sorghum</option>
<option value="Rice">Rice</option>
</select>

<button onclick="applyFilters()" class="btn btn-primary">Filter</button>
<button onclick="resetFilters()" class="btn btn-secondary">Reset</button>

<button onclick="setToday()" class="quick-btn">Today</button>
<button onclick="setWeek()" class="quick-btn">This Week</button>
<button onclick="setMonth()" class="quick-btn">This Month</button>

</div>
</div>

<!-- SUMMARY CARDS -->
<div class="reports-grid">

<div class="report-card">
<div class="report-card-label">Total Farmers</div>
<div class="report-card-value" id="reportTotalFarmers">0</div>
</div>

<div class="report-card">
<div class="report-card-label">Total Deliveries</div>
<div class="report-card-value" id="reportTotalDeliveries">0</div>
</div>

<div class="report-card">
<div class="report-card-label">Total Grain</div>
<div class="report-card-value" id="reportTotalGrain">0 kg</div>
</div>

<div class="report-card">
<div class="report-card-label">Total Payments</div>
<div class="report-card-value" id="reportTotalPaymentAmt">KES 0</div>
</div>

<div class="report-card">
  <div class="report-card-accent"></div>
  <div class="report-card-label">Total Profit</div>
  <div class="report-card-value" id="reportProfit">KES 0</div>
  <div class="report-card-sub">Net earnings</div>
</div>

</div>

<!-- DAILY/WEEKLY/MONTHLY -->
<div class="reports-grid" style="margin-top:15px;">

<div class="report-card">
<div class="report-card-label">Daily Total</div>
<div class="report-card-value" id="dailyCard">0 kg / KES 0</div>
</div>

<div class="report-card">
<div class="report-card-label">Weekly Total</div>
<div class="report-card-value" id="weeklyCard">0 kg / KES 0</div>
</div>

<div class="report-card">
<div class="report-card-label">Monthly Total</div>
<div class="report-card-value" id="monthlyCard">0 kg / KES 0</div>
</div>

</div>

<!-- CHART -->
<div class="card" style="margin-top:20px;">
<div class="card-header">Grain Trend</div>
<div class="card-body">
<canvas id="grainChart" height="100"></canvas>
</div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Profit Trend</span>
    </div>

    <div class="card-body">
        <canvas id="profitChart" height="100"></canvas>
    </div>
</div>

<!-- TABLE -->
<div class="card" style="margin-top:20px;">
<div class="card-header">Filtered Delivery Records</div>

<div class="card">
  <div class="card-header">
    <span class="card-title">Payment Status</span>
  </div>
  <div style="padding:20px;">
    <canvas id="paymentChart"></canvas>
  </div>
</div>

<div class="table-wrapper">
<table class="data-table">
<thead>
<tr>
<th>ID</th>
<th>Farmer</th>
<th>Grain</th>
<th>Quantity</th>
<th>Rate</th>
<th>Total</th>
<th>Date</th>
</tr>
</thead>

<tbody id="reportDeliveryBody"></tbody>

</table>
</div>
</div>

</main>
</div>

<script src="/grain_system/assets/js/main.js"></script>

<script>
/* ================= FILTER UTILS ================= */

function getFilters(){
    return {
        start_date: document.getElementById("start_date").value,
        end_date: document.getElementById("end_date").value,
        farmer_id: document.getElementById("farmer_id").value,
        grain_type: document.getElementById("grain_type").value
    };
}

function buildQuery(params){
    return Object.entries(params)
        .filter(([k,v]) => v)
        .map(([k,v]) => `${k}=${encodeURIComponent(v)}`)
        .join("&");
}

/* ================= LOAD STATS ================= */

async function loadReportsStats(){
    const res = await fetch("endpoints/get_reports_stats.php?" + buildQuery(getFilters()));
    const data = await res.json();

    document.getElementById("reportTotalFarmers").innerText = data.farmers;
    document.getElementById("reportTotalDeliveries").innerText = data.deliveries;
    document.getElementById("reportTotalGrain").innerText = data.grain + " kg";
    document.getElementById("reportTotalPaymentAmt").innerText = "KES " + Number(data.payments).toLocaleString();

    document.getElementById("dailyCard").innerText = `${data.daily_qty} kg / KES ${data.daily_amount}`;
    document.getElementById("weeklyCard").innerText = `${data.weekly_qty} kg / KES ${data.weekly_amount}`;
    document.getElementById("monthlyCard").innerText = `${data.monthly_qty} kg / KES ${data.monthly_amount}`;
}

/* ================= LOAD TABLE ================= */

async function loadDeliveryTable(){
    const res = await fetch("endpoints/get_reports_deliveries.php?" + buildQuery(getFilters()));
    const data = await res.json();

    let html = "";

    data.forEach(row => {
        html += `
        <tr>
            <td>${row.id}</td>
            <td>${row.full_name}</td>
            <td>${row.grain_type}</td>
            <td>${row.quantity} kg</td>
            <td>KES ${Number(row.rate).toLocaleString()}</td>
            <td>KES ${Number(row.total_amount).toLocaleString()}</td>
            <td>${row.delivery_date}</td>
        </tr>`;
    });

    document.getElementById("reportDeliveryBody").innerHTML = html;
}

let grainChart;

/* LOAD CHART */
async function loadChart() {

    const query = buildQuery(getFilters());

    const res = await fetch("endpoints/get_chart_data.php?" + query);
    const data = await res.json();

    const labels = data.map(d => d.date);
    const values = data.map(d => d.total_quantity);

    if (grainChart) {
        grainChart.destroy();
    }

    grainChart = new Chart(document.getElementById("grainChart"), {
        type: "line",
        data: {
            labels: labels,
            datasets: [{
                label: "Grain Delivered (kg)",
                data: values,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

/* ================= ACTIONS ================= */

function applyFilters(){
    loadReportsStats();
    loadDeliveryTable();
}

function resetFilters(){
    document.getElementById("start_date").value = "";
    document.getElementById("end_date").value = "";
    document.getElementById("farmer_id").value = "";
    document.getElementById("grain_type").value = "";
    applyFilters();
}

function setToday(){
    let t = new Date().toISOString().split("T")[0];
    document.getElementById("start_date").value = t;
    document.getElementById("end_date").value = t;
    applyFilters();
}

function setWeek(){
    let d = new Date();
    let first = d.getDate() - d.getDay();
    let last = first + 6;

    document.getElementById("start_date").value = new Date(d.setDate(first)).toISOString().split("T")[0];
    document.getElementById("end_date").value = new Date(d.setDate(last)).toISOString().split("T")[0];
    applyFilters();
}

function setMonth(){
    let d = new Date();
    document.getElementById("start_date").value = new Date(d.getFullYear(), d.getMonth(), 1).toISOString().split("T")[0];
    document.getElementById("end_date").value = new Date(d.getFullYear(), d.getMonth()+1, 0).toISOString().split("T")[0];
    applyFilters();
}

/* INIT */
applyFilters();


</script>

</body>
</html>