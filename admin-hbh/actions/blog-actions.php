<?php
/**
 * Backend Actions: Blog CRUD Form Handler
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $title = trim($_POST['title'] ?? '');
    $slug_input = trim($_POST['slug'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $content = $_POST['content'] ?? ''; // From TinyMCE
    $status = $_POST['status'] ?? 'Published';
    $publish_date = trim($_POST['publish_date'] ?? '');
    $categories = $_POST['categories'] ?? []; // Array of category IDs

    // Validation
    $redirectUrl = "../manage-blog.php";
    if ($id) {
        $redirectUrl .= "?id=" . urlencode($id);
    }

    if (empty($title)) {
        header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=title_missing");
        exit;
    }

    // Set default publish date if empty
    if (empty($publish_date)) {
        $publish_date = date('Y-m-d H:i:s');
    } else {
        // Convert datetime-local format (Y-m-d\TH:i) to MySQL format (Y-m-d H:i:s)
        $publish_date = str_replace('T', ' ', $publish_date);
    }

    // Generate unique slug
    $slug_base = $slug_input ?: $title;
    $slug_text = preg_replace('~[^\pL\d]+~u', '-', $slug_base);
    $slug_text = iconv('utf-8', 'us-ascii//TRANSLIT', $slug_text);
    $slug_text = preg_replace('~[^-\w]+~', '', $slug_text);
    $slug_text = trim($slug_text, '-');
    $slug_text = preg_replace('~-+~', '-', $slug_text);
    $slug = strtolower($slug_text);

    if (empty($slug)) {
        $slug = 'blog-post';
    }

    $original_slug = $slug;
    $i = 1;
    while (true) {
        if ($id) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM blogs WHERE slug = ? AND id != ?");
            $stmt->execute([$slug, $id]);
        } else {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM blogs WHERE slug = ?");
            $stmt->execute([$slug]);
        }
        if ($stmt->fetchColumn() == 0) {
            break;
        }
        $slug = $original_slug . '-' . $i;
        $i++;
    }

    // Handle Featured Image Upload
    $featured_image = null;
    $delete_old_image = false;

    // Check if editing and user requested to remove current image
    if ($id && isset($_POST['delete_image']) && $_POST['delete_image'] == '1') {
        $delete_old_image = true;
    }

    // Process new image upload
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['featured_image']['tmp_name'];
        $file_name = $_FILES['featured_image']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($file_ext, $allowed_exts)) {
            $upload_dir = '../uploads/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $new_file_name = 'blog_' . uniqid() . '.' . $file_ext;
            $target_file = $upload_dir . $new_file_name;
            
            if (move_uploaded_file($file_tmp, $target_file)) {
                $featured_image = $new_file_name;
                $delete_old_image = true; // Clean up old image if a new one is uploaded successfully
            }
        } else {
            header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=invalid_image_type");
            exit;
        }
    }

    try {
        $pdo->beginTransaction();

        if ($id) {
            // Edit existing blog
            // Get current image if we need to keep it or delete it
            $stmt = $pdo->prepare("SELECT featured_image FROM blogs WHERE id = ?");
            $stmt->execute([$id]);
            $current_img = $stmt->fetchColumn();

            if ($delete_old_image && $current_img) {
                $old_path = '../uploads/' . $current_img;
                if (file_exists($old_path)) {
                    unlink($old_path);
                }
            }

            if ($featured_image) {
                // New image uploaded
                $stmt = $pdo->prepare("UPDATE blogs SET title = ?, slug = ?, content = ?, summary = ?, featured_image = ?, status = ?, publish_date = ? WHERE id = ?");
                $stmt->execute([$title, $slug, $content, $summary, $featured_image, $status, $publish_date, $id]);
            } elseif (isset($_POST['delete_image']) && $_POST['delete_image'] == '1') {
                // Image removed and not replaced
                $stmt = $pdo->prepare("UPDATE blogs SET title = ?, slug = ?, content = ?, summary = ?, featured_image = NULL, status = ?, publish_date = ? WHERE id = ?");
                $stmt->execute([$title, $slug, $content, $summary, $status, $publish_date, $id]);
            } else {
                // Keep existing image
                $stmt = $pdo->prepare("UPDATE blogs SET title = ?, slug = ?, content = ?, summary = ?, status = ?, publish_date = ? WHERE id = ?");
                $stmt->execute([$title, $slug, $content, $summary, $status, $publish_date, $id]);
            }
            
            $blog_id = $id;
        } else {
            // Insert new blog
            $author_id = $_SESSION['admin_id'] ?? null;
            $stmt = $pdo->prepare("INSERT INTO blogs (title, slug, content, summary, featured_image, status, author_id, publish_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $slug, $content, $summary, $featured_image, $status, $author_id, $publish_date]);
            $blog_id = $pdo->lastInsertId();
        }

        // Sync category mappings
        // First delete existing mappings for this blog
        $stmt = $pdo->prepare("DELETE FROM blog_category_map WHERE blog_id = ?");
        $stmt->execute([$blog_id]);

        // Insert new mappings
        if (!empty($categories)) {
            $stmt_map = $pdo->prepare("INSERT INTO blog_category_map (blog_id, category_id) VALUES (?, ?)");
            foreach ($categories as $cat_id) {
                $stmt_map->execute([$blog_id, (int)$cat_id]);
            }
        }

        $pdo->commit();
        header("Location: ../blogs.php?msg=" . ($id ? "updated" : "added"));
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        header("Location: " . $redirectUrl . (strpos($redirectUrl, '?') === false ? '?' : '&') . "err=db_error");
        exit;
    }
} else {
    header("Location: ../blogs.php");
    exit;
}
?>
