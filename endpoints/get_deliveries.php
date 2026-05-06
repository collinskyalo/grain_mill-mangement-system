<?php

header('Content-Type: application/json');
include("../config/config.php");

$sql = "
SELECT 
    d.id,
    f.name AS farmer,
    d.quantity,
    d.price_per_kg,
    d.total_amount,
    d.delivery_date
FROM deliveries d
JOIN farmers f ON d.farmer_id = f.id
ORDER BY d.id DESC
";

$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();