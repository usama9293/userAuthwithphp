<?php

$hostname = 'localhost'; // Localhost for XAMPP
$username = 'root'; // Default username for XAMPP
$password = ''; // No password for XAMPP by default
$database = 'aih_a3'; // Your database name

// Create connection
$mysqli = new mysqli($hostname, $username, $password, $database);

// Check connection
if ($mysqli->connect_error) {
    die("❌ Connection failed: " . $mysqli->connect_error);
}
?>
