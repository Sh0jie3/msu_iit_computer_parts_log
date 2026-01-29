<?php
session_start();
require_once 'Database.php';
require_once 'User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $user->readSingle($user_id);
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        // If password field is empty, use the current password
        if (empty($password)) {
            $password = $userData['password'];
        } else {
            $password = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($user->update($user_id, $name, $email, $password)) {
            echo "<script>alert('Profile updated successfully.'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Failed to update profile.');</script>";
        }
    }
} else {
    echo "<script>alert('No user logged in.'); window.location.href='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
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
            <h1 class="page-title">Edit Profile</h1>
            <div class="button-container">
                <a href="index.php" class="btn back-btn">Back to Items</a>
            </div>
            
            <div class="form-container">
                <form method="post" action="edit_profile.php">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($userData['username']); ?>" required>
                    
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($userData['email']); ?>" required>
                    
                    <label for="password">Password (leave blank to keep current password):</label>
                    <input type="password" id="password" name="password">
                    
                    <input type="submit" value="Update Profile">
                </form>
            </div>
        </main>
    </div>
    <script src="js/scripts.js" defer></script>
</body>
</html>