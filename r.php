<!-- <?php
session_start();
$conn = new mysqli("localhost", "root", "", "user_system");

if ($conn->connect_error) {
    die("Database connection failed.");
}

$username = $_POST["username"];
$email = $_POST["email"];
$password = $_POST["password"];
$confirm_password = $_POST["confirm_password"];

// Validate input
if ($password !== $confirm_password) {
    $_SESSION['message'] = "Passwords do not match!";
    $_SESSION['message_type'] = "error";
    header("Location: i.php");
    exit();
}

$hashed_password = password_hash($password, PASSWORD_BCRYPT);

$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $hashed_password);

if ($stmt->execute()) {
    $_SESSION['message'] = "Registration successful! Please log in.";
    $_SESSION['message_type'] = "success";
} else {
    $_SESSION['message'] = "Email already exists!";
    $_SESSION['message_type'] = "error";
}

$stmt->close();
$conn->close();
header("Location: i.php");
exit();
?> -->
