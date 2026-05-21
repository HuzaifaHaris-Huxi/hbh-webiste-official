<?php
require_once 'includes/config.php';
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->execute([3]);
$prop = $stmt->fetch(PDO::FETCH_ASSOC);
print_r($prop);
