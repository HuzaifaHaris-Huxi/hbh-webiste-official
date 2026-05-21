<?php
/**
 * Backend Actions: FAQs Form Handler
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $question = trim($_POST['question'] ?? '');
    $answer = trim($_POST['answer'] ?? '');
    $position = (int)($_POST['position'] ?? 0);
    $status = $_POST['status'] ?? 'Active';

    // Verification
    $redirectUrl = "../manage-faq.php";
    if ($id) {
        $redirectUrl .= "?id=" . urlencode($id);
    }

    if (empty($question)) {
        header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=question_missing");
        exit;
    }

    if (empty($answer) || $answer === '<p></p>' || $answer === '<p>&nbsp;</p>') {
        header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=answer_missing");
        exit;
    }

    $force_position = isset($_POST['force_position']) && $_POST['force_position'] == '1';

    try {
        if ($position > 0) {
            // Check if position is taken by another FAQ
            if ($id) {
                $check_stmt = $pdo->prepare("SELECT id, question FROM faqs WHERE position = ? AND id != ? LIMIT 1");
                $check_stmt->execute([$position, $id]);
            } else {
                $check_stmt = $pdo->prepare("SELECT id, question FROM faqs WHERE position = ? LIMIT 1");
                $check_stmt->execute([$position]);
            }
            $existing = $check_stmt->fetch();
            
            if ($existing) {
                if ($force_position) {
                    // Find max position in the table to shift the occupant after it
                    $max_pos = (int)$pdo->query("SELECT MAX(position) FROM faqs")->fetchColumn();
                    $new_occupant_pos = $max_pos + 1;
                    
                    // Shift existing occupant to the end of the list
                    $shift_stmt = $pdo->prepare("UPDATE faqs SET position = ? WHERE position = ? AND id != ?");
                    $shift_stmt->execute([$new_occupant_pos, $position, $id ? $id : 0]);
                } else {
                    header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=position_taken&taken_question=" . urlencode($existing['question']));
                    exit;
                }
            }
        }

        if ($id) {
            // Update FAQ posting
            $stmt = $pdo->prepare("UPDATE faqs SET question = ?, answer = ?, position = ?, status = ? WHERE id = ?");
            $stmt->execute([$question, $answer, $position, $status, $id]);
            header("Location: ../faqs.php?msg=updated");
            exit;
        } else {
            // Insert new FAQ posting
            $stmt = $pdo->prepare("INSERT INTO faqs (question, answer, position, status) VALUES (?, ?, ?, ?)");
            $stmt->execute([$question, $answer, $position, $status]);
            header("Location: ../faqs.php?msg=added");
            exit;
        }
    } catch (Exception $e) {
        header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=db_error");
        exit;
    }
} else {
    header("Location: ../faqs.php");
    exit;
}
?>
