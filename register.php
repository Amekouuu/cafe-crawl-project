<?php
// register.php - User Registration
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role']; // Get the role from the form

    // Check if username already exists
    $checkStmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $checkStmt->execute([$username]);

    if ($checkStmt->rowCount() > 0) {
        echo "<script>alert('Username already exists. Please try again.'); window.location.href='register.php';</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        if ($stmt->execute([$username, $password, $role])) {
            echo "<script>alert('Registration successful! Redirecting to login...'); window.location.href='login.php';</script>";
        } else {
            echo "<script>alert('Registration failed. Please try again.');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class ="login-body">

<div class="login-box">
    <div class="form-box">
        <h2>Register</h2>
        <form action="register.php" method="POST">  <!-- Add action and method -->
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" placeholder="Enter username" required>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter password" required>
            </div>

            <div class="form-group">
                <label for="role">Role:</label>
                <select id="role" name="role" required>
                <option value="member">Member</option>
                <option value="admin">Admin</option>
                </select>
            </div>

            <button type="submit" class="btn">Register</button>

            <p>Already have an account? <a href="login.php">Login here</a></p>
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