<?php partial('head', ['pageTitle' => 'Login']); ?>
<?php partial('header'); ?>

<div class="container main-container">
    <main>
        <div class="page-header text-center">
            <h1 class="page-title">Login</h1>
            <p class="page-subtitle page-subtitle-centered">Sign in to manage inventory items.</p>
        </div>
        <div class="form-container">
            <?php if (!empty($error_message)): ?>
                <p class="error-message"><?php echo htmlspecialchars($error_message); ?></p>
            <?php endif; ?>
            <form method="post" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autocomplete="username">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                </div>
                <input type="submit" value="Sign In" class="btn btn-block">
            </form>
            <div class="form-footer">
                Don't have an account? <a href="register.php">Create one</a>
            </div>
        </div>
    </main>
</div>

<?php partial('footer', ['includeScripts' => false]); ?>
