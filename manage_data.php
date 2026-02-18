<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];

    if ($action == "edit_user") {
        $id = $_POST['id'];
        $newUsername = $_POST['username'];
        $stmt = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
        $stmt->execute([$newUsername, $id]);
        echo "User updated successfully!";
    }

    if ($action == "delete_user") {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        echo "User deleted successfully!";
    }


    // DELETE REVIEW
    if ($action == "delete_review") {
        $id = $_POST['id'];

        $stmt = $conn->prepare("DELETE FROM reviews WHERE user_id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            echo "Review deleted successfully!";
        } else {
            echo "Error: Review not deleted.";
        }
    }

    // REMOVE FAVORITE
    if ($action == "remove_favorite") {
        $id = $_POST['id'];

        $stmt = $conn->prepare("DELETE FROM favorites WHERE user_id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            echo "Favorite removed successfully!";
        } else {
            echo "Error: Favorite not removed.";
        }
    }
}
?>
