<?php
include('header.php');
include('footer.php');

session_start();
require 'db.php'; // Connect to the database

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if a bookmark removal request was sent via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_review'])) {
    $review_id = $_POST['delete_review'];

    try {
        $delete_review = $conn->prepare("DELETE FROM reviews WHERE review_id = :review_id AND user_id = :user_id");
        $delete_review->bindParam(':review_id', $review_id, PDO::PARAM_INT);
        $delete_review->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $delete_review->execute();

        if ($delete_review->rowCount() > 0) {
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["message" => "Review not found or already deleted."]);
        }
        exit;
    } catch (PDOException $e) {
        echo json_encode(["message" => "Database error: " . $e->getMessage()]);
        exit;
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cafe_name'])) {
    $cafe_name = $_POST['cafe_name'];

    try {
        $remove_favorite = $conn->prepare("DELETE FROM favorites WHERE user_id = :user_id AND cafe_name = :cafe_name");
        $remove_favorite->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $remove_favorite->bindParam(':cafe_name', $cafe_name, PDO::PARAM_STR);
        $remove_favorite->execute();

        if ($remove_favorite->rowCount() > 0) {
            echo json_encode(["status" => "removed", "cafe_name" => $cafe_name]);
        } else {
            echo json_encode(["error" => "Bookmark not found"]);
        }
        exit;
    } catch (PDOException $e) {
        echo json_encode(["error" => "Database error: " . $e->getMessage()]);
        exit;
    }
}
try {
    // Fetch user data
    $user_query = $conn->prepare("SELECT username FROM users WHERE id = :id");
    $user_query->bindParam(':id', $user_id, PDO::PARAM_INT);
    $user_query->execute();
    $user_data = $user_query->fetch(PDO::FETCH_ASSOC);

    // Fetch user reviews with cafe name
    $reviews_query = $conn->prepare("SELECT reviews.review_id, reviews.review_text, cafes.cafe_name 
                                     FROM reviews 
                                     LEFT JOIN cafes ON reviews.cafe_id = cafes.id 
                                     WHERE reviews.user_id = :id");
    $reviews_query->bindParam(':id', $user_id, PDO::PARAM_INT);
    $reviews_query->execute();
    $reviews_result = $reviews_query->fetchAll(PDO::FETCH_ASSOC);

    // Fetch user favorites
    $favorites_query = $conn->prepare("SELECT cafe_name FROM favorites WHERE user_id = :id");
    $favorites_query->bindParam(':id', $user_id, PDO::PARAM_INT);
    $favorites_query->execute();
    $favorites_result = $favorites_query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Coffee Shop Ratings</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="shortcut icon" href="media/coffeelogo.ico">
</head>
<body>
    <?php forHeader(); ?>

    <div class="main-dashboard">
        <div class="welcome-message">
            <h2>Welcome, <span id="username"><?php echo htmlspecialchars($user_data['username']); ?></span>! ☕</h2>

            <section id="profile" class="my-4">
                <div class="card p-3">
                    <h4>👤 Personal Profile</h4>
                    <p><strong>Username:</strong> <?php echo htmlspecialchars($user_data['username']); ?></p>
                    <p><strong>User ID:</strong> <?php echo htmlspecialchars($user_id); ?></p>
                    <a href="edit.php" class="edit-btn">Edit Profile</a>
                </div>
            </section>

            <section id="reviews" class="my-4">
                <div class="card p-3">
                    <h4 style="text-align:center;">📝 Reviewed Cafes</h4>
                    <ul class="list-group">
                        <?php if (!empty($reviews_result)): ?>
                            <?php foreach ($reviews_result as $review): ?>
                                <li class="list-group-item" id="review-<?php echo $review['review_id']; ?>">
                                    <strong><?php echo htmlspecialchars($review['cafe_name'] ?? 'Unknown Cafe'); ?>:</strong>
                                    <?php echo htmlspecialchars($review['review_text']); ?>
                                    <button class="delete-btn" onclick="deleteReview(<?php echo $review['review_id']; ?>)">❌ Delete</button>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="list-group-item">No reviews yet.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </section>

            <section id="favorites" class="my-4">
                <div class="card p-3">
                    <h4>⭐ Favorites & Saved Shops</h4>
                    <ul class="list-group" id="favorites-list">
                        <?php foreach ($favorites_result as $favorite): ?>
                            <li class="list-group-item" id="favorite-<?php echo $favorite['cafe_name']; ?>">
                                <?php echo htmlspecialchars($favorite['cafe_name']); ?>
                                <button class="edit-btn" onclick="removeFavorite('<?php echo $favorite['cafe_name']; ?>')">Remove</button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </section>
        </div>
    </div>

    <?php forFooter(); ?>
    
    <script>
        // Function to remove a favorite via AJAX and update the DOM
        function removeFavorite(cafeName) {
            if (confirm("Are you sure you want to remove this cafe from your favorites?")) {
                fetch("member-dashboard.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: "cafe_name=" + encodeURIComponent(cafeName)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === "removed") {
                        // Remove the favorite from the list in the DOM
                        const favoriteItem = document.getElementById("favorite-" + cafeName);
                        favoriteItem.remove();
                        alert("✅ Cafe removed from favorites!");
                    } else {
                        alert("❌ " + data.error);
                    }
                })
                .catch(error => console.error("Error removing favorite."));
            }
        }

        // Function to delete a review
        function deleteReview(reviewId) {
            if (confirm("Are you sure you want to delete this review?")) {
                fetch("member-dashboard.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: "delete_review=" + reviewId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === "success") {
                        document.getElementById("review-" + reviewId).remove();
                        alert("✅ Review deleted successfully!");
                    } else {
                        alert("❌ " + data.message);
                    }
                })
                .catch(error => console.error("Error deleting review."));
            }
        }

        function toggleSidebar() {
            const sidebar = document.getElementById("sidebar");
            sidebar.classList.toggle("active");
        }
    </script>
    
</body>
</html>

