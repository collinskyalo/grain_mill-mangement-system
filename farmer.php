<?php
session_start();
include("config/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Farmer Registration — Grain Mill Management System</title>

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
<!-- ===================== TOPBAR ===================== -->
<header class="topbar">

<div class="topbar-left">
<span class="topbar-page-title">Farmer Registration</span>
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

<svg width="14" height="14" viewBox="0 0 24 24"
fill="none" stroke="currentColor"
stroke-width="2"
stroke-linecap="round"
stroke-linejoin="round">

<path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
<polyline points="16 17 21 12 16 7"/>
<line x1="21" y1="12" x2="9" y2="12"/>

</svg>

Logout

</button>

</div>

</header>

<!-- ===================== MAIN CONTENT ===================== -->
<main class="main-content">

<div class="page-header">

<div>
<h1 class="page-title">Farmer Registration</h1>
<p class="page-subtitle">Register and manage farmers in the system</p>
</div>

<button class="btn btn-green-outline" id="toggleFarmerForm">
+ Register New Farmer
</button>

</div>

<div class="alert" id="farmerAlert"></div>

<div class="collapsible-form" id="farmerCollapsible">

<div class="card" style="margin-bottom:24px">

<div class="card-header">
<span class="card-title">New Farmer Details</span>
</div>

<div class="card-body">

<form id="farmerForm" class="form-container" novalidate>

<div class="form-row">

<div class="form-group">
<label class="form-label">Farmer Full Name</label>
<input class="form-input" type="text" id="farmerName" required>
</div>

<div class="form-group">
<label class="form-label">Phone Number</label>
<input class="form-input" type="tel" id="farmerPhone" required>
</div>

</div>

<div class="form-row">

<div class="form-group">
<label class="form-label">National ID</label>
<input class="form-input" type="text" id="farmerNationalId" required>
</div>

<div class="form-group">
<label class="form-label">Location / Village</label>
<input class="form-input" type="text" id="farmerLocation" required>
</div>

</div>

<div style="display:flex;gap:12px;margin-top:8px">

<button type="submit" class="btn btn-primary"
style="width:auto;padding:12px 32px">
Save Farmer
</button>

<button type="button"
class="btn btn-secondary"
id="cancelFarmerForm">
Cancel
</button>

</div>

</form>

</div>
</div>
</div>

<div class="card">

<div class="card-header">
<span class="card-title">Registered Farmers</span>
</div>

<div class="table-wrapper">

<table class="data-table">

<thead>
<tr>
<th>#</th>
<th>Full Name</th>
<th>Phone</th>
<th>National ID</th>
<th>Location</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>

<tbody id="farmerTableBody">

<tr>
<td colspan="7">Loading farmers...</td>
</tr>

</tbody>

</table>

</div>

</div>

</main>

</div>

<script src="/grain_system/assets/js/main.js"></script>

<script>

document.addEventListener('DOMContentLoaded',()=>{

const cancelBtn=document.getElementById('cancelFarmerForm');

if(cancelBtn){

cancelBtn.addEventListener('click',()=>{

document.getElementById('farmerCollapsible')
.classList.remove('expanded');

document.getElementById('toggleFarmerForm')
.textContent='+ Register New Farmer';

});

}

});

</script>

</body>
</html>
