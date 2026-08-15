<?php partial('head', ['pageTitle' => 'Search Items']); ?>
<?php partial('header', ['showSettingsDropdown' => true]); ?>

<div class="container main-container">
    <main>
        <h1 class="page-title">Search Results</h1>
        <div class="button-container">
            <a href="index.php" class="btn">View Items</a>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="view_users.php" class="btn">View Users</a>
                <a href="add_item.php" class="btn">Add Item</a>
            <?php endif; ?>
        </div>

        <form method="get" action="search_filter.php" class="search-form">
            <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>" class="search-input">
            <input type="submit" value="Search" class="btn search-btn">
        </form>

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
                                <?php if ((isset($_SESSION['role']) && $_SESSION['role'] === 'admin') || (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['borrowed_by'])): ?>
                                    <a href="edit_item.php?id=<?php echo htmlspecialchars($row['item_id']); ?>" class="btn action-btn">
                                        <img src="<?php echo asset('img/edit_icon.png'); ?>" alt="Edit" style="width: 24px; height: 24px;">
                                    </a>
                                    <a href="delete_item.php?id=<?php echo htmlspecialchars($row['item_id']); ?>" class="btn action-btn" onclick="return confirm('Are you sure you want to delete this item?');">
                                        <img src="<?php echo asset('img/delete_icon.png'); ?>" alt="Delete" style="width: 24px; height: 24px;">
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-items">No items found. Try a different search.</p>
        <?php endif; ?>
    </main>
</div>

<?php partial('footer'); ?>
