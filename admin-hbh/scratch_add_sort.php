<?php
require_once 'includes/config.php';
try {
    $pdo->exec("ALTER TABLE property_media ADD COLUMN sort_order INT DEFAULT 0 AFTER media_type");
    echo "Success";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
