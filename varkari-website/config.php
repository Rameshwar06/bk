<?php
// Database configuration (for future use)
define('DB_HOST', 'localhost');
define('DB_NAME', 'varkari_sampradaya');
define('DB_USER', 'root');
define('DB_PASS', '');

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set character encoding
header('Content-Type: text/html; charset=utf-8');

// Start session
session_start();

// Database connection function (for future use)
function getDBConnection() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec("SET NAMES 'utf8'");
        return $pdo;
    } catch(PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Function to fetch data from database (for future use)
function fetchNavDataFromDB() {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM navigation ORDER BY sort_order");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>