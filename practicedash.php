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
    <!-- Left Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">Menu</div>
        <ul>
            <li><a href="index.php">🏠 Home</a></li>
            <li><a href="discover.php">🔍 Discover</a></li>
            <li><a href="contact.php">📞 Contact</a></li>
            <li><a href="profile.php">👤 Profile</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Top Bar -->
    <header class="navbar">
        <!-- Sidebar Toggle Button -->
        <div class="sidebar-toggle" onclick="toggleSidebar()">☰</div>

        <!-- Logo -->
        <div class="logo">
            <img src="media/coffeelogo.png" alt="Logo">
        </div>

        <!-- Desktop Layout -->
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
        <nav class="bg-dark" style="width: 250px;">
            <h3 class="dash-header">☕ Dashboard</h3>
            <ul class="nav flex-column">
                <li class="dashboard"><a href="#profile" class="dashboard-link">👤 Profile</a></li>
                <li class="dashboard"><a href="#reviews" class="dashboard-link">📝 My Reviews</a></li>
                <li class="dashboard"><a href="#favorites" class="dashboard-link">⭐ Saved Shops</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="welcome-message">
            <h2>Welcome, <span id="username">User</span>! ☕</h2>

            <!-- Profile Section -->
            <section id="profile" class="my-4">
                <div class="card p-3">
                    <h4>👤 Personal Profile</h4>
                    <p><strong>Name:</strong> John Doe</p>
                    <p><strong>Email:</strong> johndoe@example.com</p>
                    <button class="btn">Edit Profile</button>
                </div>
            </section>

            <!-- My Reviews Section -->
            <section id="reviews" class="my-4">
                <div class="card p-3">
                    <h4>📝 My Reviews</h4>
                    <ul class="list-group">
                        <li class="list-group-item">"Amazing coffee!" - Starbucks <button class="btn">Delete</button></li>
                        <li class="list-group-item">"Cozy atmosphere." - Blue Bottle Coffee <button class="btn ">Delete</button></li>
                    </ul>
                </div>
            </section>

            <!-- Favorites & Saved Shops -->
            <section id="favorites" class="my-4">
                <div class="card p-3">
                    <h4>⭐ Favorites & Saved Shops</h4>
                    <ul class="list-group">
                        <li class="list-group-item">Starbucks <button class="btn">Remove</button></li>
                        <li class="list-group-item">Blue Bottle Coffee <button class="btn">Remove</button></li>
                    </ul>
                </div>
            </section>
        </div>
    </div>
    <!-- Footer -->
    <footer class="footer">
        <div class="social">
            <a href="https://www.facebook.com/mickoa12/" target="_blank"><img src="media/fb.png" alt="fb logo" /></a>
            <a href="https://www.instagram.com/amekouuu_/" target="_blank"><img src="media/ig.png" alt="ig logo" /></a>
            <a href="https://telegram.org/" target="_blank"><img src="media/tg.png" alt="tg logo" /></a>
        </div>
        <nav class="footer-nav">
            <a href="https://www.facebook.com/mickoa12/" target="_blank">Facebook</a>
            <a href="https://www.instagram.com/amekouuu_/" target="_blank">Instagram</a>
            <a href="https://telegram.org/" target="_blank">Telegram</a>
        </nav>
        <p>Copyright 2024. Owned by Cafe Crawl PH</p>
    </footer>

    <!-- Sidebar Toggle Script -->
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById("sidebar");
        sidebar.classList.toggle("active");
    }
</script>
</body>

</html>
