<?php
include_once 'Database.php';

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $email = trim($_POST['email']);
    // Force normal users to be created with 'user' role
    $role = 'user';

    // Basic validation
    if (empty($username) || empty($password) || empty($email)) {
        $error_message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format.";
    } elseif (strlen($password) < 8) {
        $error_message = "Password must be at least 8 characters long.";
    } else {
        try {
            $db = new Database();
            $conn = $db->getConnection();
            
            // Check if the username or email already exists
            $query = "SELECT username, email FROM users WHERE username = :username OR email = :email";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $existing = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($existing['email'] === $email) {
                    $error_message = "The email address is already registered.";
                } else {
                    $error_message = "The username is already taken.";
                }
            } else {
                // Register user
                $query = "INSERT INTO users (username, password, email, role) VALUES (:username, :password, :email, :role)";
                $stmt = $conn->prepare($query);
                $stmt->bindParam(':username', $username);
                $stmt->bindParam(':password', password_hash($password, PASSWORD_DEFAULT));
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':role', $role);

                if ($stmt->execute()) {
                    header("Location: login.php");
                    exit();
                } else {
                    $error_message = "Registration failed. Please try again.";
                }
            }
        } catch (PDOException $e) {
            $error_message = "Database error: " . $e->getMessage();
        } catch (Exception $e) {
            $error_message = "An unexpected error occurred: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="container header-container">
            <div class="logo-container">
                <a href="index.php"><img src="logo.png" alt="MSU IIT Logo" class="logo"></a>
                <span class="brand-text">Computer Parts Log System</span>
            </div>
        </div>
    </header>

    <div class="container main-container">
        <main>
            <h1 class="page-title">Create Account</h1>
            <div class="form-container">
                <?php if (!empty($error_message)) : ?>
                    <p class="error-message"><?php echo htmlspecialchars($error_message); ?></p>
                <?php endif; ?>
                <form method="post" action="">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                    
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                    
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>

                    <input type="submit" value="Register">
                </form>
                <p class="text-center"><a href="login.php">Already have an account? Login</a></p>
            </div>
        </main>
    </div>
</body>
</html>