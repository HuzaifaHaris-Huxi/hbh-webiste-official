<?php
require_once 'includes/config.php';
$stmt = $pdo->query("SELECT id, name FROM properties");
$props = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($props);
