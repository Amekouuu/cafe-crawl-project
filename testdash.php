<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Coffee Shop Ratings</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

    <!-- Sidebar -->
    <div class="d-flex">
        <nav class="bg-dark text-white p-3 vh-100" style="width: 250px;">
            <h3 class="text-center">☕ Dashboard</h3>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="#profile" class="nav-link text-white">👤 Profile</a></li>
                <li class="nav-item"><a href="#reviews" class="nav-link text-white">📝 My Reviews</a></li>
                <li class="nav-item"><a href="#favorites" class="nav-link text-white">⭐ Saved Shops</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="container p-4">
            <h2>Welcome, <span id="username">User</span>! ☕</h2>

            <!-- Profile Section -->
            <section id="profile" class="my-4">
                <div class="card p-3">
                    <h4>👤 Personal Profile</h4>
                    <p><strong>Name:</strong> John Doe</p>
                    <p><strong>Email:</strong> johndoe@example.com</p>
                    <button class="btn btn-primary btn-sm">Edit Profile</button>
                </div>
            </section>

            <!-- My Reviews Section -->
            <section id="reviews" class="my-4">
                <div class="card p-3">
                    <h4>📝 My Reviews</h4>
                    <ul class="list-group">
                        <li class="list-group-item">"Amazing coffee!" - Starbucks <button class="btn btn-danger btn-sm float-end">Delete</button></li>
                        <li class="list-group-item">"Cozy atmosphere." - Blue Bottle Coffee <button class="btn btn-danger btn-sm float-end">Delete</button></li>
                    </ul>
                </div>
            </section>

            <!-- Favorites & Saved Shops -->
            <section id="favorites" class="my-4">
                <div class="card p-3">
                    <h4>⭐ Favorites & Saved Shops</h4>
                    <ul class="list-group">
                        <li class="list-group-item">Starbucks <button class="btn btn-warning btn-sm float-end">Remove</button></li>
                        <li class="list-group-item">Blue Bottle Coffee <button class="btn btn-warning btn-sm float-end">Remove</button></li>
                    </ul>
                </div>
            </section>
        </div>
    </div>

</body>
</html>
