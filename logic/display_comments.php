<?php
require 'db.php';

$reviews = getReviews();

foreach ($reviews as $review) {
    echo "<div class='comment-item'>
            <strong>" . str_repeat('⭐', $review['rating']) . "</strong>
            <p>" . htmlspecialchars($review['comment']) . "</p>
            <small>" . $review['created_at'] . "</small>
          </div>";
}
?>
