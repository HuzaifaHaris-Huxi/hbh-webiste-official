<?php
/**
 * Database Initialization Script
 * Run this script to create the database and tables.
 */

// Initial connection to MySQL without database selection
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'hbh_properties_db';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Create Database if it doesn't exist
    echo "Checking database...<br>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database `$dbname` ready.<br>";

    // 2. Connect to the specific database
    $pdo->exec("USE `$dbname` ");
    
    // 3. Read and execute SQL file
    $sqlFile = __DIR__ . '/sql/db_setup.sql';
    if (file_exists($sqlFile)) {
        $sql = file_get_contents($sqlFile);
        
        // Execute the SQL
        $pdo->exec($sql);
        echo "Tables created successfully.<br>";

        // 4. Seed default admin user
        $checkUser = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        if ($checkUser == 0) {
            $username = 'huzaifaharis773@gmail.com';
            $password = password_hash('2@@3###4$$$$', PASSWORD_DEFAULT);
            $fullName = 'Huzaifa Haris';
            
            $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, email) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $password, $fullName, $username]);
            echo "Default admin user created: <strong>$username</strong> / <strong>2@@3###4$$$$</strong><br>";
        }
    } else {
        echo "Error: SQL file not found at $sqlFile<br>";
    }

    echo "<br><strong>Setup Complete!</strong> You can now use the admin dashboard.";

} catch (PDOException $e) {
    die("Error during setup: " . $e->getMessage());
}
?>
