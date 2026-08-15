<?php partial('head', ['pageTitle' => 'MSU IIT Computer Parts Log']); ?>
<?php partial('header', ['showHeaderActions' => true]); ?>

<div class="container main-container">
    <main>
        <div class="page-header">
            <h1 class="page-title">Inventory Items</h1>
            <p class="page-subtitle">Browse, search, and manage computer parts in the MSU IIT inventory.</p>
        </div>

        <div class="toolbar">
            <div class="toolbar-actions">
                <a href="index.php" class="btn btn-secondary">View Items</a>
                <?php if (isset($_SESSION['username'])): ?>
                    <a href="add_item.php" class="btn">Add Item</a>
                <?php endif; ?>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="view_users.php" class="btn btn-secondary">View Users</a>
                <?php endif; ?>
            </div>

            <form method="get" action="index.php" class="search-form" role="search">
                <label for="search" class="sr-only">Search items</label>
                <input type="text" id="search" name="search" placeholder="Search by name, type, or description…" value="<?php echo htmlspecialchars($search); ?>" class="search-input">
                <input type="submit" value="Search" class="btn search-btn">
            </form>
        </div>

        <?php if ($stmt && $stmt->rowCount() > 0): ?>
            <div class="table-card">
                <div class="table-responsive">
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Qty</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Borrowed By</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                <?php
                                    $isBorrowed = !empty($row['borrowed_by_username']);
                                    $canEdit = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin')
                                        || (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['borrowed_by']);
                                ?>
                                <tr>
                                    <td class="col-name"><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><span class="badge badge-type"><?php echo htmlspecialchars($row['type']); ?></span></td>
                                    <td class="col-quantity"><?php echo htmlspecialchars($row['quantity']); ?></td>
                                    <td class="col-description">
                                        <?php if (!empty($row['description'])): ?>
                                            <span class="truncate" title="<?php echo htmlspecialchars($row['description']); ?>">
                                                <?php echo htmlspecialchars($row['description']); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($isBorrowed): ?>
                                            <span class="badge badge-borrowed">Borrowed</span>
                                        <?php else: ?>
                                            <span class="badge badge-available">Available</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo $isBorrowed ? htmlspecialchars($row['borrowed_by_username']) : '<span class="text-muted">—</span>'; ?>
                                    </td>
                                    <td class="col-date">
                                        <?php echo !empty($row['date_borrowed']) ? htmlspecialchars($row['date_borrowed']) : '<span class="text-muted">—</span>'; ?>
                                    </td>
                                    <td class="col-actions">
                                        <?php if ($canEdit): ?>
                                            <div class="action-group">
                                                <a href="edit_item.php?id=<?php echo htmlspecialchars($row['item_id']); ?>" class="btn btn-secondary btn-sm">Edit</a>
                                                <a href="delete_item.php?id=<?php echo htmlspecialchars($row['item_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="card empty-state">
                <div class="empty-state-icon" aria-hidden="true">📦</div>
                <p>No items found<?php echo $search ? ' matching your search' : ''; ?>.</p>
                <?php if (isset($_SESSION['username'])): ?>
                    <a href="add_item.php" class="btn">Add Your First Item</a>
                <?php else: ?>
                    <a href="login.php" class="btn">Login to Add Items</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php partial('footer'); ?>
