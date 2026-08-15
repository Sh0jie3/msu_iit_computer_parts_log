<?php partial('head', ['pageTitle' => 'Add Item']); ?>
<?php partial('header', ['showSettingsDropdown' => true]); ?>

<div class="container main-container">
    <main>
        <div class="page-header">
            <h1 class="page-title">Add New Item</h1>
            <p class="page-subtitle">Fill in the details below to add a part to the inventory.</p>
        </div>
        <div class="button-container">
            <a href="index.php" class="btn back-btn">← Back to Items</a>
        </div>

        <div class="form-container">
            <?php if (!empty($error_message)): ?>
                <p class="error-message"><?php echo htmlspecialchars($error_message); ?></p>
            <?php endif; ?>
            <form method="post" action="add_item.php">
                <div class="form-group">
                    <label for="name">Item Name</label>
                    <input type="text" id="name" name="name" required placeholder="e.g. HDMI Cable">
                </div>
                <div class="form-group">
                    <label for="type">Type</label>
                    <select id="type" name="type" required></select>
                </div>
                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" required min="0" value="1">
                </div>
                <div class="form-group">
                    <label for="description">Description <span class="text-muted label-optional">(optional)</span></label>
                    <textarea id="description" name="description" placeholder="Brief description of the item…"></textarea>
                </div>
                <input type="submit" name="add_item" value="Add Item" class="btn btn-block">
            </form>
        </div>
    </main>
</div>

<?php
$extraScripts = <<<'HTML'
<script>
document.addEventListener('DOMContentLoaded', function() {
    fetch('api/item_types.php')
        .then(response => response.json())
        .then(data => {
            const typeSelect = document.getElementById('type');
            data.forEach(type => {
                const option = document.createElement('option');
                option.value = type;
                option.textContent = type;
                typeSelect.appendChild(option);
            });
        })
        .catch(error => console.error('Error fetching item types:', error));
});
</script>
HTML;
partial('footer', ['extraScripts' => $extraScripts]);
?>
