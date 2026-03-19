<?php
$servername = "localhost";
$username = "root";  // Default for XAMPP
$password = "";  // Default for XAMPP
$dbname = "gym_reg1";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// if ($conn->connect_error) {
//     die(json_encode(["status" => "error", "message" => "Database connection failed: " . $conn->connect_error]));
// }
?>
