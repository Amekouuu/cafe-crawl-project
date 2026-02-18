<?php
include 'db.php';
session_start();
header('Content-Type: application/json'); // Send response as JSON

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User not logged in."]);
    exit();
}

$conn = new mysqli("localhost", "root", "", "cafe");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]);
    exit();
}

// Get form data
$review = isset($_POST['review']) ? $conn->real_escape_string($_POST['review']) : '';
$rating = isset($_POST['rating']) ? intval($_POST['rating']) : 1;
$cafe_id = isset($_POST['cafe_id']) ? intval($_POST['cafe_id']) : 0;
$user_id = $_SESSION['user_id'];

if ($cafe_id > 0 && !empty($review)) {
    $sql = "INSERT INTO reviews (user_id, cafe_id, review_text) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $user_id, $cafe_id, $review);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Review submitted successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid cafe_id or empty review."]);
}

$conn->close();
?>
