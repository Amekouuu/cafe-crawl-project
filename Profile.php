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

    <!-- Overlay Section (Hero) -->
    <section class="hero">
        <div class="overlay"></div>
        <div class="content">
            <h1>discover</h1>
            <h1>real coffee,</h1>
            <h1>near holy angel university</h1>
            <a href="discover.php" class="cta-button">Visit Us!</a>
        </div>
    </section>

    <!-- Extended Info Section -->
    <div class="extended-info-container">
        <div class="extended-info">
            <section class="extended-info" id="extended-info">
                <div class="text">
                    <section class="explore-headertext">
                        <a href="https://www.angelescity.gov.ph/" target="_blank">Explore Angeles City</a>
                    </section>
                    <p>Angeles City, located in Pampanga, Philippines, is known for its vibrant culture, rich history,
                        and booming food scene. The city is home to a variety of trendy cafes that cater to both locals
                        and tourists. These cafes offer a mix of international flavors and local Kapampangan delicacies,
                        creating unique culinary experiences. Whether you're looking for a quiet spot to enjoy a coffee
                        or a chic venue to try artisanal pastries, the cafe culture in Angeles City reflects the city’s
                        blend of modernity and tradition.</p>
                </div>
                <div class="video-container">
                    <video autoplay muted controls class="extended-video">
                        <source src="media/invideo_index.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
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
