<?php
include('header.php');
include('footer.php');
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_logged_in'])) {
    header('Location: .php');
    exit();
}

require 'db.php';

// Fetch user details
$userQuery = "SELECT username, role FROM users WHERE id = ?";
$stmt = $conn->prepare($userQuery);
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$userResult = $stmt->get_result();
$user = $userResult->fetch_assoc();

// Role-based setup
if ($user['role'] === 'admin') {
    $dashboardTitle = 'Admin Dashboard';
    $dashboardMessage = 'Manage user accounts and reviews effectively.';
    $dashboardLinks = '<li><a href="admin_dashboard.php" class="dashboard-link active">Dashboard</a></li>';

    // Fetch all user reviews for admins
    $dataQuery = "SELECT users.username, reviews.cafe_name, reviews.rating, reviews.comment 
                  FROM users 
                  LEFT JOIN reviews ON users.id = reviews.user_id 
                  ORDER BY users.id";
    $dataResult = $conn->query($dataQuery);
} else {
    $dashboardTitle = 'Member Dashboard';
    $dashboardMessage = 'Explore cafes, write reviews, and save favorites!';
    $dashboardLinks = '<li><a href="member_dashboard.php" class="dashboard-link active">Home</a></li>';

    // Fetch only member's reviews
    $dataQuery = "SELECT cafe_name, rating, comment FROM reviews WHERE user_id = ?";
    $stmt = $conn->prepare($dataQuery);
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $dataResult = $stmt->get_result();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <title><?php echo $dashboardTitle; ?></title>
</head>
<body>
    <!-- Left Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">Menu</div>
        <ul>
            <?php echo $dashboardLinks; ?>
            <li><a href="profile.php">Settings</a></li>
            <li><a href="logout.php">Logout</a></li>
            <!-- Testing -->
            <li><a href="admin-dashboard.php">🚪 Admin</a></li>
        </ul>
    </div>
    <!-- Header -->
    <?php forHeader();?>

    <div class="main-dashboard">
        <div class="welcome-message">
            <h2>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h2>
            <p><?php echo $dashboardMessage; ?></p>
        </div>

        <div class="card">
            <h4>Your Details</h4>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
        </div>

        <div class="card">
            <h4><?php echo $user['role'] === 'admin' ? 'All User Reviews' : 'Your Reviews'; ?></h4>
            <table border="1" cellpadding="10">
                <tr>
                    <?php if ($user['role'] === 'admin') echo "<th>User</th>"; ?>
                    <th>Cafe</th>
                    <th>Rating</th>
                    <th>Comment</th>
                </tr>
                <?php
                while ($row = $dataResult->fetch_assoc()) {
                    echo "<tr>";
                    if ($user['role'] === 'admin') echo "<td>{$row['username']}</td>";
                    echo "<td>{$row['cafe_name']}</td>
                          <td>{$row['rating']}</td>
                          <td>{$row['comment']}</td>
                          </tr>";
                }
                ?>
            </table>
        </div>
    </div>
</body>
</html>
