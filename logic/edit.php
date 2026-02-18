<?php
session_start();
include('db.php'); // Database connection
include('header.php'); 
include('footer.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login page if not authenticated
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch current user details
$sql = "SELECT username, role FROM users WHERE id = :user_id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = trim($_POST['roles']);

    // Hash the password before storing it
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    try {
        // Update user details in the database
        $update_sql = "UPDATE users SET username = :username, password = :password, role = :role WHERE id = :user_id";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bindParam(':username', $username);
        $update_stmt->bindParam(':password', $hashed_password);
        $update_stmt->bindParam(':role', $role);
        $update_stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);

        if ($update_stmt->execute()) {
            echo "<script>alert('Profile updated successfully!'); window.location.href='edit.php';</script>";
        } else {
            echo "<script>alert('Error updating profile. Please try again.');</script>";
        }
    } catch (PDOException $e) {
        echo "Database Error: " . $e->getMessage();
    }
}
?>    

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="shortcut icon" href="media/coffeelogo.ico">
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">Menu</div>
        <ul>
            <li><a href="checkrole.php">Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Header -->
    <?php forHeader();?>

    <!-- Profile Form -->
    <div id="profile-container">
        <h2>Edit Profile</h2>
        <form id="profile-form" method="POST" action="">
            <label for="username" class="profile-label">Username:</label>
            <input type="text" id="username" name="username" class="profile-input" value="<?= htmlspecialchars($user['username']); ?>" required>

            <label for="password" class="profile-label">New Password:</label>
            <input type="password" id="password" name="password" class="profile-input" required>

            <label for="roles" class="profile-label">Role:</label>
            <select id="roles" name="roles" class="profile-input" required>
                <option value="member" <?= ($user['role'] == 'member') ? 'selected' : ''; ?>>Member</option>
                <option value="admin" <?= ($user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
            </select>

            <button type="submit" id="profile-save-btn">Save Changes</button>
        </form>
    </div>

    <!-- Footer -->
    <?php forFooter();?>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById("sidebar");
            sidebar.classList.toggle("active");
        }
    </script>

</body>

</html>
