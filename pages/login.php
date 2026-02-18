<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query to check if the user exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_logged_in'] = true; // This marks the user as logged in

        // Redirect based on the user's role
        if ($user['role'] === 'admin') {
            header('Location: admin-dashboard.php');  // Redirect to admin dashboard
        } else {
            header('Location: member-dashboard.php');  // Redirect to user dashboard
        }
        exit();
    } else {
        // If login fails
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">

<div class="login-box">
    <div class="form-box">
        <h2>Login</h2>

        <?php if (!empty($error)): ?>
            <p style="color: red;"><?= $error ?></p>
        <?php endif; ?>

        <form action="login.php" method="POST">  
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" placeholder="Enter username" required>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter password" required>
            </div>

            <button type="submit" class="btn">Login</button>

            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </form>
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

</body>
</html>
