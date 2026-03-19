<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Fetch user by email
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // ✅ Ensure correct column name
        if (isset($user['password']) && password_verify($password, $user['password'])) {
            // Successful login, redirect to index.html
            header("Location: index.html");
            exit();
        } else {
            echo "<script>alert('Incorrect password. Please try again.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('No account found with that email.'); window.history.back();</script>";
    }
}

$conn->close();


// header('Content-Type: application/json');
// require 'db.php';

// $response = ["status" => "error", "message" => ""];

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $email = trim($_POST['email']);
//     $password = $_POST['password'];

//     // Check if email exists
//     $stmt = $conn->prepare("SELECT id, password_hash FROM users WHERE email = ?");
//     $stmt->bind_param("s", $email);
//     $stmt->execute();
//     $stmt->store_result();

//     if ($stmt->num_rows > 0) {
//         $stmt->bind_result($userId, $hashedPassword);
//         $stmt->fetch();

//         if (password_verify($password, $hashedPassword)) {
//             session_start();
//             $_SESSION['user_id'] = $userId;
//             $response = ["status" => "success", "message" => "Login successful! Redirecting..."];
//         } else {
//             $response["message"] = "Incorrect password.";
//         }
//     } else {
//         $response["message"] = "Email not found.";
//     }

//     $stmt->close();
//     $conn->close();
// }

// echo json_encode($response);
?>


