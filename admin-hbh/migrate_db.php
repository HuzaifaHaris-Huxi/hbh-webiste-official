<?php
/**
 * DB Migration: Add new columns to properties table
 * and create property_amenities table.
 * Run once: http://localhost/hbh-website/Website/admin-hbh/migrate_db.php
 */
require_once 'includes/config.php';

$migrations = [
    // New columns for properties table (using IF NOT EXISTS workaround via COLUMN_NAME check)
    "ALTER TABLE `properties` ADD COLUMN IF NOT EXISTS `slug` VARCHAR(300) DEFAULT NULL",
    "ALTER TABLE `properties` ADD COLUMN IF NOT EXISTS `ref_no` VARCHAR(100) DEFAULT NULL",
    "ALTER TABLE `properties` ADD COLUMN IF NOT EXISTS `developer` VARCHAR(255) DEFAULT NULL",
    "ALTER TABLE `properties` ADD COLUMN IF NOT EXISTS `view_type` TEXT DEFAULT NULL",
    "ALTER TABLE `properties` ADD COLUMN IF NOT EXISTS `completion_date` DATE DEFAULT NULL",
    // Change type column to TEXT to hold JSON array of types
    "ALTER TABLE `properties` MODIFY COLUMN `type` TEXT DEFAULT NULL",
    // Change bedrooms/bathrooms to VARCHAR to hold 'Studio', '7+', etc.
    "ALTER TABLE `properties` MODIFY COLUMN `bedrooms` VARCHAR(20) DEFAULT NULL",
    "ALTER TABLE `properties` MODIFY COLUMN `bathrooms` VARCHAR(20) DEFAULT NULL",
    // Amenities table
    "CREATE TABLE IF NOT EXISTS `property_amenities` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `property_id` INT NOT NULL,
        `amenity` VARCHAR(255) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`property_id`) REFERENCES `properties`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    // property_status NULL allowed for Rent listings
    "ALTER TABLE `properties` MODIFY COLUMN `property_status` ENUM('Off-Plan','Ready') DEFAULT NULL",
    // Mortgage columns
    "ALTER TABLE `properties` ADD COLUMN IF NOT EXISTS `mortgage_down_payment` DECIMAL(15,2) DEFAULT 20",
    "ALTER TABLE `properties` ADD COLUMN IF NOT EXISTS `mortgage_loan_terms` INT DEFAULT 25",
    "ALTER TABLE `properties` ADD COLUMN IF NOT EXISTS `mortgage_interest_rate` DECIMAL(5,2) DEFAULT 4.5",
    "ALTER TABLE `properties` ADD COLUMN IF NOT EXISTS `mortgage_down_payment_type` ENUM('percentage', 'amount') DEFAULT 'percentage'",
];

echo "<h2>Running DB Migrations...</h2><ul>";
foreach ($migrations as $sql) {
    try {
        $pdo->exec($sql);
        echo "<li style='color:green'>✔ OK: " . htmlspecialchars(substr($sql, 0, 80)) . "...</li>";
    } catch (PDOException $e) {
        echo "<li style='color:orange'>⚠ " . htmlspecialchars($e->getMessage()) . "</li>";
    }
}
echo "</ul><br><strong>Done!</strong> You can now delete this file or navigate away.";
?>
