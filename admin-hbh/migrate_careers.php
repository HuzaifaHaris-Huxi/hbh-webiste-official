<?php
/**
 * DB Migration: Create table for Careers Feature
 * Run once: http://localhost/hbh-website/Website/admin-hbh/migrate_careers.php
 */
require_once 'includes/config.php';
if (php_sapi_name() !== 'cli') {
    require_once 'includes/auth.php';
    check_login();
}

try {
    $sql = "CREATE TABLE IF NOT EXISTS `careers` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(255) NOT NULL,
        `description` LONGTEXT DEFAULT NULL,
        `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "<h2>Running DB Migrations for Careers Feature...</h2>";
    echo "<p style='color:green'>✔ OK: Careers table created successfully.</p>";
} catch (PDOException $e) {
    echo "<h2>Running DB Migrations for Careers Feature...</h2>";
    echo "<p style='color:red'>✘ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
echo "<br><strong>Done!</strong> Database configuration completed.";
?>
