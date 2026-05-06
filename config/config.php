<?php
$host = "sql305.infinityfree.com";
$username = "if0_41845317";
$password = "M01zks7p0ogdC";
$database = "if0_41845317_grain_system";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<?php
$servername = "localhost";
$username = "root";
$password = ""; // XAMPP default
$dbname = "grain_mill"; // <- must match the database you just created

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>