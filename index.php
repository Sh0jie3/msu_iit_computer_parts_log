<?php
session_start();
require_once 'Database.php';
require_once 'Item.php';

$database = new Database();
$db = $database->getConnection();
$item = new Item($db);

// Handle search filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// Prepare and execute the stored procedure
$stmt = $db->prepare("CALL SearchItems(:searchTerm, :userId, :isAdmin)");
$stmt->bindParam(':searchTerm', $search, PDO::PARAM_STR);
$stmt->bindParam(':userId', $user_id, PDO::PARAM_INT);
$stmt->bindParam(':isAdmin', $is_admin, PDO::PARAM_BOOL);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MSU IIT Computer Parts Log</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="container header-container">
            <div class="logo-container">
                <img src="logo.png" alt="MSU IIT Logo" class="logo">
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
            <h1 class="page-title">Inventory Items</h1>
            <!-- Button Container -->
            <div class="button-container">
                <a href="index.php" class="btn">View Items</a>
                <?php if (isset($_SESSION['username'])): ?>
                    <a href="add_item.php" class="btn">Add Item</a>
                <?php endif; ?>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="view_users.php" class="btn">View Users</a>
                <?php endif; ?>
            </div>
            
            <!-- Search Form -->
            <form method="get" action="index.php" class="search-form">
                <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>" class="search-input">
                <input type="submit" value="Search" class="btn search-btn">
            </form>

            <!-- Items Table -->
            <?php if ($stmt && $stmt->rowCount() > 0): ?>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Quantity</th>
                            <th>Description</th>
                            <th>Borrowed By</th>
                            <th>Borrowed Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['type']); ?></td>
                                <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                                <td><?php echo htmlspecialchars($row['description']); ?></td>
                                <td><?php echo htmlspecialchars($row['borrowed_by_username']); ?></td>
                                <td><?php echo htmlspecialchars($row['date_borrowed']); ?></td>
                                <td>
                                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin' || isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['borrowed_by']): ?>
                                        <a href="edit_item.php?id=<?php echo htmlspecialchars($row['item_id']); ?>" class="btn action-btn">
                                            Edit
                                        </a>
                                        <a href="delete_item.php?id=<?php echo htmlspecialchars($row['item_id']); ?>" class="btn action-btn" onclick="return confirm('Are you sure you want to delete this item?');">
                                            Delete
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-items">No items found. Try adjusting your search or adding a new item.</p>
            <?php endif; ?>
        </main>
    </div>

    <script src="js/scripts.js" defer></script>
</body>
</html>