<?php
require_once 'config.php';

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
    // Ensure Persian collation connection
    $pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_persian_ci");
    
} catch (\PDOException $e) {
    // In production, log this and show a friendly error
    die("Database Connection Failed: " . $e->getMessage());
}
