<?php
// backend/config.php

$host = '127.0.0.1';
$db   = 'eventops_db';
$user = 'root'; // Default XAMPP username
$pass = '';     // Default XAMPP password is empty

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // In production, save to log file and throw generic error message
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
