<?php

session_start();
require_once __DIR__ . '/../backend/bootstrap.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($user->authenticate($username, $password)) {
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['role'] = $user->getRole();
        $_SESSION['username'] = $username;
        header('Location: index.php');
        exit;
    }

    $error_message = 'Invalid credentials';
}

view('login', compact('error_message'));
