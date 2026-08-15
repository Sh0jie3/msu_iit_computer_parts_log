<?php

session_start();
require_once __DIR__ . '/../backend/bootstrap.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('You do not have permission to view this page.'); window.location.href='index.php';</script>";
    exit;
}

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$stmt = $user->readAll();

view('view_users', compact('stmt'));
