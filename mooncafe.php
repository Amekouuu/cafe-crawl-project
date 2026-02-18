<?php
include('header.php');
include('footer.php');
require 'db.php';  // Include database connection

$flavors = [
    ["name" => "Matcha Ice Cream", "image" => "media/matcha.png"],
    ["name" => "Egg Sandwhich", "image" => "media/egg sanwhich.png"],
    ["name" => "Fish & Chips", "image" => "media/fishchips.png"],
    ["name" => "Salted Egg Pasta", "image" => "media/saltedpasta.png"],
    ["name" => "Hot Mint Mocha", "image" => "media/mint.png"],
    ["name" => "Egg Toast & Fries", "image" => "media/toast.png"]
];

session_start();
$userId = $_SESSION['user_id'] ?? null;

// Handle Review Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review'])) {
    if ($userId) {
        $reviewText = trim($_POST['review']);
        $rating = intval($_POST['rating']);
        $cafeName = "Moon Cafe"; // Ensure consistency

        try {
            // Check if the cafe exists or insert it
            $checkCafe = $conn->prepare("SELECT id FROM cafes WHERE cafe_name = :cafe_name");
            $checkCafe->bindParam(':cafe_name', $cafeName, PDO::PARAM_STR);
            $checkCafe->execute();
            $cafe = $checkCafe->fetch(PDO::FETCH_ASSOC);

            if ($cafe) {
                $cafe_id = $cafe['id'];
            } else {
                // Insert new cafe if it doesn't exist
                $insertCafe = $conn->prepare("INSERT INTO cafes (cafe_name) VALUES (:cafe_name)");
                $insertCafe->bindParam(':cafe_name', $cafeName, PDO::PARAM_STR);
                $insertCafe->execute();
                $cafe_id = $conn->lastInsertId();
            }

            // Insert the review
            $insertReview = $conn->prepare("
                INSERT INTO reviews (user_id, cafe_id, review_text, rating, created_at)
                VALUES (:user_id, :cafe_id, :review_text, :rating, NOW())
            ");
            $insertReview->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $insertReview->bindParam(':cafe_id', $cafe_id, PDO::PARAM_INT);
            $insertReview->bindParam(':review_text', $reviewText, PDO::PARAM_STR);
            $insertReview->bindParam(':rating', $rating, PDO::PARAM_INT);
            $insertReview->execute();

            // Redirect to prevent form resubmission
            header("Location: {$_SERVER['PHP_SELF']}?review=success");
            exit();
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "<script>alert('Please log in to submit a review.');</script>";
    }
}

// Fetch existing reviews
$reviews = [];
try {
    $fetchReviews = $conn->prepare("
        SELECT reviews.review_text, reviews.rating, reviews.created_at, users.username
        FROM reviews
        JOIN users ON reviews.user_id = users.id
        WHERE reviews.cafe_id = (SELECT id FROM cafes WHERE cafe_name = 'Moon Cafe')
        ORDER BY reviews.created_at DESC
    ");
    $fetchReviews->execute();
    $reviews = $fetchReviews->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!-- Include Bookmark JavaScript -->
<script src="scripts/script.js"></script>
    <script>
        window.userId = <?php echo isset($userId) ? $userId : 'null'; ?>;
        // Safely embed PHP session variable into JavaScript
        const userId = <?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'null'; ?>;
        console.log("User ID:", userId);  // Check if userId is being output correctly
    </script>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discover Real Coffee, Near Holy Angel University</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="shortcut icon" href="media/coffeelogo.ico">
</head>

<body>
    <!-- Left Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">Menu</div>
        <ul>
            <li><a href="checkrole.php">Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
            <!-- Testing -->
        </ul>
    </div>
    <?php forHeader();?>

    <!-- Main Content -->
    <section class="main-content">

        <div class="cafe-image-section">
            <h1>Moon Cafe</h1>
            <a href="#" onclick="openModal('media/mooncafe-inside.jpg')"><img src="media/mooncafe-inside.jpg"
                    alt="Inside Moon Cafe"></a>
            <h2>Photo courtesy of Moon Cafe</h2>

            <p>Experience the cozy charm of Moon Café in Angeles City, Pampanga! This minimalist, Korean-inspired café offers a serene atmosphere with its clean white walls, smooth concrete flooring, and natural light—perfect for coffee lovers and K-drama fans alike. Indulge in specialty coffee, refreshing drinks, and delightful desserts. Whether you're here to chill, work, or catch up with friends, Moon Café is your go-to spot.
            </p>

            <!-- Divider -->
            <hr class="social-divider">
            <h2>Check out their socials</h2>

            <!-- Socials -->
            <div class="socials">
                <a href="https://www.facebook.com/mooncafeph" target="_blank" class="social-icon facebook-icon">
                    <img src="https://cdn.jsdelivr.net/npm/lucide-static/icons/facebook.svg" alt="Facebook">
                </a>
                <a href="https://www.instagram.com/mooncafeph/" target="_blank" class="social-icon instagram-icon">
                    <img src="https://cdn.jsdelivr.net/npm/lucide-static/icons/instagram.svg" alt="Instagram">
                </a>
                <div class="review-section">
                <h2>Leave a Review</h2>
                <form id="review-form" method="POST">
                    <label for="review">Review:</label>
                    <textarea id="review" name="review" required></textarea>

                    <label for="rating">Rating:</label>
            <select name="rating" id="rating" required>
                <option value="5">⭐⭐⭐⭐⭐</option>
                <option value="4">⭐⭐⭐⭐</option>
                <option value="3">⭐⭐⭐</option>
                <option value="2">⭐⭐</option>
                <option value="1">⭐</option>
            </select>

                    <br>
                    <button type="submit">Submit Review</button>
                </form>
            </div>
        </div>

    <section id="reviews" class="card">
        <h4>🌟 Reviews</h4>
        <ul class="list-group" id="review-list">
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $review): ?>
                    <li class="list-group-item">
                        <div class="review-header">
                            <strong><?php echo htmlspecialchars($review['username']); ?>:</strong>
                            <span class="rating">⭐ <?php echo $review['rating']; ?>/5</span>
                        </div>
                        <p><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                        <small>Posted on: <?php echo date("F j, Y, g:i a", strtotime($review['created_at'])); ?></small>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="list-group-item">No reviews yet. Be the first to review!</li>
            <?php endif; ?>
        </ul>
    </section>
</div>
                    <div class="reviews-list" id="review-list">
                        <!-- Reviews will be loaded here dynamically -->
                    </div>
                </div>
                    </div>
            
        </div>
        <div class="container">
    <div class="content">
        <!-- Your existing content here -->
    </div>

                </div>
                    </div>
            
        </div>
            </div>


        </div>

        <div class="flavors-section">
            <h2>Try These Flavors</h2>
            <table class="flavors-table">
                <?php for ($i = 0; $i < count($flavors); $i += 3): ?>
                <tr>
                    <?php for ($j = 0; $j < 3; $j++): ?>
                        <?php if (isset($flavors[$i + $j])): ?>
                            <td>
                                <a href="#" onclick="openModal('<?php echo $flavors[$i + $j]['image']; ?>')">
                                    <img src="<?php echo $flavors[$i + $j]['image']; ?>" alt="<?php echo $flavors[$i + $j]['name']; ?>">
                                </a>
                                <p><?php echo $flavors[$i + $j]['name']; ?></p>
                            </td>
                        <?php endif; ?>
                    <?php endfor; ?>
                </tr>
                <?php endfor; ?>
            </table>
        <p class="hours-info">Open daily from 9:00 AM to 1:00 AM.</p>
        <p class="address-info">
            <a href="https://www.google.com/maps/place/Moon+Cafe/@15.1625366,120.5574189,17z/data=!4m15!1m8!3m7!1s0x3396f299ff4e0c7b:0x62d41798f34e9af2!2sMadiera+St,+Angeles,+Pampanga!3b1!8m2!3d15.1625366!4d120.5574189!16s%2Fg%2F1tdyhr34!3m5!1s0x3396f3cab2a8e465:0x295a60a365981a5f!8m2!3d15.1622592!4d120.5566667!16s%2Fg%2F11mvyq76_w?entry=ttu&g_ep=EgoyMDI1MDMxOS4yIKXMDSoJLDEwMjExNDU1SAFQAw%3D%3D" target="_blank">
            📍 Visit us at Madeira Street, Riverside Subdivision, Amsic, Angeles, Pampanga.
            </a>
        </p>

        </div>
        

        <!-- Bookmark button-->
        <div class="bookmark-container">
        <button class="bookmark-btn" data-cafe-name="Moon Cafe">☆ Add to Favorites</button>
        </div>
    </section>

    <!-- Modal Structure for Full-Screen Image Display -->
    <div id="image-modal" class="modal">
        <span class="close" onclick="closeModal()">&times;</span>
        <img class="modal-content" id="modal-image">
    </div>

    <!-- Footer -->
    <?php forFooter();?>
</body>

</html>
