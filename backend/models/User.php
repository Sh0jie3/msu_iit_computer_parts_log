<?php

class User
{
    private $conn;
    private $table_name = 'users';

    public $user_id;
    public $username;
    public $email;
    public $password;
    public $role;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function readAll()
    {
        $query = 'SELECT user_id, username, email, role FROM ' . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function authenticate($username, $password)
    {
        $query = 'SELECT user_id, role, password FROM ' . $this->table_name . ' WHERE username = :username LIMIT 1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $row['password'])) {
                $this->id = $row['user_id'];
                $this->role = $row['role'];
                return true;
            }
        }

        return false;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getRole()
    {
        return $this->role;
    }

    public function readSingle($user_id)
    {
        $query = 'SELECT username, email, password FROM users WHERE user_id = :user_id';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function update($user_id, $name, $email, $password)
    {
        $query = 'UPDATE users SET username = :name, email = :email, password = :password WHERE user_id = :user_id';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':user_id', $user_id);
        return $stmt->execute();
    }
}
