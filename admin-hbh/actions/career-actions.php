<?php
/**
 * Backend Actions: Careers Form Handler
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $title = trim($_POST['title'] ?? '');
    $description = $_POST['description'] ?? ''; // Job description (TinyMCE HTML)
    $status = $_POST['status'] ?? 'Active';

    // Verification
    $redirectUrl = "../manage-career.php";
    if ($id) {
        $redirectUrl .= "?id=" . urlencode($id);
    }

    if (empty($title)) {
        header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=title_missing");
        exit;
    }

    try {
        if ($id) {
            // Update career posting
            $stmt = $pdo->prepare("UPDATE careers SET title = ?, description = ?, status = ? WHERE id = ?");
            $stmt->execute([$title, $description, $status, $id]);
            header("Location: ../careers.php?msg=updated");
            exit;
        } else {
            // Insert new career posting
            $stmt = $pdo->prepare("INSERT INTO careers (title, description, status) VALUES (?, ?, ?)");
            $stmt->execute([$title, $description, $status]);
            header("Location: ../careers.php?msg=added");
            exit;
        }
    } catch (Exception $e) {
        header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=db_error");
        exit;
    }
} else {
    header("Location: ../careers.php");
    exit;
}
?>
