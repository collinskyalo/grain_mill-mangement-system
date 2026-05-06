<?php
session_start();
include("config/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

/* FETCH FARMERS FOR FILTER */
$farmers = $conn->query("SELECT id, full_name FROM farmers");

/* FIX ACTIVE SIDEBAR */
$current_page = basename($_SERVER['PHP_SELF']);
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

<!-- CHARTS -->
<div class="card">
<div class="card-header">Grain Trend</div>
<div class="card-body">
<canvas id="grainChart"></canvas>
</div>
</div>
<div id="growthIndicator" style="
    font-weight:600;
    margin-bottom:10px;
    font-size:14px;
"></div>

<div class="card">
<div class="card-header">Profit Trend</div>
<div class="card-body">
<canvas id="profitChart"></canvas>
</div>
</div>

<div class="card">
<div class="card-header">Payment Status</div>
<div class="card-body">
<canvas id="paymentChart"></canvas>
</div>
</div>

<!-- TABLE -->
<div class="card">
<div class="card-header">Filtered Delivery Records</div>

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

<script>

/* FILTERS */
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

/* LOAD STATS */
async function loadReportsStats(){
    try{
        const res = await fetch("endpoints/get_reports_stats.php?" + buildQuery(getFilters()));
        const data = await res.json();

        console.log("STATS:", data);

        document.getElementById("reportTotalFarmers").innerText = data.farmers || 0;
        document.getElementById("reportTotalDeliveries").innerText = data.deliveries || 0;
        document.getElementById("reportTotalGrain").innerText = (data.grain || 0) + " kg";
        document.getElementById("reportTotalPaymentAmt").innerText = "KES " + Number(data.payments || 0).toLocaleString();
        document.getElementById("reportProfit").innerText = "KES " + Number(data.profit || 0).toLocaleString();

        document.getElementById("dailyCard").innerText = `${data.daily_qty || 0} kg / KES ${data.daily_amount || 0}`;
        document.getElementById("weeklyCard").innerText = `${data.weekly_qty || 0} kg / KES ${data.weekly_amount || 0}`;
        document.getElementById("monthlyCard").innerText = `${data.monthly_qty || 0} kg / KES ${data.monthly_amount || 0}`;

    }catch(err){
        console.error("Stats Error:", err);
    }
}

/* TABLE */
async function loadDeliveryTable(){
    try{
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

    }catch(err){
        console.error("Table Error:", err);
    }
}
Chart.defaults.animation = {
    duration: 1200,
    easing: 'easeOutQuart'
};

Chart.defaults.transitions.active = {
    animation: {
        duration: 400
    }
};

let grainChart, profitChart, paymentChart;

/* ================= GRAIN CHART ================= */
async function loadGrainChart() {
    try {
        const filters = getFilters();
        const query = buildQuery(filters);

        const res = await fetch("endpoints/get_chart_data.php?" + query);
        const currentData = await res.json();

        const prevRes = await fetch("endpoints/get_chart_data.php?" + query + "&compare=1");
        const previousData = await prevRes.json();

        const labels = currentData.map(d => d.date);
        const currentValues = currentData.map(d => Number(d.total_quantity));
        const previousValues = previousData.map(d => Number(d.total_quantity));

        /* ================= GROWTH CALCULATION ================= */
        const currentTotal = currentValues.reduce((a,b)=>a+b,0);
        const previousTotal = previousValues.reduce((a,b)=>a+b,0);

        let growth = 0;
        if (previousTotal > 0) {
            growth = ((currentTotal - previousTotal) / previousTotal) * 100;
        }

        const growthEl = document.getElementById("growthIndicator");

        if (growth >= 0) {
            growthEl.innerHTML = `📈 Growth: +${growth.toFixed(1)}%`;
            growthEl.style.color = "green";
        } else {
            growthEl.innerHTML = `📉 Decline: ${growth.toFixed(1)}%`;
            growthEl.style.color = "red";
        }

        /* ================= PEAK DAY DETECTION ================= */
        let maxValue = Math.max(...currentValues);
        let peakIndex = currentValues.indexOf(maxValue);

        /* ================= CHART ================= */
        if (grainChart) grainChart.destroy();

        const ctx = document.getElementById("grainChart").getContext("2d");

        grainChart = new Chart(ctx, {
            type: "line",
            data: {
                labels: labels,
                datasets: [
                    {
                        label: "Current Period",
                        data: currentValues,
                        borderColor: "#16a34a",
                        fill: false,
                        tension: 0.4,
                        pointRadius: currentValues.map((v,i)=> i===peakIndex ? 6 : 0),
                        pointBackgroundColor: currentValues.map((v,i)=> i===peakIndex ? "red" : "#16a34a")
                    },
                    {
                        label: "Previous Period",
                        data: previousValues,
                        borderColor: "#888",
                        borderDash: [6,6],
                        fill: false,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        callbacks: {
                            afterLabel: function(context) {
                                if (context.dataIndex === peakIndex) {
                                    return "🔥 Peak Day";
                                }
                            }
                        }
                    }
                },
                animations: {
                    y: { from: 0 }
                }
            }
        });

    } catch (err) {
        console.error("Chart Error:", err);
    }
}

/* ================= PROFIT CHART ================= */
async function loadProfitChart() {
    try{
        const res = await fetch("endpoints/get_profit_chart.php?" + buildQuery(getFilters()));
        const data = await res.json();

        if (!data.length) {
            console.warn("No profit data");
            return;
        }

        const labels = data.map(d => d.date);
        const values = data.map(d => Number(d.profit));

        if (profitChart) profitChart.destroy();

        profitChart = new Chart(document.getElementById("profitChart"), {
    type: "bar",
    data: {
        labels,
        datasets: [{
            label: "Profit (KES)",
            data: values,
            backgroundColor: "#166534",
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        animations: {
            y: {
                from: 0
            }
        }
    }
});

    }catch(err){
        console.error("Profit Chart Error:", err);
    }
}

/* ================= PAYMENT CHART ================= */
async function loadPaymentChart() {
    try{
        const res = await fetch("endpoints/get_payment_chart.php?" + buildQuery(getFilters()));
        const data = await res.json();

        if (!data) {
            console.warn("No payment data");
            return;
        }

        if (paymentChart) paymentChart.destroy();

        paymentChart = new Chart(document.getElementById("paymentChart"), {
    type: "doughnut",
    data: {
        labels: ["Paid", "Pending"],
        datasets: [{
            data: [Number(data.paid || 0), Number(data.pending || 0)],
            backgroundColor: ["#16a34a", "#ef4444"],
            hoverOffset: 10
        }]
    },
    options: {
        responsive: true,
        cutout: "65%",
        animation: {
            animateRotate: true,
            animateScale: true
        }
    }
});

    }catch(err){
        console.error("Payment Chart Error:", err);
    }
}

/* ================= LOAD ALL CHARTS ================= */
function loadCharts(){
    loadGrainChart();
    loadProfitChart();
    loadPaymentChart();
}

/* ACTIONS */
function applyFilters(){
    loadReportsStats();
    loadDeliveryTable();
    loadProfitChart();    // ✅ if you have profit chart
    loadPaymentChart();   // ✅ if you have payment chart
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

    reloadAll();
}
function setWeek(){
    let d = new Date();

    let firstDay = new Date(d.setDate(d.getDate() - d.getDay()));
    let lastDay = new Date(d.setDate(firstDay.getDate() + 6));

    document.getElementById("start_date").value = firstDay.toISOString().split("T")[0];
    document.getElementById("end_date").value = lastDay.toISOString().split("T")[0];

    reloadAll();
}
function setMonth(){
    let d = new Date();

    let first = new Date(d.getFullYear(), d.getMonth(), 1);
    let last = new Date(d.getFullYear(), d.getMonth() + 1, 0);

    document.getElementById("start_date").value = first.toISOString().split("T")[0];
    document.getElementById("end_date").value = last.toISOString().split("T")[0];

    reloadAll();
}
function resetFilters(){
    document.getElementById("start_date").value = "";
    document.getElementById("end_date").value = "";
    document.getElementById("farmer_id").value = "";
    document.getElementById("grain_type").value = "";

    reloadAll();
}
function reloadAll(){
    loadReportsStats();
    loadDeliveryTable();
    loadGrainChart();
    loadProfitChart();
    loadPaymentChart();

      setTimeout(() => {
        loadGrainChart();
        loadProfitChart();
        loadPaymentChart();
    }, 200);
}

function applyFilters(){
    reloadAll();
}

/* INIT */
applyFilters();

</script>

</body>
</html>