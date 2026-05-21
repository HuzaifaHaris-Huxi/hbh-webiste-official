<?php
/**
 * Backend Actions: Staff CRUD Form Handler
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $name = trim($_POST['name'] ?? '');
    $designation = trim($_POST['designation'] ?? '');
    $facebook = trim($_POST['facebook'] ?? '');
    $instagram = trim($_POST['instagram'] ?? '');
    $linkedin = trim($_POST['linkedin'] ?? '');

    // Validation
    $redirectUrl = "../manage-staff.php";
    if ($id) {
        $redirectUrl .= "?id=" . urlencode($id);
    }

    if (empty($name)) {
        header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=name_missing");
        exit;
    }
    if (empty($designation)) {
        header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=designation_missing");
        exit;
    }

    // Handle Image Upload
    $image = null;
    $delete_old_image = false;

    // Check if editing and user requested to remove current image
    if ($id && isset($_POST['delete_image']) && $_POST['delete_image'] == '1') {
        $delete_old_image = true;
    }

    // Process new image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_name = $_FILES['image']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($file_ext, $allowed_exts)) {
            $upload_dir = '../uploads/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $new_file_name = 'staff_' . uniqid() . '.' . $file_ext;
            $target_file = $upload_dir . $new_file_name;
            
            if (move_uploaded_file($file_tmp, $target_file)) {
                $image = $new_file_name;
                $delete_old_image = true; // Clean up old image if new upload succeeded
            }
        } else {
            header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=invalid_image_type");
            exit;
        }
    }

    try {
        if ($id) {
            // Get current image to unlink it if replacing or removing
            $stmt = $pdo->prepare("SELECT image FROM staff WHERE id = ?");
            $stmt->execute([$id]);
            $current_img = $stmt->fetchColumn();

            if ($delete_old_image && $current_img) {
                $old_path = '../uploads/' . $current_img;
                if (file_exists($old_path)) {
                    unlink($old_path);
                }
            }

            if ($image) {
                // New image uploaded
                $stmt = $pdo->prepare("UPDATE staff SET name = ?, designation = ?, image = ?, facebook = ?, instagram = ?, linkedin = ? WHERE id = ?");
                $stmt->execute([$name, $designation, $image, $facebook, $instagram, $linkedin, $id]);
            } elseif (isset($_POST['delete_image']) && $_POST['delete_image'] == '1') {
                // Image removed and not replaced
                $stmt = $pdo->prepare("UPDATE staff SET name = ?, designation = ?, image = NULL, facebook = ?, instagram = ?, linkedin = ? WHERE id = ?");
                $stmt->execute([$name, $designation, $facebook, $instagram, $linkedin, $id]);
            } else {
                // Keep existing image
                $stmt = $pdo->prepare("UPDATE staff SET name = ?, designation = ?, facebook = ?, instagram = ?, linkedin = ? WHERE id = ?");
                $stmt->execute([$name, $designation, $facebook, $instagram, $linkedin, $id]);
            }
        } else {
            // Insert new staff member
            $stmt = $pdo->prepare("INSERT INTO staff (name, designation, image, facebook, instagram, linkedin) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $designation, $image, $facebook, $instagram, $linkedin]);
        }

        header("Location: ../staff.php?msg=" . ($id ? "updated" : "added"));
        exit;

    } catch (Exception $e) {
        header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=db_error");
        exit;
    }
} else {
    header("Location: ../staff.php");
    exit;
}
