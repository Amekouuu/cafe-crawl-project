<?php
session_start();
include 'db.php';

header("Content-Type: application/json");

if (!isset($_GET['user_id'], $_GET['cafe_name'])) {
    echo json_encode(["bookmarked" => false]);
    exit;
}

$user_id = $_GET['user_id'];
$cafe_name = $_GET['cafe_name'];

$stmt = $conn->prepare("SELECT favorite_id FROM favorites WHERE user_id = ? AND cafe_name = ?");
$stmt->execute([$user_id, $cafe_name]);
$bookmarked = $stmt->fetch() ? true : false;

echo json_encode(["bookmarked" => $bookmarked]);
?>
