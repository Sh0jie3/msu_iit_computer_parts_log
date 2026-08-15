<?php

session_start();
require_once __DIR__ . '/../backend/bootstrap.php';

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $email = trim($_POST['email']);
    $role = 'user';

    if (empty($username) || empty($password) || empty($email)) {
        $error_message = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Invalid email format.';
    } elseif (strlen($password) < 8) {
        $error_message = 'Password must be at least 8 characters long.';
    } else {
        try {
            $db = new Database();
            $conn = $db->getConnection();

            $query = 'SELECT username, email FROM users WHERE username = :username OR email = :email';
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $existing = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($existing['email'] === $email) {
                    $error_message = 'The email address is already registered.';
                } else {
                    $error_message = 'The username is already taken.';
                }
            } else {
                $query = 'INSERT INTO users (username, password, email, role) VALUES (:username, :password, :email, :role)';
                $stmt = $conn->prepare($query);
                $stmt->bindParam(':username', $username);
                $stmt->bindParam(':password', password_hash($password, PASSWORD_DEFAULT));
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':role', $role);

                if ($stmt->execute()) {
                    header('Location: login.php');
                    exit;
                }

                $error_message = 'Registration failed. Please try again.';
            }
        } catch (PDOException $e) {
            $error_message = 'Database error: ' . $e->getMessage();
        } catch (Exception $e) {
            $error_message = 'An unexpected error occurred: ' . $e->getMessage();
        }
    }
}

view('register', compact('error_message'));
