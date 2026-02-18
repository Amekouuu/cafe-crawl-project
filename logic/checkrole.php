<?php
session_start();
include('header.php');
include('footer.php');

// Check login if true
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: login.php');  // Redirect to login page if not logged in
    exit();
}

require 'db.php';

// Fetch user details using PDO
$userQuery = "SELECT username, role FROM users WHERE id = :id";
$stmt = $conn->prepare($userQuery);
$stmt->bindParam(':id', $_SESSION['user_id'], PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Check user role
$user_role = $user['role']; // Get role from the query result

// Redirect based on the user role
if ($user_role == 'admin') {
    // If user is admin, redirect to admin dashboard
    header("Location: admin-dashboard.php");
    exit();  
} else {
    // If user is not admin, redirect to member dashboard
    header("Location: member-dashboard.php");
    exit();  
}

?>
