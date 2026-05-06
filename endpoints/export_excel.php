<?php
include("../config/config.php");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=grain_report.xls");

echo "Farmer\tGrain\tQuantity\tTotal\tDate\n";

$sql = "
SELECT f.full_name, d.grain_type, d.quantity, d.total_amount, d.delivery_date
FROM deliveries d
JOIN farmers f ON d.farmer_id = f.id
";

$res = $conn->query($sql);

while($row = $res->fetch_assoc()){
    echo "{$row['full_name']}\t{$row['grain_type']}\t{$row['quantity']}\t{$row['total_amount']}\t{$row['delivery_date']}\n";
}
?>