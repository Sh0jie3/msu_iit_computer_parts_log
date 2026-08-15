<?php

class Database
{
    private $host = 'localhost';
    private $db_name = 'msu_iit_computer_parts_log';
    private $username = 'root';
    private $password = '';
    public $conn;

    public function getConnection()
    {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                'mysql:host=' . $this->host . ';dbname=' . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            http_response_code(503);
            echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Database unavailable</title>';
            echo '<style>body{font-family:system-ui,sans-serif;max-width:640px;margin:3rem auto;padding:0 1rem;line-height:1.5}code{background:#f4f4f4;padding:.15rem .35rem;border-radius:4px}</style>';
            echo '</head><body>';
            echo '<h1>Database unavailable</h1>';
            echo '<p>MySQL is not running or could not be reached on <code>localhost:3306</code>.</p>';
            echo '<p><strong>Details:</strong> ' . htmlspecialchars($exception->getMessage()) . '</p>';
            echo '<h2>Fix</h2><ol>';
            echo '<li>Install <a href="https://www.apachefriends.org/">XAMPP</a> (or MySQL/MariaDB).</li>';
            echo '<li>Start the <strong>MySQL</strong> service from XAMPP Control Panel.</li>';
            echo '<li>Import <code>database/msu_iit_computer_parts_log.sql</code> in phpMyAdmin.</li>';
            echo '<li>Update credentials in <code>backend/config/Database.php</code> if needed.</li>';
            echo '<li>Run the app from <code>public/</code>: <code>php -S localhost:8000</code></li>';
            echo '</ol></body></html>';
            exit;
        }

        return $this->conn;
    }
}
