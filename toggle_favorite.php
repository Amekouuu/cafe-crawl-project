<?php
session_start();
include 'db.php'; // Database connection

$user_id = $_SESSION['user_id']; // Assume user is logged in
$cafe_name = $_POST['cafe_name'];

if (!$user_id || !$cafe_name) {
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

// Check if the cafe is already bookmarked
$stmt = $conn->prepare("SELECT fav_id FROM favorites WHERE user_id = ? AND cafe_name = ?");
$stmt->execute([$user_id, $cafe_name]);
$favorite = $stmt->fetch();

if ($favorite) {
    // Remove from favorites
    $stmt = $conn->prepare("DELETE FROM favorites WHERE fav_id = ?");
    $stmt->execute([$favorite['fav_id']]);
    echo json_encode(['status' => 'removed']);
} else {
    // Add to favorites
    $stmt = $conn->prepare("INSERT INTO favorites (user_id, cafe_name) VALUES (?, ?)");
    $stmt->execute([$user_id, $cafe_name]);
    echo json_encode(['status' => 'added']);
}
?>