<?php partial('head', ['pageTitle' => 'Register']); ?>
<?php partial('header'); ?>

<div class="container main-container">
    <main>
        <div class="page-header text-center">
            <h1 class="page-title">Create Account</h1>
            <p class="page-subtitle page-subtitle-centered">Register to borrow and manage computer parts.</p>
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
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required autocomplete="email">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="new-password" minlength="8">
                </div>
                <input type="submit" value="Create Account" class="btn btn-block">
            </form>
            <div class="form-footer">
                Already have an account? <a href="login.php">Sign in</a>
            </div>
        </div>
    </main>
</div>

<?php partial('footer', ['includeScripts' => false]); ?>
