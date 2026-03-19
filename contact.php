 <?php

// require 'db.php';

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $user = mysqli_real_escape_string($conn, $_POST['user']);
//     $email = mysqli_real_escape_string($conn, $_POST['email']);
//     $message = mysqli_real_escape_string($conn, $_POST['message']);

//     // Email validation
//     if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
//         echo "Invalid email format";
//         exit();
//     }

//     // Insert message into the database
//     $sql = "INSERT INTO contact_messages (user, email, message) VALUES ('$user', '$email', '$message')";

//     if ($conn->query($sql) === TRUE) {
//         // echo "Message sent successfully!";
//         header("Location: index.html");
//         exit();
//     } else {
//         echo "Error: " . $sql . "<br>" . $conn->error;
//     }
// }


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'db.php';

// Create a database connection
$conn = new mysqli($servername, $username, $password, $dbname);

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

    // Fetch user's email from the database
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

    // Store the message in the database
    $stmt = $conn->prepare("INSERT INTO contact_messages (user, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $user, $email, $message);

    if ($stmt->execute()) {
        // Send email using PHPMailer
        $mail = new PHPMailer(true);

        try {
            // SMTP Configuration
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'fitnessplatform@gmail.com'; // 🔴 Your Gmail
            $mail->Password   = 'ejhynuckzuksbpss';   // 🔴 Your App Password (NOT Gmail password)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->SMTPDebug  = 0;  // Disable debug mode for production

            // Sender & Recipient
            $mail->setFrom('fitnessplatformgmail.com', 'Fitness Platform Support');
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
                echo "<script>alert('Message sent successfully! Redirecting...'); window.location.href='index.html';</script>";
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

// Close database connection
$conn->close();

?>

