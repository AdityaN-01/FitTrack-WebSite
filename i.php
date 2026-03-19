<!-- <?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f9;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 400px;
            text-align: center;
        }

        label {
            display: block;
            text-align: left;
            margin: 10px 0 5px;
        }

        input {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .error {
            color: red;
            font-size: 0.9em;
            text-align: left;
            margin-bottom: 10px;
        }

        .success {
            color: green;
            font-size: 0.9em;
            text-align: left;
            margin-bottom: 10px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .toggle {
            margin-top: 15px;
            cursor: pointer;
            color: #007bff;
        }
    </style>
</head>

<body>
    <div class="container">


        <?php if (isset($_SESSION['message'])): ?>
            <p class="<?php echo $_SESSION['message_type']; ?>"><?php echo $_SESSION['message']; ?></p>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <!-- Login Form -->
        <form id="login-form" method="POST" action="l.php">
            <h2 id="form-title">Login</h2>
            <label>Email:</label>
            <input type="email" name="email" required>
            <label>Password:</label>
            <input type="password" name="password" required>
            <button type="submit">Login</button>
        </form>

        <!-- Registration Form (Initially Hidden) -->
        <form id="register-form" method="POST" action="r.php" style="display: none;">
            <h2 id="form-title">Register</h2>
            <label>Username:</label>
            <input type="text" name="username" required>
            <label>Email:</label>
            <input type="email" name="email" required>
            <label>Password:</label>
            <input type="password" name="password" required>
            <label>Confirm Password:</label>
            <input type="password" name="confirm_password" required>
            <button type="submit">Register</button>
        </form>

        <p class="toggle" id="toggle-link">Don't have an account? Register here</p>
    </div>

    <script>
        document.getElementById("toggle-link").addEventListener("click", () => {
            document.getElementById("login-form").style.display =
                document.getElementById("login-form").style.display === "none" ? "block" : "none";
            document.getElementById("register-form").style.display =
                document.getElementById("register-form").style.display === "none" ? "block" : "none";
        });
    </script>
</body>

</html> -->
