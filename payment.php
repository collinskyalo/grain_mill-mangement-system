<?php
session_start();
include("config/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

/* ================= SAVE PAYMENT ================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $farmer_id = $_POST['farmer_id'];
    $delivery_id = $_POST['delivery_id'];
    $amount = $_POST['amount'];

    $stmt = $conn->prepare("INSERT INTO payments (farmer_id, delivery_id, amount, payment_date)
                            VALUES (?, ?, ?, CURDATE())");

    $stmt->bind_param("iid", $farmer_id, $delivery_id, $amount);
    $stmt->execute();
}

/* ================= FETCH PAYMENTS ================= */

$query = "
SELECT payments.*, farmers.full_name 
FROM payments
JOIN farmers ON payments.farmer_id = farmers.id
ORDER BY payments.created_at DESC
";

$result = $conn->query($query);

/* ================= FETCH FARMERS ================= */

$farmers = $conn->query("SELECT id, full_name FROM farmers");

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Payment Entry — Grain Mill Management System</title>
<link rel="stylesheet" href="/grain_system/assets/css/style.css">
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

<!-- TOPBAR (UNCHANGED) -->
<header class="topbar">
<!-- your topbar remains exactly the same -->
</header>

<!-- MAIN CONTENT -->
<main class="main-content">

<div class="page-header">
<div>
<h1 class="page-title">Payment Entry</h1>
<p class="page-subtitle">Record farmer payments for grain deliveries</p>
</div>
</div>

<div class="alert" id="paymentAlert"></div>

<!-- Payment Form -->
<div class="card" style="margin-bottom: 24px;">
<div class="card-header">
<span class="card-title">New Payment Record</span>
</div>

<div class="card-body">

<form method="POST" id="paymentForm" class="form-container" novalidate>

<div class="form-row">

<div class="form-group">
<label class="form-label" for="paymentId">Payment ID</label>
<input class="form-input" type="text" id="paymentId" readonly style="background: var(--gray-50); color: var(--gray-500);" />
<div class="form-hint">Auto-generated</div>
</div>

<div class="form-group">
<label class="form-label" for="paymentFarmer">Farmer Name</label>

<select class="form-select" id="paymentFarmer" name="farmer_id" required>
<option value="">— Select Farmer —</option>

<?php
while($farmer = $farmers->fetch_assoc()){
echo "<option value='{$farmer['id']}'>{$farmer['full_name']}</option>";
}
?>

</select>

</div>

</div>

<div class="form-row">

<div class="form-group">
<label class="form-label" for="paymentDeliveryId">Related Delivery ID</label>
<input class="form-input" type="text" id="paymentDeliveryId" name="delivery_id" placeholder="e.g. DLV-45231" required />
<div class="form-hint">Enter the delivery reference this payment covers</div>
</div>

<div class="form-group">
<label class="form-label" for="paymentAmount">Amount (KES)</label>
<input class="form-input" type="number" id="paymentAmount" name="amount" placeholder="e.g. 17500" min="0" step="0.01" required />
</div>

</div>

<div class="form-row single">
<div class="form-group">
<label class="form-label" for="paymentDate">Payment Date</label>
<input class="form-input" type="date" id="paymentDate" required />
</div>
</div>

<div style="margin-top: 8px;">
<button type="submit" class="btn btn-primary" style="width: auto; padding: 12px 32px;">Save Payment</button>
</div>

</form>

</div>
</div>

<!-- Payments Table -->
<div class="card">
<div class="card-header">
<span class="card-title">Payment Records</span>
</div>

<div class="table-wrapper">

<table class="data-table">

<thead>
<tr>
<th>Payment ID</th>
<th>Farmer</th>
<th>Delivery ID</th>
<th>Amount</th>
<th>Date</th>
<th>Status</th>
</tr>
</thead>

<tbody>

<?php
while ($row = $result->fetch_assoc()) {

echo "<tr>
<td>{$row['id']}</td>
<td>{$row['full_name']}</td>
<td>{$row['delivery_id']}</td>
<td>KES {$row['amount']}</td>
<td>{$row['payment_date']}</td>
<td>Completed</td>
</tr>";

}
?>

</tbody>

</table>

</div>
</div>

</main>
</div>

<script src="/grain_system/assets/js/main.js"></script>

<script>

/* ================= AUTO GENERATE PAYMENT ID ================= */

function generatePaymentID(){

let now = new Date();

let id =
"PAY-" +
now.getFullYear() +
(now.getMonth()+1) +
now.getDate() +
Math.floor(Math.random()*1000);

document.getElementById("paymentId").value = id;

}

/* ================= AUTO SET TODAY DATE ================= */

function setTodayDate(){

let today = new Date().toISOString().split('T')[0];

document.getElementById("paymentDate").value = today;

}

/* ================= AUTO LOAD DELIVERY DATA ================= */

document.getElementById("paymentFarmer").addEventListener("change", function(){

let farmer_id = this.value;

if(!farmer_id) return;

fetch("endpoints/get_farmer_delivery.php?farmer_id=" + farmer_id)

.then(res => res.json())

.then(data => {

document.getElementById("paymentDeliveryId").value = data.id;

document.getElementById("paymentAmount").value = data.total_amount;

});

});

/* ================= RUN ON PAGE LOAD ================= */

generatePaymentID();
setTodayDate();

</script>
<script>
/* ================= AUTO LOAD DELIVERY DATA ================= */

document.getElementById("paymentFarmer").addEventListener("change", function(){

let farmer_id = this.value;

if(!farmer_id){
document.getElementById("paymentDeliveryId").value = "";
document.getElementById("paymentAmount").value = "";
return;
}

fetch("endpoints/get_farmer_delivery.php?farmer_id=" + farmer_id)

.then(response => response.json())

.then(data => {

console.log(data); // helps debugging

if(data){

document.getElementById("paymentDeliveryId").value = data.id ?? "";
document.getElementById("paymentAmount").value = data.total_amount ?? "";

}

})

.catch(error => {

console.error("Error loading delivery:", error);

});

});
</script>
</body>
</html>