<?php
session_start();
require_once 'Database.php';
require_once 'Item.php';

$database = new Database();
$db = $database->getConnection();
$item = new Item($db);

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$item_id = isset($_GET['id']) ? (int) $_GET['id'] : null;
if (!$item_id) {
    echo "Invalid item ID.";
    exit;
}

$itemDetails = $item->readSingle($item_id);
if (!$itemDetails) {
    echo "<script>alert('Item not found.'); window.location.href='index.php';</script>";
    exit;
}

$currentUserId = $_SESSION['user_id'];
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

if (!$isAdmin && (int)$itemDetails['borrowed_by'] !== (int)$currentUserId) {
    echo "<script>alert('You do not have permission to edit this item.'); window.location.href='index.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_item'])) {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];
    
    if ($item->update($item_id, $name, $type, $quantity, $description)) {
        header('Location: index.php');
        exit;
    } else {
        echo "<script>alert('Failed to update item.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item</title>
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
            <h1 class="page-title">Edit Item</h1>
            <div class="button-container">
                <a href="index.php" class="btn back-btn">Back to Items</a>
            </div>
            
            <div class="form-container">
                <?php if ($itemDetails): ?>
                    <form action="edit_item.php?id=<?php echo htmlspecialchars($item_id); ?>" method="post">
                        <label for="name">Item Name:</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($itemDetails['name']); ?>" required>
                        
                        <label for="type">Item Type:</label>
                        <select id="type" name="type" required>
                            <!-- Options will be populated with JavaScript -->
                        </select>
                        
                        <label for="quantity">Quantity:</label>
                        <input type="number" id="quantity" name="quantity" value="<?php echo htmlspecialchars($itemDetails['quantity']); ?>" required>
                        
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" required><?php echo htmlspecialchars($itemDetails['description']); ?></textarea>
                        
                        <input type="submit" name="update_item" value="Update Item">
                    </form>
                <?php else: ?>
                    <p>Item not found.</p>
                <?php endif; ?>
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
                
                typeSelect.value = "<?php echo htmlspecialchars($itemDetails['type']); ?>";
            })
            .catch(error => console.error('Error fetching item types:', error));
    });
    </script>
    <script src="js/scripts.js" defer></script>
</body>
</html>