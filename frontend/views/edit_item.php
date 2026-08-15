<?php partial('head', ['pageTitle' => 'Edit Item']); ?>
<?php partial('header', ['showSettingsDropdown' => true]); ?>

<div class="container main-container">
    <main>
        <div class="page-header">
            <h1 class="page-title">Edit Item</h1>
            <p class="page-subtitle">Update the details for this inventory item.</p>
        </div>
        <div class="button-container">
            <a href="index.php" class="btn back-btn">← Back to Items</a>
        </div>

        <div class="form-container">
            <?php if ($itemDetails): ?>
                <form action="edit_item.php?id=<?php echo htmlspecialchars($item_id); ?>" method="post">
                    <div class="form-group">
                        <label for="name">Item Name</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($itemDetails['name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="type">Item Type</label>
                        <select id="type" name="type" required></select>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="number" id="quantity" name="quantity" value="<?php echo htmlspecialchars($itemDetails['quantity']); ?>" required min="0">
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" required><?php echo htmlspecialchars($itemDetails['description']); ?></textarea>
                    </div>
                    <input type="submit" name="update_item" value="Save Changes" class="btn btn-block">
                </form>
            <?php else: ?>
                <p class="no-items">Item not found.</p>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php
$selectedType = htmlspecialchars($itemDetails['type'] ?? '', ENT_QUOTES);
$extraScripts = <<<HTML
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
            typeSelect.value = "{$selectedType}";
        })
        .catch(error => console.error('Error fetching item types:', error));
});
</script>
HTML;
partial('footer', ['extraScripts' => $extraScripts]);
?>
