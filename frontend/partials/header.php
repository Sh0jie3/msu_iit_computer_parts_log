<header>
    <div class="container header-container">
        <div class="logo-container">
            <a href="index.php"><img src="<?php echo asset('img/logo.png'); ?>" alt="MSU IIT Logo" class="logo"></a>
            <span class="brand-text">Computer Parts Log System</span>
        </div>
        <?php if (!empty($showHeaderActions)): ?>
            <div class="header-actions">
                <?php if (isset($_SESSION['username'])): ?>
                    <span class="user-greeting">Signed in as <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
                <?php endif; ?>
                <div class="dropdown">
                    <button class="dropdown-btn" id="dropdownBtn" aria-expanded="false" aria-haspopup="true">Settings ▾</button>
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
        <?php elseif (!empty($showSettingsDropdown)): ?>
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
        <?php endif; ?>
    </div>
</header>
