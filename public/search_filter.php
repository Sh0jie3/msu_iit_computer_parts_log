<?php

session_start();
require_once __DIR__ . '/../backend/bootstrap.php';

$database = new Database();
$db = $database->getConnection();
$item = new Item($db);

$search = isset($_GET['search']) ? $_GET['search'] : '';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$stmt = $item->readAll($search, $user_id, $is_admin);

view('search_filter', compact('search', 'stmt'));
