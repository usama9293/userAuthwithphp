<?php
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self'; object-src 'none';");


session_start();
require '../encryption.php';



require '../config.php'; // Database connection




if (!isset($mysqli)) {
    die("❌ Database connection not established.");
}
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");
header("Content-Security-Policy: default-src 'self'; script-src 'self'; object-src 'none';");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $address = $_POST['address'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Password confirmation check
    if ($password !== $confirm_password) {
        die("❌ Passwords do not match.");
    }

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Check if username or email already exists
    $stmt = $mysqli->prepare("SELECT * FROM users WHERE username=? OR email=?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        die("❌ Username or Email already exists.");
    }

    // Insert into user table
    $stmt = $mysqli->prepare("INSERT INTO users (firstname, lastname, address, mobile, email, username, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $firstname, $lastname, $address, $mobile, $email, $username, $hashed_password);

    if ($stmt->execute()) {
        $encrypted_username = encryptData($username);
        $encoded_username = urlencode($encrypted_username); // Ensure it's URL-safe
        
        echo "✅ Registration successful! Redirecting to login...";
        header("refresh:2; url=login.php?user=" . $encoded_username); 
        exit();
    }


    $stmt->close();
}

$mysqli->close();
?>
