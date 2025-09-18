<?php
// Enable error reporting for debugging (remove in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";  // Change if your host specifies otherwise (e.g., mysql.rehanacademy.net)
$username = "uxp2tzs9hrqjd";
$password = "ddmb1bzrxjkd";
$dbname = "dbujx6xdb9kfo0";  // Fixed: Added "db" prefix based on your details

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // For debugging: Output error (server might hide it)
    error_log("Connection failed: " . $conn->connect_error);  // Logs to server error file
    die("DB Connection Error: " . $conn->connect_error . " (Check cPanel error logs for details)");
}

// Set charset to avoid issues
$conn->set_charset("utf8mb4");
?>