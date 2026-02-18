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
    <?php
    session_start();
    require 'db.php'; // Include database connection

    // Admin authentication check
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        echo "Access Denied. Only admins can access this page.";
        exit();
    }
    $user_id = $_SESSION['user_id'];

    try {
        // Fetch admin user data
        $user_query = $conn->prepare("SELECT username FROM users WHERE id = :id");
        $user_query->bindParam(':id', $user_id, PDO::PARAM_INT);
        $user_query->execute();
        $user_data = $user_query->fetch(PDO::FETCH_ASSOC);

        if (!$user_data) {
            echo "Error: User not found.";
            exit();
        }

        // Fetch all users
        $users_query = $conn->prepare("SELECT id, username FROM users");
        $users_query->execute();
        $users_data = $users_query->fetchAll(PDO::FETCH_ASSOC);

        // Fetch all reviews (using user_id)
        $all_reviews_query = $conn->prepare("SELECT user_id, cafe_name, review_text FROM reviews");
        $all_reviews_query->execute();
        $all_reviews_data = $all_reviews_query->fetchAll(PDO::FETCH_ASSOC);

        // Fetch all favorites (using user_id)
        $all_favorites_query = $conn->prepare("SELECT user_id, cafe_name FROM favorites");
        $all_favorites_query->execute();
        $all_favorites_data = $all_favorites_query->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        exit();
    }
    ?>

   <!-- Left Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">Menu</div>
        <ul>
            <li><a href="checkrole.php">Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Top Bar -->
    <header class="navbar">
        <div class="sidebar-toggle" onclick="toggleSidebar()">☰</div>
        <div class="logo">
            <img src="media/coffeelogo.png" alt="Logo">
        </div>
        <div class="search-bar tablet-desktop">
            <input type="text" placeholder="Search...">
        </div>
        <nav class="nav-links tablet-desktop">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="discover.php">Discover</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>

    <!-- DASHBOARD CONTENT -->
    <div class="main-dashboard">
        <div class="welcome-message">
            <h2>Welcome, <span id="username"><?php echo htmlspecialchars($user_data['username']); ?></span>! ☕</h2>

            <!-- Profile Section -->
            <section id="profile" class="my-4">
                <div class="card p-3">
                    <h4>👥 All Users</h4>
                    <table>
                        <tr><th>ID</th><th>Username</th><th>Actions</th></tr>
                        <?php foreach ($users_data as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['id']); ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td>
                                    <button onclick="editUser (<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')">Edit</button>
                                    <button onclick="deleteUser (<?php echo $user['id']; ?>)">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </section>

            <!-- My Reviews Section -->
            <section id="reviews" class="my-4">
                <div class="card p-3">
                    <h4>📝 All Reviews</h4>
                    <table>
                        <tr><th>User ID</th><th>Cafe Name</th><th>Review</th><th>Actions</th></tr>
                        <?php foreach ($all_reviews_data as $review): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($review['user_id']); ?></td>
                                <td><?php echo htmlspecialchars($review['cafe_name']); ?></td>
                                <td><?php echo htmlspecialchars($review['review_text']); ?></td>
                                <td>
                                    <button onclick="editReview(<?php echo $review['user_id']; ?>, '<?php echo addslashes(htmlspecialchars($review['review_text'])); ?>')">Edit</button>
                                    <button onclick="deleteReview(<?php echo $review['user_id']; ?>)">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </section>

            <!-- Favorites & Saved Shops -->
            <section id="favorites" class="my-4">
                <div class="card p-3">
                    <h4>⭐ All Favorites</h4>
                    <table>
                        <tr><th>User ID</th><th>Cafe Name</th><th>Actions</th></tr>
                        <?php foreach ($all_favorites_data as $favorite): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($favorite['user_id']); ?></td>
                                <td><?php echo htmlspecialchars($favorite['cafe_name']); ?></td>
                                <td><button onclick="removeFavorite(<?php echo $favorite['user_id']; ?>)">Remove</button></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="social">
            <a href="#"><img src="media/fb.png" alt="fb logo" /></a>
            <a href="#"><img src="media/ig.png" alt="ig logo" /></a>
            <a href="#"><img src="media/tg.png" alt="tg logo" /></a>
        </div>
    </footer>

    <!-- Sidebar Toggle Script -->
    <script src="scripts/script.js"></script>
</body>
</html>