<?php

header('Content-Type: application/json');

include("../config/config.php");

$data = json_decode(file_get_contents("php://input"), true);

$full_name = $data['fullName'] ?? '';
$phone = $data['phone'] ?? '';
$national_id = $data['nationalId'] ?? '';
$location = $data['location'] ?? '';

if (!$full_name || !$phone || !$national_id || !$location) {
    echo json_encode([
        "success" => false,
        "message" => "All fields are required."
    ]);
    exit;
}

try {

    $stmt = $conn->prepare("INSERT INTO farmers (full_name, phone, national_id, location) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $full_name, $phone, $national_id, $location);

    $stmt->execute();

    echo json_encode([
        "success" => true,
        "message" => "Farmer registered successfully."
    ]);

} catch (mysqli_sql_exception $e) {

    if ($conn->errno == 1062) {

        echo json_encode([
            "success" => false,
            "message" => "Farmer with this phone or national ID already exists."
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Error registering farmer."
        ]);

    }

}
