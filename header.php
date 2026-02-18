<?php
function forHeader() {
    echo <<<HTML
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
            <!-- Left Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">Menu</div>
        <ul>
            <li><a href="checkrole.php">Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
            <!-- Testing -->
        </ul>
    </div>
    </header>
    HTML;
}
?>
