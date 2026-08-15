<?php partial('head', ['pageTitle' => 'Edit Profile']); ?>
<?php partial('header', ['showSettingsDropdown' => true]); ?>

<div class="container main-container">
    <main>
        <div class="page-header">
            <h1 class="page-title">Edit Profile</h1>
            <p class="page-subtitle">Update your account information.</p>
        </div>
        <div class="button-container">
            <a href="index.php" class="btn back-btn">← Back to Items</a>
        </div>

        <div class="form-container">
            <form method="post" action="edit_profile.php">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($userData['username']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($userData['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password" placeholder="Leave blank to keep current password">
                </div>
                <input type="submit" value="Save Profile" class="btn btn-block">
            </form>
        </div>
    </main>
</div>

<?php partial('footer'); ?>
