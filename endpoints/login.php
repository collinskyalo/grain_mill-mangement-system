<?php
// grain_system/endpoints/login.php
include("../config/config.php");
// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);

$email = trim($input['email'] ?? '');
$password = trim($input['password'] ?? '');

header('Content-Type: application/json');

// Check if fields are provided
if (!$email || !$password) {
    echo json_encode([
        'success' => false,
        'message' => 'All fields are required.'
    ]);
    exit;
}

// Prepare SQL to fetch admin by email
$stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $admin = $result->fetch_assoc();

    // Verify password
    if (password_verify($password, $admin['password'])) {
        // Optional: start session
        session_start();
        $_SESSION['admin'] = $admin['email'];

        echo json_encode([
            'success' => true,
            'admin_name' => $admin['full_name'] ?? $admin['email']
        ]);
        exit;
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid password.'
        ]);
        exit;
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'User not found.'
    ]);
    exit;
}
?>