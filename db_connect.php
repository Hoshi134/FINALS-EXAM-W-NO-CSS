<?php
// Configuration for the database connection
$host = "localhost";
$db_name = "canteen_db";
$username = "root"; // Default XAMPP/WAMP username
$password = "";     // Default XAMPP/WAMP password

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    // Set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully"; // Uncomment for testing connection
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Start a session for user management
session_start();
?>