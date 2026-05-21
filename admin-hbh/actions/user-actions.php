<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Generate redirect URL for errors
    $redirectUrl = "../manage-user.php";
    if ($id) {
        $redirectUrl .= "?id=" . urlencode($id);
    }

    // Required field validation
    if (empty($full_name) || empty($email) || empty($username) || (!$id && empty($password))) {
        header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=fields_missing");
        exit;
    }

    // Password match validation
    if (!empty($password) && $password !== $confirm_password) {
        header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=passwords_mismatch");
        exit;
    }

    // Check username uniqueness
    try {
        if ($id) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? AND id != ?");
            $stmt->execute([$username, $id]);
        } else {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $stmt->execute([$username]);
        }
        
        $count = $stmt->fetchColumn();
        if ($count > 0) {
            header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=username_taken");
            exit;
        }
    } catch (Exception $e) {
        header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=db_error");
        exit;
    }

    // Save record
    try {
        if ($id) {
            // Update
            if (empty($password)) {
                $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, username = ? WHERE id = ?");
                $stmt->execute([$full_name, $email, $username, $id]);
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, username = ?, password = ? WHERE id = ?");
                $stmt->execute([$full_name, $email, $username, $hashed_password, $id]);
            }

            // Sync session if logged-in admin updated their own full name
            if ((int)$id === (int)$_SESSION['admin_id']) {
                $_SESSION['admin_name'] = $full_name;
            }

            header("Location: ../users.php?msg=updated");
            exit;
        } else {
            // Insert
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, username, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$full_name, $email, $username, $hashed_password]);
            header("Location: ../users.php?msg=added");
            exit;
        }
    } catch (Exception $e) {
        header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=db_error");
        exit;
    }
} else {
    header("Location: ../users.php");
    exit;
}
?>
