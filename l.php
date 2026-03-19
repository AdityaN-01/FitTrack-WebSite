<!-- <?php
session_start();
$conn = new mysqli("localhost", "root", "", "user_system");

if ($conn->connect_error) {
    die("Database connection failed.");
}

$email = $_POST["email"];
$password = $_POST["password"];

$stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($id, $hashed_password);
$stmt->fetch();

if ($stmt->num_rows > 0 && password_verify($password, $hashed_password)) {
    $_SESSION['user_id'] = $id;
    header("Location: dashboard.php");
    exit();
} else {
    $_SESSION['message'] = "Invalid email or password!";
    $_SESSION['message_type'] = "error";
    header("Location: index.php");
    exit();
}

$stmt->close();
$conn->close();
?> -->