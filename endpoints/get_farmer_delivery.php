<?php

include("../config/config.php");

if(!isset($_GET['farmer_id'])){
echo json_encode([]);
exit();
}

$farmer_id = $_GET['farmer_id'];

$sql = "
SELECT id, total_amount
FROM deliveries
WHERE farmer_id = ?
ORDER BY created_at DESC
LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$farmer_id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows > 0){

$data = $result->fetch_assoc();
echo json_encode($data);

}else{

echo json_encode([]);

}

?>