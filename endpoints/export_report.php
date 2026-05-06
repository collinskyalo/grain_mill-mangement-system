<?php
ob_start(); // Prevent extra whitespace issues
ini_set('display_errors', 0);
error_reporting(0);

require_once("../vendor/dompdf/autoload.inc.php");
include("../config/config.php");

use Dompdf\Dompdf;

$dompdf = new Dompdf();

/* ================= GET FILTERS ================= */
$where = [];
if(!empty($_GET['start_date']) && !empty($_GET['end_date'])){
    $start = $conn->real_escape_string($_GET['start_date']);
    $end = $conn->real_escape_string($_GET['end_date']);
    $where[] = "DATE(d.delivery_date) BETWEEN '$start' AND '$end'";
}
if(!empty($_GET['farmer_id'])){
    $farmer_id = intval($_GET['farmer_id']);
    $where[] = "d.farmer_id = $farmer_id";
}
if(!empty($_GET['grain_type'])){
    $grain_type = $conn->real_escape_string($_GET['grain_type']);
    $where[] = "d.grain_type = '$grain_type'";
}

$where_sql = "";
if(!empty($where)){
    $where_sql = "WHERE ".implode(" AND ", $where);
}

/* ================= FETCH DELIVERY DATA ================= */
$sql = "
SELECT f.full_name, d.grain_type, d.quantity, d.total_amount, d.delivery_date
FROM deliveries d
JOIN farmers f ON d.farmer_id = f.id
$where_sql
ORDER BY d.delivery_date DESC
";

$result = $conn->query($sql);

if(!$result){
    die("SQL Error: " . $conn->error);
}

/* ================= CALCULATE TOTALS ================= */
$total_qty = 0;
$total_amount = 0;

/* ================= BUILD HTML ================= */
$html = '<h2 style="text-align:center;">Grain Mill Delivery Report</h2>
<table border="1" width="100%" cellspacing="0" cellpadding="5">
<tr>
<th>Farmer</th>
<th>Grain Type</th>
<th>Quantity (KG)</th>
<th>Total Payment (KES)</th>
<th>Date</th>
</tr>';

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $qty = floatval($row["quantity"]);
        $amt = floatval($row["total_amount"]);
        $total_qty += $qty;
        $total_amount += $amt;

        $html .= '<tr>
        <td>'.htmlspecialchars($row["full_name"]).'</td>
        <td>'.htmlspecialchars($row["grain_type"]).'</td>
        <td>'.number_format($qty,2).'</td>
        <td>'.number_format($amt,2).'</td>
        <td>'.htmlspecialchars($row["delivery_date"]).'</td>
        </tr>';
    }

    // Totals row
    $html .= '<tr style="font-weight:bold; background-color:#f0f0f0;">
    <td colspan="2" style="text-align:right;">TOTALS</td>
    <td>'.number_format($total_qty,2).'</td>
    <td>'.number_format($total_amount,2).'</td>
    <td></td>
    </tr>';

} else {
    $html .= '<tr><td colspan="5" style="text-align:center;">No delivery records found</td></tr>';
}

$html .= '</table>';

/* ================= GENERATE PDF ================= */
$dompdf->loadHtml($html);
$dompdf->setPaper('A4','portrait');

// Clean any previous output to prevent corruption
if(ob_get_length()) ob_end_clean();

$dompdf->render();
$dompdf->stream("grain_report.pdf", ["Attachment" => true]);
exit();
?>