<?php
/**
 * Database Configuration for HBH Properties
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'hbh_properties_db');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // If database doesn't exist yet, we might catch it here during initial setup
    // But for the general app, we want to know if connection fails
    die("Connection failed: " . $e->getMessage());
}
?>
