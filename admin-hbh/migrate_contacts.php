<?php
/**
 * DB Migration: Create table for Contacts/Enquiries Feature
 * Run once: http://localhost/hbh-website/Website/admin-hbh/migrate_contacts.php
 */
require_once 'includes/config.php';
if (php_sapi_name() !== 'cli') {
    require_once 'includes/auth.php';
    check_login();
}

try {
    $sql = "CREATE TABLE IF NOT EXISTS `contacts` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(255) NOT NULL,
        `email` VARCHAR(255) NOT NULL,
        `phone` VARCHAR(100) DEFAULT NULL,
        `inquiry_type` VARCHAR(100) DEFAULT NULL,
        `subject` VARCHAR(255) DEFAULT NULL,
        `message` TEXT DEFAULT NULL,
        `is_read` TINYINT(1) DEFAULT 0, -- 0: Unread, 1: Read
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "<h2>Running DB Migrations for Contacts/Enquiries Feature...</h2>";
    echo "<p style='color:green'>✔ OK: Contacts table created successfully.</p>";
} catch (PDOException $e) {
    echo "<h2>Running DB Migrations for Contacts/Enquiries Feature...</h2>";
    echo "<p style='color:red'>✘ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
echo "<br><strong>Done!</strong> Database configuration completed.";
?>
