<?php
/**
 * DB Migration: Create tables for Blog Feature
 * Run once: http://localhost/hbh-website/Website/admin-hbh/migrate_blogs.php
 */
require_once 'includes/config.php';
if (php_sapi_name() !== 'cli') {
    require_once 'includes/auth.php';
    check_login();
}

$migrations = [
    // Create blog categories table
    "CREATE TABLE IF NOT EXISTS `blog_categories` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL UNIQUE,
        `slug` VARCHAR(100) NOT NULL UNIQUE,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    // Create blogs table
    "CREATE TABLE IF NOT EXISTS `blogs` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(255) NOT NULL,
        `slug` VARCHAR(255) NOT NULL UNIQUE,
        `content` LONGTEXT DEFAULT NULL,
        `summary` TEXT DEFAULT NULL,
        `featured_image` VARCHAR(255) DEFAULT NULL,
        `status` ENUM('Draft', 'Published') DEFAULT 'Published',
        `author_id` INT DEFAULT NULL,
        `publish_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    // Create blog category map table
    "CREATE TABLE IF NOT EXISTS `blog_category_map` (
        `blog_id` INT NOT NULL,
        `category_id` INT NOT NULL,
        PRIMARY KEY (`blog_id`, `category_id`),
        FOREIGN KEY (`blog_id`) REFERENCES `blogs`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`category_id`) REFERENCES `blog_categories`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
];

echo "<h2>Running DB Migrations for Blog Feature...</h2><ul>";
foreach ($migrations as $sql) {
    try {
        $pdo->exec($sql);
        echo "<li style='color:green'>✔ OK: " . htmlspecialchars(substr($sql, 0, 80)) . "...</li>";
    } catch (PDOException $e) {
        echo "<li style='color:red'>✘ Error: " . htmlspecialchars($e->getMessage()) . "</li>";
    }
}
echo "</ul><br><strong>Done!</strong> Database configuration completed.";
?>
