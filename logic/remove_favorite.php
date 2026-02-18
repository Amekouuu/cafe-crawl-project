<?php
session_start();
require 'db.php'; // Connect to the database

// Debugging: Check if the request is coming in
file_put_contents("debug_log.txt", print_r($_POST, true), FILE_APPEND);

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized request"]);
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cafe_name'])) {
    $cafe_name = $_POST['cafe_name'];

    try {
        $remove_favorite = $conn->prepare("DELETE FROM favorites WHERE user_id = :user_id AND cafe_name = :cafe_name");
        $remove_favorite->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $remove_favorite->bindParam(':cafe_name', $cafe_name, PDO::PARAM_STR);
        $remove_favorite->execute();

        if ($remove_favorite->rowCount() > 0) {
            echo json_encode(["status" => "removed"]);
        } else {
            echo json_encode(["error" => "Bookmark not found or already removed"]);
        }
    } catch (PDOException $e) {
        echo json_encode(["error" => "Database error: " . $e->getMessage()]);
    }
}
?>
