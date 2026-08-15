<?php

session_start();
require_once __DIR__ . '/../backend/bootstrap.php';

$database = new Database();
$db = $database->getConnection();
$item = new Item($db);
$error_message = '';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_item'])) {
    $name = trim($_POST['name']);
    $type = trim($_POST['type']);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0],
    ]);
    $description = trim($_POST['description']);
    $borrowed_by = (int) $_SESSION['user_id'];
    $borrowed_date = null;

    if ($name === '' || $type === '' || $quantity === false) {
        $error_message = 'Please fill in all required fields with valid values.';
    } elseif ($item->create($name, $type, $quantity, $description, $borrowed_by, $borrowed_date)) {
        header('Location: index.php');
        exit;
    } else {
        $error_message = 'Failed to add item. Please try again.';
    }
}

view('add_item', compact('error_message'));
