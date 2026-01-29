<?php
session_start();
require_once 'Database.php';
require_once 'Item.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$item = new Item($db);

$item_id = (int) $_GET['id'];
$itemDetails = $item->readSingle($item_id);

if (!$itemDetails) {
    echo "<script>alert('Item not found.'); window.location.href='index.php';</script>";
    exit;
}

$currentUserId = $_SESSION['user_id'];
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

if (!$isAdmin && (int)$itemDetails['borrowed_by'] !== (int)$currentUserId) {
    echo "<script>alert('You do not have permission to delete this item.'); window.location.href='index.php';</script>";
    exit;
}

if ($item->delete($item_id)) {
    header("Location: index.php");
    exit;
} else {
    echo "<script>alert('Failed to delete item.'); window.location.href='index.php';</script>";
}
?>
