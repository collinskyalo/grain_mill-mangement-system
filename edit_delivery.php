<?php
session_start();
include("config/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

/* ================= GET DELIVERY ================= */

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$id = intval($_GET['id']);

$result = $conn->query("
SELECT deliveries.*, farmers.full_name 
FROM deliveries
JOIN farmers ON deliveries.farmer_id = farmers.id
WHERE deliveries.id = $id
");

if (!$result || $result->num_rows == 0) {
    die("Delivery not found");
}

$row = $result->fetch_assoc();

/* ================= UPDATE DELIVERY ================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $grain_type = $_POST['grain_type'];
    $quantity = floatval($_POST['quantity']);
    $price = floatval($_POST['price_per_kg']);

    $total = $quantity * $price;

    $stmt = $conn->prepare("
        UPDATE deliveries 
        SET grain_type=?, quantity=?, price_per_kg=?, total_amount=? 
        WHERE id=?
    ");

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("sdddi", $grain_type, $quantity, $price, $total, $id);

    if ($stmt->execute()) {
        header("Location: delivery.php");
        exit();
    } else {
        echo "Update failed: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Delivery — Grain Mill System</title>

<link rel="stylesheet" href="/grain_system/assets/css/style.css">

</head>

<body class="dashboard-body">

<div class="dashboard-layout">

<!-- SIDEBAR -->
<aside class="sidebar">
<div class="sidebar-brand">
<div class="sidebar-brand-text">
<span class="sidebar-name">GrainMill Pro</span>
<span class="sidebar-tagline">Admin Portal</span>
</div>
</div>

<div class="sidebar-section-label">Main Menu</div>

<nav class="sidebar-nav">
<a class="nav-item" href="/grain_system/dashboard.php">Dashboard</a>
<a class="nav-item" href="/grain_system/farmer.php">Farmer Registration</a>
<a class="nav-item active" href="/grain_system/delivery.php">Grain Delivery</a>
<a class="nav-item" href="/grain_system/payment.php">Payment Entry</a>
<a class="nav-item" href="/grain_system/reports.php">Reports</a>
</nav>
</aside>

<!-- TOPBAR -->
<header class="topbar">
<div class="topbar-left">
<span class="topbar-page-title">Edit Delivery</span>
</div>
</header>

<!-- MAIN -->
<main class="main-content">

<div class="page-header">
<div>
<h1 class="page-title">Edit Delivery</h1>
<p class="page-subtitle">Update delivery record</p>
</div>
</div>

<div class="card">

<div class="card-body">

<form method="POST" class="form-container">

<div class="form-row">

<div class="form-group">
<label class="form-label">Farmer</label>
<input class="form-input" type="text" value="<?= $row['full_name']; ?>" readonly>
</div>

<div class="form-group">
<label class="form-label">Grain Type</label>
<select class="form-select" name="grain_type" required>
<option value="Maize" <?= $row['grain_type']=="Maize"?"selected":""; ?>>Maize</option>
<option value="Wheat" <?= $row['grain_type']=="Wheat"?"selected":""; ?>>Wheat</option>
<option value="Sorghum" <?= $row['grain_type']=="Sorghum"?"selected":""; ?>>Sorghum</option>
<option value="Barley" <?= $row['grain_type']=="Barley"?"selected":""; ?>>Barley</option>
<option value="Rice" <?= $row['grain_type']=="Rice"?"selected":""; ?>>Rice</option>
<option value="Millet" <?= $row['grain_type']=="Millet"?"selected":""; ?>>Millet</option>
<option value="Oats" <?= $row['grain_type']=="Oats"?"selected":""; ?>>Oats</option>
</select>
</div>

</div>

<div class="form-row">

<div class="form-group">
<label class="form-label">Quantity (kg)</label>
<input class="form-input" type="number" step="0.01" id="quantity" name="quantity" value="<?= $row['quantity']; ?>" required>
</div>

<div class="form-group">
<label class="form-label">Price per kg (KES)</label>
<input class="form-input" type="number" step="0.01" id="price" name="price_per_kg" value="<?= $row['price_per_kg']; ?>" required>
</div>

<div class="form-group">
<label class="form-label">Total Amount (KES)</label>
<input class="form-input" type="number" id="total" value="<?= $row['total_amount']; ?>" readonly>
</div>

<div style="margin-top: 8px;">
<button type="submit" class="btn btn-primary" style="width:auto;padding:12px 32px;">
Update Delivery
</button>
</div>

</div>

</form>

</div>

</div>

</main>
</div>

<script>

/* AUTO CALCULATE TOTAL */

const qty = document.getElementById("quantity");
const price = document.getElementById("price");
const total = document.getElementById("total");

function calc(){
let q = parseFloat(qty.value) || 0;
let p = parseFloat(price.value) || 0;
total.value = (q * p).toFixed(2);
}

qty.addEventListener("input", calc);
price.addEventListener("input", calc);

</script>

</body>
</html>