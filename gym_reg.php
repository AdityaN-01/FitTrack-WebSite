<?php
require 'db.php'; // Ensure this file correctly sets up $conn

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Debugging: Print received POST data
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";

    // Validate input data
    if (isset($_POST['name'], $_POST['email'], $_POST['gymName'], $_POST['paymentMethod'])) {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $gymName = trim($_POST['gymName']);
        $paymentMethod = trim($_POST['paymentMethod']);

        // Insert into database
        $sql = "INSERT INTO registrations (name, email, gym_name, payment_method) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ssss", $name, $email, $gymName, $paymentMethod);
            if ($stmt->execute()) {
                // echo "<script>alert('Registration successful!'); window.location.href='index.html';</script>";
                header("Location: index.html");
                exit();
            } else {
                echo "Database Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "SQL Error: " . $conn->error;
        }
    } else {
        echo "Error: Missing form data.";
    }
}

$conn->close();
?>




<!-- CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    gym_name VARCHAR(100) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
); -->