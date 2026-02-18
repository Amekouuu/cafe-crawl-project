<?php
    include('header.php');
    include('footer.php');

?>    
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
    <!-- Header -->
    <?php forHeader();?>

    <div class="main-content">
        <div id="contact">
            <h2>GET IN TOUCH WITH US!</h2>
            <form class="contact-form" action="#" method="post">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="4" required></textarea>

                <button type="submit">Submit</button>
            </form>

            <h4 class="mobile tel-link">Call us: <a href="tel:814555-9608">(814) 555-9608</a></h4>

            <h4>Email us: <a href="mailto:mqalberto12@gmail.com" class="contact-email-link">Cafe Crawl</a></h4>
            <h4>Visit us here:</h4>
            <h4>#1 Holy Angel St, Angeles, 2009 Pampanga</h4>

            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3851.4596080946444!2d120.58743607487823!3d15.133083163818847!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3396f24ec2f5a1f9%3A0x5e0af8a6aaab2282!2sHoly%20Angel%20University!5e0!3m2!1sen!2sph!4v1727939206308!5m2!1sen!2sph"
                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" class="map"></iframe>
        </div>
    </div>
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById("sidebar");
        sidebar.classList.toggle("active");
    }
</script>
    <!-- Footer -->
    <?php forFooter();?>

</body>

</html>