<?php
// db.php - Database connection
$host = 'localhost';           // Keep this as localhost if using XAMPP
$dbname = 'cafe'; // Replace with your actual database name
$user = 'root';                 // Use 'root' if you're using XAMPP by default
$pass = '';                     // Empty password for XAMPP by default

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

?>
