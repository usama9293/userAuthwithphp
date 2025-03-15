<?php
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self'; object-src 'none';");

session_start();
ob_start(); // Start output buffering to avoid header issues
require '../config.php'; // Ensure correct path

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if user exists
    $stmt = $mysqli->prepare("SELECT user_id, username, password FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            // ✅ Login successful → Start session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];

            // Insert login details into the new login table
            $insertStmt = $mysqli->prepare("INSERT INTO login (user_id) VALUES (?)");
            $insertStmt->bind_param("i", $user['user_id']);
            $insertStmt->execute();
            $insertStmt->close();

            // Redirect to profile page
            header("Location: profile.php");
            echo "<script>window.location.href='profile.php';</script>"; // Fallback
            exit();
        } else {
            $error = "❌ Invalid password!";
        }
    } else {
        $error = "❌ User not found!";
    }

    $stmt->close();
}

$mysqli->close();
ob_end_flush(); // Flush output buffer
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        padding: 0;
        transition: background-color 0.3s ease;
    }

    .login-container {
        background: white;
        padding: 25px;
        max-width: 350px;
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .login-container:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }

    h2 {
        color: #333;
        text-align: center;
        margin-bottom: 20px;
    }

    input {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ddd;
        border-radius: 5px;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    input:focus {
        border-color: blue;
        box-shadow: 0 0 8px rgba(0, 0, 255, 0.3);
        outline: none;
    }

    button {
        background: blue;
        color: white;
        border: none;
        padding: 10px;
        width: 100%;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    button:hover {
        background: darkblue;
        transform: scale(1.05);
    }

    button:active {
        transform: scale(0.95);
    }

    .error {
        color: red;
        font-size: 14px;
        text-align: center;
        margin-top: 10px;
    }

    .sign-btn {
        background: green;
        color: white;
        border: none;
        padding: 10px;
        width: 100%;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .sign-btn:hover {
        background: darkgreen;
        transform: scale(1.05);
    }

    .sign-btn:active {
        transform: scale(0.95);
    }

    /* Optional: Add a fade-in animation for the container */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .login-container {
        animation: fadeIn 0.5s ease-out;
    }
</style>
</head>
<body>

<div class="login-container">
    <h2>Login</h2>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST" action="login.php">
    <input type="text" name="username" placeholder="Username" autocomplete="off" required>
    <input type="password" name="password" placeholder="Password" autocomplete="off" required>
    <button type="submit">Login</button>
</form>

<br>

<p>Don't have an account? Sign up</p>

<!-- Separate form for Sign Up -->
<form action="signup.php" method="GET">
    <button class="sign-btn" type="submit">Sign Up</button>
</form>
</div>

</body>
</html>
