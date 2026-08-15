<?php

session_start();
require_once __DIR__ . '/../backend/bootstrap.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('No user logged in.'); window.location.href='index.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $user->readSingle($user_id);
$userData = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($password)) {
        $password = $userData['password'];
    } else {
        $password = password_hash($password, PASSWORD_DEFAULT);
    }

    if ($user->update($user_id, $name, $email, $password)) {
        echo "<script>alert('Profile updated successfully.'); window.location.href='index.php';</script>";
        exit;
    }

    echo "<script>alert('Failed to update profile.');</script>";
}

view('edit_profile', compact('userData'));
