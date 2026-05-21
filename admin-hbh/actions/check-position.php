<?php
/**
 * Backend Actions: AJAX Check FAQ position collision
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';
check_login();

header('Content-Type: application/json');

$position = isset($_GET['position']) ? (int)$_GET['position'] : 0;
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($position <= 0) {
    echo json_encode(['taken' => false]);
    exit;
}

try {
    if ($id > 0) {
        $stmt = $pdo->prepare("SELECT question FROM faqs WHERE position = ? AND id != ? LIMIT 1");
        $stmt->execute([$position, $id]);
    } else {
        $stmt = $pdo->prepare("SELECT question FROM faqs WHERE position = ? LIMIT 1");
        $stmt->execute([$position]);
    }
    
    $existing = $stmt->fetch();
    
    if ($existing) {
        echo json_encode([
            'taken' => true,
            'question' => $existing['question']
        ]);
    } else {
        echo json_encode(['taken' => false]);
    }
} catch (Exception $e) {
    echo json_encode([
        'taken' => false,
        'error' => $e->getMessage()
    ]);
}
exit;
?>
