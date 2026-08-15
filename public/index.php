<?php

session_start();
require_once __DIR__ . '/../backend/bootstrap.php';

$db = db();

$search = isset($_GET['search']) ? $_GET['search'] : '';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

$stmt = $db->prepare('CALL SearchItems(:searchTerm, :userId, :isAdmin)');
$stmt->bindParam(':searchTerm', $search, PDO::PARAM_STR);
$stmt->bindParam(':userId', $user_id, PDO::PARAM_INT);
$stmt->bindParam(':isAdmin', $is_admin, PDO::PARAM_BOOL);
$stmt->execute();

view('index', compact('search', 'stmt'));
