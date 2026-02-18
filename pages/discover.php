<?php
    include('header.php');
    include('footer.php');

    $cafes = [
        [
            "name" => "Huan Cafe",
            "link" => "huan.php",
            "image" => "media/huan.jfif",
            "alt" => "Huan Cafe"
        ],
        [
            "name" => "Singku Cafe",
            "link" => "singku.php",
            "image" => "media/singku.jpg",
            "alt" => "Singku Cafe"
        ],
        [
            "name" => "Hubspot Coffee",
            "link" => "hubspot.php",
            "image" => "media/hub.jpg",
            "alt" => "Hubspot Coffee"
        ],
        [
            "name" => "Moon Cafe",
            "link" => "mooncafe.php",
            "image" => "media/mooncafe.jpg",
            "alt" => "Moon Cafe"
        ],
        [
            "name" => "Dsptchco",
            "link" => "dsptch.php",
            "image" => "media/Dsptchco.jpg",
            "alt" => "Dsptchco"
        ],
        [
            "name" => "Lilim",
            "link" => "lilim.php",
            "image" => "media/lilim.jpg",
            "alt" => "Lilim"
        ],
        [
            "name" => "Siglo Poblacion",
            "link" => "pobla.php",
            "image" => "media/poblacion.jpg",
            "alt" => "Siglo Poblacion"
        ],
        [
            "name" => "But First, Coffee",
            "link" => "first.php",
            "image" => "media/first.jpg",
            "alt" => "But First, Coffee"
        ],
        [
            "name" => "The Coffee Lab & Lounge",
            "link" => "coffeelab.php",
            "image" => "media/coffeelab.jpg",
            "alt" => "The Coffee Lab & Lounge"
        ],
    ];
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
    

    <!-- Overlay Section (Hero) -->
    <section class="hero">
        <div class="overlay"></div>
        <div class="content">
            <h1>Timeless cafés</h1>
            <h1>for you to discover</h1>
        </div>
    </section>

    <div class="main-content">
        <!-- Featured Section -->
        <section id="featured-cafe">
            <?php foreach ($cafes as $cafe): ?>  <!-- Loop through the cafes array -->
                <div class="cafe-item">
                    <a href="<?= $cafe['link']; ?>">
                        <img src="<?= $cafe['image']; ?>" alt="<?= $cafe['alt']; ?>" class="shape" />
                        <h3><?= $cafe['name']; ?></h3>
                    </a>
                </div>
            <?php endforeach; ?>
        </section>
    </div>

    <!-- Footer -->
    <?php forFooter();?>

</body>

</html>