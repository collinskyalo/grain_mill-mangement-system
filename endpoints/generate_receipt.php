<?php

require_once("../vendor/dompdf/autoload.inc.php");
include("../config/config.php");

$delivery_id = $_GET['delivery_id'];

/* ================= FETCH DELIVERY ================= */

$stmt = $conn->prepare("
SELECT f.full_name, f.phone, d.grain_type, d.quantity, d.price_per_kg, d.total_amount, d.created_at
FROM deliveries d
JOIN farmers f ON d.farmer_id = f.id
WHERE d.id = ?
");

if(!$stmt){
    die("SQL Error: " . $conn->error);
}

$stmt->bind_param("i", $delivery_id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

/* ================= QR CODE DATA ================= */

$verification_text = "Receipt GRN-$delivery_id | Farmer: ".$data["full_name"]." | Amount: ".$data["total_amount"];

/* ================= GENERATE RECEIPT ================= */

$dompdf = new \Dompdf\Dompdf();

$html = '

<style>

body{
font-family: Arial, sans-serif;
font-size:14px;
}

.header{
text-align:center;
margin-bottom:20px;
}

.company{
font-size:24px;
font-weight:bold;
}

.subtitle{
font-size:14px;
color:#555;
}

.receipt-box{
border:1px solid #ccc;
padding:25px;
}

.info{
margin-top:10px;
}

.table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

.table th, .table td{
border:1px solid #ddd;
padding:10px;
text-align:left;
}

.table th{
background:#f2f2f2;
}

.total{
font-size:18px;
font-weight:bold;
margin-top:15px;
}

.signature{
margin-top:50px;
display:flex;
justify-content:space-between;
}

.sign-box{
text-align:center;
width:45%;
}

.sign-line{
margin-top:40px;
border-top:1px solid #000;
}

.footer{
margin-top:40px;
text-align:center;
font-size:12px;
color:#777;
}

.qr{
text-align:center;
margin-top:20px;
}

</style>

<div class="receipt-box">

<div class="header">

<div class="company">GrainMill Pro</div>
<div class="subtitle">Grain Delivery Receipt</div>

</div>

<hr>

<div class="info">

<p><strong>Receipt Number:</strong> GRN-'.$delivery_id.'</p>
<p><strong>Date:</strong> '.$data["created_at"].'</p>

<p><strong>Farmer Name:</strong> '.$data["full_name"].'</p>
<p><strong>Phone Number:</strong> '.$data["phone"].'</p>

</div>

<table class="table">

<tr>
<th>Grain Type</th>
<th>Quantity (KG)</th>
<th>Price per KG (KES)</th>
<th>Total (KES)</th>
</tr>

<tr>
<td>'.$data["grain_type"].'</td>
<td>'.$data["quantity"].'</td>
<td>'.$data["price_per_kg"].'</td>
<td>'.$data["total_amount"].'</td>
</tr>

</table>

<p class="total">Total Payment: KES '.$data["total_amount"].'</p>

<div class="qr">

<img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data='.urlencode($verification_text).'">

<p style="font-size:12px;">Scan to verify receipt</p>

</div>

<div class="signature">

<div class="sign-box">

<div class="sign-line"></div>
Mill Officer Signature

</div>

<div class="sign-box">

<div class="sign-line"></div>
Farmer Signature

</div>

</div>

<div class="footer">

<p>Thank you for delivering grain to our mill.</p>
<p>System Generated Receipt • GrainMill Pro</p>

</div>

</div>

';

$dompdf->loadHtml($html);
$dompdf->setPaper("A4","portrait");
$dompdf->render();
$dompdf->stream("delivery_receipt.pdf", ["Attachment"=>false]);

?>