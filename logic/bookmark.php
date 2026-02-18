<?php
session_start();  // Start the session

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "User not logged in"]);
    exit();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once('db.php');
$user_id = $_SESSION['user_id'];
$cafe_name = $_POST['cafe_name'];

// Check if already bookmarked
$stmt = $conn->prepare("SELECT * FROM favorites WHERE user_id = ? AND cafe_name = ?");
$stmt->execute([$user_id, $cafe_name]);

if ($stmt->rowCount() > 0) {
    // Remove bookmark
    $deleteStmt = $conn->prepare("DELETE FROM favorites WHERE user_id = ? AND cafe_name = ?");
    $deleteStmt->execute([$user_id, $cafe_name]);
    echo json_encode(["status" => "removed"]);
} else {
    // Add bookmark
    $insertStmt = $conn->prepare("INSERT INTO favorites (user_id, cafe_name) VALUES (?, ?)");
    $insertStmt->execute([$user_id, $cafe_name]);
    echo json_encode(["status" => "added"]);
}
exit();
?>