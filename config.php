<?php
// Database credentials
$host = "localhost";
$db_name = "futurepath_db"; // Make sure this matches the name in phpMyAdmin
$username = "root";          // Default for XAMPP
$password = "";              // Default for XAMPP (usually empty)

try {
    // We use PDO for better security and flexibility
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    
    // Set error mode so we can see if something goes wrong
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Optional: echo "Connected successfully"; 
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>