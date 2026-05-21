<?php
/**
 * AJAX Endpoint: Add Blog Category
 */
header('Content-Type: application/json');

require_once '../includes/config.php';
require_once '../includes/auth.php';

// Check authorization
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if (empty($name)) {
        echo json_encode(['status' => 'error', 'message' => 'Category name cannot be empty.']);
        exit;
    }

    try {
        // Check if category already exists (case-insensitive)
        $stmt = $pdo->prepare("SELECT id, name, slug FROM blog_categories WHERE LOWER(name) = ?");
        $stmt->execute([strtolower($name)]);
        $existing = $stmt->fetch();

        if ($existing) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Category already exists.',
                'category' => $existing
            ]);
            exit;
        }

        // Generate unique slug
        // Replace non letter or digits by -
        $slug_text = preg_replace('~[^\pL\d]+~u', '-', $name);
        // Transliterate
        $slug_text = iconv('utf-8', 'us-ascii//TRANSLIT', $slug_text);
        // Remove unwanted characters
        $slug_text = preg_replace('~[^-\w]+~', '', $slug_text);
        // Trim
        $slug_text = trim($slug_text, '-');
        // Remove duplicate -
        $slug_text = preg_replace('~-+~', '-', $slug_text);
        // Lowercase
        $slug = strtolower($slug_text);

        if (empty($slug)) {
            $slug = 'category';
        }

        $original_slug = $slug;
        $i = 1;
        while (true) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM blog_categories WHERE slug = ?");
            $stmt->execute([$slug]);
            if ($stmt->fetchColumn() == 0) {
                break;
            }
            $slug = $original_slug . '-' . $i;
            $i++;
        }

        // Insert new category
        $stmt = $pdo->prepare("INSERT INTO blog_categories (name, slug) VALUES (?, ?)");
        $stmt->execute([$name, $slug]);
        $new_id = $pdo->lastInsertId();

        echo json_encode([
            'status' => 'success',
            'id' => $new_id,
            'name' => $name,
            'slug' => $slug
        ]);
        exit;

    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        exit;
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}
?>
