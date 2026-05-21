<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'error' => 'Session expired. Please log in again.']);
    exit;
}
$_SESSION['last_activity'] = time();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['media_id'])) {
    $media_id = (int)$_POST['media_id'];
    try {
        $stmt = $pdo->prepare("SELECT file_path FROM property_media WHERE id = ?");
        $stmt->execute([$media_id]);
        $row = $stmt->fetch();
        if ($row) {
            $file = __DIR__ . '/../uploads/' . $row['file_path'];
            if (file_exists($file)) @unlink($file);
            $pdo->prepare("DELETE FROM property_media WHERE id = ?")->execute([$media_id]);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Not found']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>
