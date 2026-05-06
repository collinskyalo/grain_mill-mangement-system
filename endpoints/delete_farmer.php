<?php

header('Content-Type: application/json');
error_reporting(0);

include("../config/config.php");

/* Get farmer ID */
$id = intval($_GET['id'] ?? 0);

if (!$id) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid ID'
    ]);
    exit;
}

/* Check if farmer exists */
$stmt = $conn->prepare("SELECT id FROM farmers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$farmer = $result->fetch_assoc();

$stmt->close();

if (!$farmer) {
    echo json_encode([
        'success' => false,
        'message' => 'Farmer not found'
    ]);
    exit;
}

/* Delete related deliveries using farmer_id */
$stmt = $conn->prepare("DELETE FROM deliveries WHERE farmer_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

/* Delete related payments using farmer_id */
$stmt = $conn->prepare("DELETE FROM payments WHERE farmer_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

/* Delete farmer */
$stmt = $conn->prepare("DELETE FROM farmers WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    echo json_encode([
        'success' => true,
        'message' => 'Farmer deleted successfully'
    ]);

} else {

    echo json_encode([
        'success' => false,
        'message' => $conn->error
    ]);

}

$stmt->close();
$conn->close();

?>