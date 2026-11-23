<?php
// Database connection settings (update to match your local MySQL/XAMPP setup)
define('DB_HOST', 'localhost');
define('DB_NAME', 'shopping_cart_db');
define('DB_USER', 'root');
define('DB_PASS', '');

function getConnection(): PDO {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    return new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}