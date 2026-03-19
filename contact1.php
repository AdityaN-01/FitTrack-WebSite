<?php

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

// // Include PHPMailer files
// require 'PHPMailer/src/Exception.php';
// require 'PHPMailer/src/PHPMailer.php';
// require 'PHPMailer/src/SMTP.php';
// require 'db.php';

// // Create a database connection
// $conn = new mysqli($host, $user, $password, $database);

// // Check database connection
// if ($conn->connect_error) {
//     die("Database connection failed: " . $conn->connect_error);
// }

// // Process form submission
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $user = trim($_POST['user']);
//     $message = trim($_POST['message']);

//     // Validate input
//     if (empty($user) || empty($message)) {
//         die("All fields are required.");
//     }

//     // Fetch user's email from the `gym_reg` table
//     $stmt = $conn->prepare("SELECT email FROM register WHERE username = ?");

//     $stmt->bind_param("s", $user);
//     $stmt->execute();
//     $stmt->bind_result($email);
//     $stmt->fetch();
//     $stmt->close();

//     // Check if email exists for the provided username
//     if (!$email) {
//         die("User not found in the database.");
//     }

//     // Store the message in the `contact_messages` table
//     $stmt = $conn->prepare("INSERT INTO contact_messages (user, email, message, created_at) VALUES (?, ?, ?, NOW())");
//     $stmt->bind_param("sss", $user, $email, $message);

//     if ($stmt->execute()) {
//         // Send email using PHPMailer
//         $mail = new PHPMailer(true);

//         try {
//             // SMTP Configuration
//             $mail->isSMTP();
//             $mail->Host       = 'smtp.gmail.com';
//             $mail->SMTPAuth   = true;
//             $mail->Username   = 'fitnessplatform@gmail.com'; // 🔴 Your Gmail
//             $mail->Password   = 'ejhynuckzuksbpss';   // 🔴 Your App Password (NOT Gmail password)
//             $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
//             $mail->Port       = 587;
//             $mail->SMTPDebug  = 0;  // Disable debug mode for production

//             // Sender & Recipient
//             $mail->setFrom('fitnessplatform@gmail.com', 'FitnessPlatform Support');
//             $mail->addAddress($email, $user); // Send email to user

//             // Email Content
//             $mail->isHTML(true);
//             $mail->Subject = "Thank You for Contacting Us!";
//             $mail->Body = "Dear $user,<br><br>
//             Thank you for reaching out to <b>Fitness Platform</b>!<br><br>
//             We have received your message:<br><br>
//             <blockquote><b>$message</b></blockquote><br>
//             We will get back to you as soon as possible.<br><br>
//             Best Regards,<br>
//             <b>Fitness Platform Support Team</b>";

//             // Send Email
//             if ($mail->send()) {
//                 echo "<script>alert('Message sent successfully! Redirecting...'); window.location.href='index.html';</script>";
//                 exit();
//             } else {
//                 die("Email sending failed.");
//             }
//         } catch (Exception $e) {
//             die("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
//         }
//     } else {
//         die("Error: " . $stmt->error);
//     }
// }

// $conn->close();

///////////////start

session_start(); // Start session

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'db.php';

// Create a database connection
$conn = new mysqli($host, $user, $password, $database);

// Check database connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['user']);
    $message = trim($_POST['message']);

    // Validate input
    if (empty($user) || empty($message)) {
        die("All fields are required.");
    }

    // Fetch user's email from the `users` table
    $stmt = $conn->prepare("SELECT email FROM users WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->bind_result($email);
    $stmt->fetch();
    $stmt->close();

    // Check if email exists for the provided username
    if (!$email) {
        die("User not found in the database.");
    }

    // Store the message in the `contacts` table
    $stmt = $conn->prepare("INSERT INTO contacts (user, email, message, submitted_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $user, $email, $message);

    if ($stmt->execute()) {
        // Send email using PHPMailer
        $mail = new PHPMailer(true);

        try {
            // SMTP Configuration
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'fitnessplatform@gmail.com'; // ✅ Your Gmail
            $mail->Password   = 'ejhynuckzuksbpss'; // ✅ Use Gmail App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // ✅ Use SSL
            $mail->Port       = 465; // ✅ Use Port 465

            // Fix SSL verification issues (Temporary)
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            // Sender & Recipient
            $mail->setFrom('fitnessplatform@gmail.com', 'FitnessPlatform Support');
            $mail->addAddress($email, $user); // Send email to user

            // Email Content
            $mail->isHTML(true);
            $mail->Subject = "Thank You for Contacting Us!";
            $mail->Body = "Dear $user,<br><br>
            Thank you for reaching out to <b>Fitness Platform</b>!<br><br>
            We have received your message:<br><br>
            <blockquote><b>$message</b></blockquote><br>
            We will get back to you as soon as possible.<br><br>
            Best Regards,<br>
            <b>Fitness Platform Support Team</b>";

            // Send Email
            if ($mail->send()) {
                $_SESSION['message'] = "Message sent successfully!";
                header("Location: index.html");
                exit();
            } else {
                die("Email sending failed.");
            }
        } catch (Exception $e) {
            die("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        }
    } else {
        die("Error: " . $stmt->error);
    }
}

$conn->close();

?>
