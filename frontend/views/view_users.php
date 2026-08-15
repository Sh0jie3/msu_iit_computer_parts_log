<?php partial('head', ['pageTitle' => 'View Users']); ?>
<?php partial('header', ['showHeaderActions' => true]); ?>

<div class="container main-container">
    <main>
        <div class="page-header">
            <h1 class="page-title">User Accounts</h1>
            <p class="page-subtitle">Manage registered users and their roles in the system.</p>
        </div>

        <div class="button-container">
            <a href="index.php" class="btn back-btn">← Back to Items</a>
        </div>

        <?php if ($stmt && $stmt->rowCount() > 0): ?>
            <div class="table-card">
                <div class="table-responsive">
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
                                    <td class="col-name"><?php echo htmlspecialchars($row['username']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $row['role'] === 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                                            <?php echo htmlspecialchars($row['role']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="card empty-state">
                <p>No users found.</p>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php partial('footer'); ?>
