<?php
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self'; object-src 'none';");



session_start();
require '../config.php'; // Database connection
require '../encryption.php';

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


$user_id = $_SESSION['user_id'];


// Fetch user details
$stmt = $mysqli->prepare("SELECT firstname, lastname, address, mobile, email, username FROM users WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("❌ User not found.");
}
$decrypted_username = "";
if (isset($_GET['user'])) {
    $encrypted_username = urldecode($_GET['user']); // Decode from URL
    $decrypted_username = decryptData($encrypted_username); // Decrypt the username

    if ($decrypted_username === false) {
        $decrypted_username = "Invalid or corrupted data!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 20px;
        }
        .profile-container {
            background: white;
            padding: 20px;
            max-width: 400px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #333;
        }
        p {
            font-size: 16px;
            color: #666;
        }
        .logout-btn {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 20px;
            background: red;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="profile-container">
    <h2>User Profile</h2>
    <p><strong>First Name:</strong> <?php echo htmlspecialchars($user['firstname']); ?></p>
    <p><strong>Last Name:</strong> <?php echo htmlspecialchars($user['lastname']); ?></p>
    <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
    <p><strong>Mobile Number:</strong> <?php echo htmlspecialchars($user['mobile']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>

</body>
</html>
