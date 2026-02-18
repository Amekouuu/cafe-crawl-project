<?php
session_start();
require 'db.php';  // Ensure this file connects to your database

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $review = trim($_POST['review']);
    $rating = intval($_POST['rating']);

    if (empty($review) || $rating < 1 || $rating > 5) {
        echo json_encode(['success' => false, 'message' => 'Invalid review or rating.']);
        exit();
    }

    try {
        // Insert review into the database
        $stmt = $conn->prepare("INSERT INTO reviews (user_id, review_text, rating) VALUES (:user_id, :review, :rating)");
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':review', $review, PDO::PARAM_STR);
        $stmt->bindParam(':rating', $rating, PDO::PARAM_INT);
        $stmt->execute();

        // Fetch the newly added review to display it dynamically
        $review_id = $conn->lastInsertId();

        echo json_encode([
            'success' => true,
            'review_id' => $review_id,
            'review' => htmlspecialchars($review),
            'rating' => $rating,
            'username' => $_SESSION['username'] ?? 'Guest'
        ]);

    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}
?>
