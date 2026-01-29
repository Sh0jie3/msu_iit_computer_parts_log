<?php
session_start();
require_once 'Database.php';
require_once 'User.php';

// Check if the user is logged in and has admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('You do not have permission to view this page.'); window.location.href='index.php';</script>";
    exit;
}

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

// Fetch all users
$stmt = $user->readAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Users</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="container header-container">
            <div class="logo-container">
                <a href="index.php"><img src="logo.png" alt="MSU IIT Logo" class="logo"></a>
                <span class="brand-text">Computer Parts Log System</span>
            </div>
            <div class="dropdown">
                <button class="dropdown-btn" id="dropdownBtn">Settings ▾</button>
                <div class="dropdown-menu" id="dropdownMenu">
                    <?php if (isset($_SESSION['username'])): ?>
                        <a href="edit_profile.php">Edit Profile</a>
                        <a href="logout.php">Logout</a>
                    <?php else: ?>
                        <a href="login.php">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <div class="container main-container">
        <main>
            <h1 class="page-title">User Accounts</h1>
            <div class="button-container">
                <a href="index.php" class="btn back-btn">Back to Items</a>
            </div>
            
            <div class="form-container">
                <?php if ($stmt && $stmt->rowCount() > 0): ?>
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['role']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="no-items">No users found.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
    <script src="js/scripts.js" defer></script>
</body>
</html>