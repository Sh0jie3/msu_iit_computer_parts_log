<?php
session_start();
require_once 'Database.php';
require_once 'Item.php';

$database = new Database();
$db = $database->getConnection();
$item = new Item($db);
$error_message = '';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_item'])) {
    $name = trim($_POST['name']);
    $type = trim($_POST['type']);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0]
    ]);
    $description = trim($_POST['description']);
    $borrowed_by = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    $borrowed_date = null;

    if ($name === '' || $type === '' || $quantity === false) {
        $error_message = 'Please fill in all required fields with valid values.';
    } else {
        if ($item->create($name, $type, $quantity, $description, $borrowed_by, $borrowed_date)) {
            header('Location: index.php');
            exit;
        } else {
            $error_message = 'Failed to add item. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item</title>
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
            <h1 class="page-title">Add New Item</h1>
            <div class="button-container">
                <a href="index.php" class="btn back-btn">Back to Items</a>
            </div>
            
            <div class="form-container">
                <?php if (!empty($error_message)) : ?>
                    <p class="error-message"><?php echo htmlspecialchars($error_message); ?></p>
                <?php endif; ?>
                <form method="post" action="add_item.php">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>
                    
                    <label for="type">Type:</label>
                    <select id="type" name="type" required>
                        <!-- Options will be populated with JavaScript -->
                    </select>
                    
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" required>
                    
                    <label for="description">Description:</label>
                    <textarea id="description" name="description"></textarea>
                    
                    <input type="submit" name="add_item" value="Add Item" class="btn">
                </form>
            </div>
        </main>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        fetch('item_types.php')
            .then(response => response.json())
            .then(data => {
                const typeSelect = document.getElementById('type');
                data.forEach(type => {
                    const option = document.createElement('option');
                    option.value = type;
                    option.textContent = type;
                    typeSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error fetching item types:', error));
    });
    </script>
    <script src="js/scripts.js" defer></script>
</body>
</html>