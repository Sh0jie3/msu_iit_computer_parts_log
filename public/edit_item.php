<?php

session_start();
require_once __DIR__ . '/../backend/bootstrap.php';

$database = new Database();
$db = $database->getConnection();
$item = new Item($db);

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$item_id = isset($_GET['id']) ? (int) $_GET['id'] : null;
if (!$item_id) {
    echo 'Invalid item ID.';
    exit;
}

$itemDetails = $item->readSingle($item_id);
if (!$itemDetails) {
    echo "<script>alert('Item not found.'); window.location.href='index.php';</script>";
    exit;
}

$currentUserId = $_SESSION['user_id'];
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

if (!$isAdmin && (int) $itemDetails['borrowed_by'] !== (int) $currentUserId) {
    echo "<script>alert('You do not have permission to edit this item.'); window.location.href='index.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_item'])) {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];

    if ($item->update($item_id, $name, $type, $quantity, $description)) {
        header('Location: index.php');
        exit;
    }

    echo "<script>alert('Failed to update item.');</script>";
}

view('edit_item', compact('item_id', 'itemDetails'));
