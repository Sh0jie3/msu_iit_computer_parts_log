<?php

define('ROOT_PATH', dirname(__DIR__));
define('BACKEND_PATH', ROOT_PATH . '/backend');
define('FRONTEND_PATH', ROOT_PATH . '/frontend');

require_once BACKEND_PATH . '/config/Database.php';
require_once BACKEND_PATH . '/models/Item.php';
require_once BACKEND_PATH . '/models/User.php';

function asset(string $path): string
{
    return 'assets/' . ltrim($path, '/');
}

function partial(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require FRONTEND_PATH . '/partials/' . $name . '.php';
}

function view(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require FRONTEND_PATH . '/views/' . $name . '.php';
}

function db(): PDO
{
    static $connection = null;

    if ($connection === null) {
        $database = new Database();
        $connection = $database->getConnection();
    }

    return $connection;
}
