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
    <?php forHeader();?>

    <!-- Overlay Section (Hero) -->
    <section class="hero">
        <div class="overlay"></div>
        <div class="content">
            <h1>Discover</h1>
            <h1>Real coffee,</h1>
            <h1>near Holy Angel University</h1>
            <a href="Discover.php" class="cta-button">Visit Us!</a>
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
    <?php forFooter();?>

    <!-- Sidebar Toggle Script -->
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById("sidebar");
        sidebar.classList.toggle("active");
    }
</script>
</body>

</html>
