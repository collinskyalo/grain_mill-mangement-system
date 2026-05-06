<?php
session_start();
include("config/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

/* ================= ACTIONS (DELETE / PAYMENT UPDATE) ================= */

if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM deliveries WHERE id=$id");
    header("Location: delivery.php");
    exit();
}

if(isset($_GET['mark_paid'])){
    $id = intval($_GET['mark_paid']);
    $conn->query("UPDATE deliveries SET payment_status='Paid' WHERE id=$id");
    header("Location: delivery.php");
    exit();
}

/* ================= SAVE DELIVERY ================= */

$last_delivery_id = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $farmer_id = $_POST['farmer_id'];
    $grain_type = $_POST['grain_type'];
    $quantity = floatval($_POST['quantity']);
    $price = floatval($_POST['price_per_kg']);
    $selling_price = floatval($_POST['selling_price']);
    $delivery_date = $_POST['delivery_date'] ?? date('Y-m-d');

    $total = $quantity * $price;
    $payment_status = "Pending";
    $stmt = $conn->prepare("INSERT INTO deliveries 
    (farmer_id, grain_type, quantity, price_per_kg, selling_price, total_amount, payment_status, delivery_date, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    /* ✅ UPDATED BIND PARAM */
    $stmt->bind_param("issdddss", $farmer_id, $grain_type, $quantity, $price, $selling_price, $total, $payment_status, $delivery_date);

    $stmt->execute();

    $last_delivery_id = $conn->insert_id;
}

/* ================= FETCH DELIVERIES ================= */

$query = "
SELECT deliveries.*, farmers.full_name 
FROM deliveries
JOIN farmers ON deliveries.farmer_id = farmers.id
ORDER BY deliveries.created_at DESC
";

$result = $conn->query($query);

if (!$result) {
    die("SQL Error: " . $conn->error);
}

/* ================= FETCH FARMERS ================= */

$farmers = $conn->query("SELECT id, full_name FROM farmers");

if (!$farmers) {
    die("SQL Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Grain Delivery — Grain Mill Management System</title>

<link rel="stylesheet" href="/grain_system/assets/css/style.css">

<style>
/* ================= BUTTON STYLES ================= */
.btn-small-green {
    background-color: #8BC34A;
    color: white;
    padding: 2px 6px;
    font-size: 12px;
    border-radius: 4px;
    text-decoration: none;
    margin-right: 2px;
}
.btn-small-green:hover {
    background-color: #7CB342;
}
.btn-small-red {
    background-color: #E74C3C;
    color: white;
    padding: 2px 6px;
    font-size: 12px;
    border-radius: 4px;
    text-decoration: none;
    margin-right: 2px;
}
.btn-small-red:hover {
    background-color: #C0392B;
}
.btn-medium-green {
    background-color: #8BC34A;
    color: white;
    padding: 4px 12px;
    font-size: 14px;
    border-radius: 4px;
    text-decoration: none;
}
.btn-medium-green:hover {
    background-color: #7CB342;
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

<header class="topbar">
<div class="topbar-left">
<span class="topbar-page-title">Grain Delivery</span>
</div>
</header>

<main class="main-content">

<div class="page-header">
<div>
<h1 class="page-title">Grain Delivery</h1>
<p class="page-subtitle">Record and track incoming grain deliveries</p>
</div>
</div>

<div class="card" style="margin-bottom: 24px;">

<div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
<span class="card-title">Delivery Records</span>

<input type="text" id="deliverySearch" placeholder="Search farmer, grain or ID..."
style="padding:8px 12px;border:1px solid #ccc;border-radius:6px;width:250px;">
</div>

<div class="card-body">

<form method="POST" class="form-container">

<div class="form-row">

<div class="form-group">
<label class="form-label">Farmer Name</label>
<select class="form-select" name="farmer_id" required>
<option value="">— Select Farmer —</option>
<?php while($farmer = $farmers->fetch_assoc()){ ?>
<option value="<?= $farmer['id']; ?>"><?= $farmer['full_name']; ?></option>
<?php } ?>
</select>
</div>

<div class="form-group">
<label class="form-label">Grain Type</label>
<select class="form-select" name="grain_type" required>
<option value="Maize">Maize</option>
<option value="Wheat">Wheat</option>
<option value="Sorghum">Sorghum</option>
<option value="Barley">Barley</option>
<option value="Rice">Rice</option>
<option value="Millet">Millet</option>
<option value="Oats">Oats</option>
</select>
</div>

</div>

<div class="form-row">

<div class="form-group">
<label class="form-label">Quantity (kg)</label>
<input class="form-input" type="number" step="0.01" id="quantity" name="quantity" required>
</div>

<div class="form-group">
<label class="form-label">Price per kg (KES)</label>
<input class="form-input" type="number" step="0.01" id="price" name="price_per_kg" required>
</div>

<div class="form-group">
<label class="form-label">Selling Price per kg (KES)</label>
<input class="form-input" type="number" step="0.01" name="selling_price" required>
</div>

<div class="form-group">
<label class="form-label">Total Amount (KES)</label>
<input class="form-input" type="number" id="deliveryTotal" readonly placeholder="Auto calculated">
</div>

<div class="form-group">
<label class="form-label">Delivery Date</label>
<input class="form-input" type="date" name="delivery_date" value="<?= date('Y-m-d'); ?>" required>
</div>

<div style="margin-top: 8px;">
<button type="submit" class="btn btn-primary" style="width:auto;padding:12px 32px;">
Save Delivery
</button>
</div>

</div>

</form>

</div>
</div>

<div class="card">

<div class="card-header">
<span class="card-title">Delivery Records</span>
</div>

<div class="table-wrapper">

<table class="data-table">

<thead>
<tr>
<th>Delivery ID</th>
<th>Farmer</th>
<th>Grain Type</th>
<th>Quantity</th>
<th>Price/kg</th>
<th>Total</th>
<th>Delivery Date</th>
<th>Status</th>
<th>Actions</th>
<th>Receipt</th>
</tr>
</thead>

<tbody>

<?php if ($result->num_rows > 0) { ?>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
<td><?= $row['id']; ?></td>
<td><?= $row['full_name']; ?></td>
<td><?= $row['grain_type']; ?></td>
<td><?= $row['quantity']; ?> kg</td>
<td>KES <?= number_format($row['price_per_kg'], 2); ?></td>
<td>KES <?= number_format($row['total_amount'], 2); ?></td>
<td><?= $row['delivery_date']; ?></td>
<td><?= $row['payment_status']; ?></td>

<td>
<a href="edit_delivery.php?id=<?= $row['id']; ?>" class="btn-small-green">Edit</a>
<?php if($row['payment_status'] == 'Pending'){ ?>
<a href="delivery.php?mark_paid=<?= $row['id']; ?>" class="btn-small-green">Mark Paid</a>
<?php } ?>
<a href="delivery.php?delete_id=<?= $row['id']; ?>" onclick="return confirm('Delete this delivery?')" class="btn-small-red">Delete</a>
</td>

<td>
<a href="endpoints/generate_receipt.php?delivery_id=<?= $row['id']; ?>" target="_blank" class="btn-medium-green">Print Receipt</a>
</td>
</tr>
<?php } ?>
<?php } else { ?>
<tr>
<td colspan="10" style="text-align:center;">No delivery records found</td>
</tr>
<?php } ?>

</tbody>

</table>

</div>

</div>

</main>
</div>

<script src="/grain_system/assets/js/main.js"></script>

<?php if($last_delivery_id){ ?>
<script>
window.open("endpoints/generate_receipt.php?delivery_id=<?php echo $last_delivery_id; ?>","_blank");
</script>
<?php } ?>

<script>
const quantityInput = document.getElementById("quantity");
const priceInput = document.getElementById("price");
const totalInput = document.getElementById("deliveryTotal");

function updateTotal(){
let qty = parseFloat(quantityInput.value) || 0;
let price = parseFloat(priceInput.value) || 0;
totalInput.value = (qty * price).toFixed(2);
}

quantityInput.addEventListener("input", updateTotal);
priceInput.addEventListener("input", updateTotal);

document.getElementById("deliverySearch").addEventListener("keyup", function() {
let filter = this.value.toLowerCase();
let rows = document.querySelectorAll(".data-table tbody tr");

rows.forEach(function(row){
let text = row.textContent.toLowerCase();
row.style.display = text.includes(filter) ? "" : "none";
});
});
</script>

</body>
</html>