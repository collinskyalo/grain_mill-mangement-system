<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/config.php");

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($full_name) || empty($email) || empty($password)) {
        echo json_encode([
            "success" => false,
            "message" => "All fields are required."
        ]);
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO admins (full_name, email, password) VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo json_encode([
            "success" => false,
            "message" => "SQL Error: " . $conn->error
        ]);
        exit;
    }

    $stmt->bind_param("sss", $full_name, $email, $hashed_password);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Admin account created successfully."
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Failed to create account."
        ]);
    }

    $stmt->close();
}
?>