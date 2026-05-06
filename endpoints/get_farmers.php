<?php
header('Content-Type: application/json');

include("../config/config.php");

try {

    $result = $conn->query("SELECT id, full_name, phone, national_id, location FROM farmers ORDER BY created_at DESC");

    $farmers = [];

    while ($row = $result->fetch_assoc()) {
        $farmers[] = $row;
    }

    echo json_encode($farmers);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

}
