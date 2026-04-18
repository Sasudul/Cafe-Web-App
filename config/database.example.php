<?php
// Database connection configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'shp');
define('DB_USER', 'root');
define('DB_PASS', '');

function getDBConnection() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
            // Connect without database first to ensure it exists
            $pdo_init = new PDO($dsn, DB_USER, DB_PASS);
            $pdo_init->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Create the database if it doesn't exist
            $pdo_init->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
            
            // Connect to actual database
            $dsn_db = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn_db, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    return $pdo;
}
