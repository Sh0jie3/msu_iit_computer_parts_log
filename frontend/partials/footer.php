    <footer class="site-footer">
        <div class="container">
            <strong>MSU IIT</strong> Computer Parts Log System
        </div>
    </footer>

    <?php if (!isset($includeScripts) || $includeScripts): ?>
        <script src="<?php echo asset('js/scripts.js'); ?>" defer></script>
    <?php endif; ?>
    <?php if (!empty($extraScripts)): ?>
        <?php echo $extraScripts; ?>
    <?php endif; ?>
</body>
</html>
