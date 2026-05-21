<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
check_login();

$page_title = "Blogs";
$page_subtitle = "Manage and publish articles or news updates";

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    try {
        // Query to get the image name first
        $stmt = $pdo->prepare("SELECT featured_image FROM blogs WHERE id = ?");
        $stmt->execute([$id]);
        $img = $stmt->fetchColumn();
        
        if ($img) {
            $img_path = 'uploads/' . $img;
            if (file_exists($img_path)) {
                unlink($img_path);
            }
        }
        
        // Delete the blog (cascade handles the junction mapping)
        $stmt = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
        $stmt->execute([$id]);
        
        header("Location: blogs.php?msg=deleted");
        exit;
    } catch (Exception $e) {
        header("Location: blogs.php?err=db_error");
        exit;
    }
}

// Fetch all blogs with author names and category details
try {
    $query = "SELECT b.*, u.full_name AS author_name, 
                     GROUP_CONCAT(c.name ORDER BY c.name SEPARATOR '||') AS categories_list
              FROM blogs b
              LEFT JOIN users u ON b.author_id = u.id
              LEFT JOIN blog_category_map m ON b.id = m.blog_id
              LEFT JOIN blog_categories c ON m.category_id = c.id
              GROUP BY b.id
              ORDER BY b.publish_date DESC";
    $stmt = $pdo->query($query);
    $blogs = $stmt->fetchAll();
} catch (Exception $e) {
    $blogs = [];
    $error_msg = "Error fetching blogs: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> | HBH Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin-style.css">
    <style>
        .blog-title-cell {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .blog-thumbnail {
            width: 60px;
            height: 40px;
            object-fit: cover;
            border-radius: 6px;
            background: #f1f2f6;
            border: 1px solid var(--border);
        }
        .blog-no-thumbnail {
            width: 60px;
            height: 40px;
            border-radius: 6px;
            background: #dfe6e9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray);
            font-size: 0.8rem;
            border: 1px solid var(--border);
        }
        .category-pill {
            display: inline-block;
            background: rgba(197, 160, 89, 0.1);
            color: var(--accent);
            border: 1px solid rgba(197, 160, 89, 0.2);
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            margin: 0.1rem;
            font-weight: 600;
        }
        .no-category {
            color: var(--gray);
            font-style: italic;
            font-size: 0.8rem;
        }
        .status-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .status-published {
            background: rgba(46, 204, 113, 0.1);
            color: var(--success);
            border: 1px solid rgba(46, 204, 113, 0.2);
        }
        .status-draft {
            background: rgba(99, 110, 114, 0.1);
            color: var(--gray);
            border: 1px solid rgba(99, 110, 114, 0.2);
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="table-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 style="font-size: 1.2rem; font-weight: 600;">Blog Posts (<?php echo count($blogs); ?>)</h2>
            <a href="manage-blog.php" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Add New Blog</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] == 'added'): ?>
                <div class="alert alert-success">Blog post created successfully.</div>
            <?php elseif ($_GET['msg'] == 'updated'): ?>
                <div class="alert alert-success">Blog post updated successfully.</div>
            <?php elseif ($_GET['msg'] == 'deleted'): ?>
                <div class="alert alert-success">Blog post deleted successfully.</div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (isset($_GET['err'])): ?>
            <?php if ($_GET['err'] == 'db_error'): ?>
                <div class="alert alert-error"><strong>Error:</strong> An error occurred while communicating with the database.</div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (isset($error_msg)): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Article Details</th>
                    <th>Categories</th>
                    <th>Status</th>
                    <th>Author</th>
                    <th>Publish Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($blogs)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--gray); padding: 3rem 1rem;">
                            <i class="fas fa-newspaper" style="font-size: 2rem; margin-bottom: 1rem; display: block; opacity: 0.5;"></i>
                            No blog posts found. Click "Add New Blog" to create one.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($blogs as $blog): ?>
                        <tr>
                            <td>
                                <div class="blog-title-cell">
                                    <?php if ($blog['featured_image']): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($blog['featured_image']); ?>" alt="Thumbnail" class="blog-thumbnail">
                                    <?php else: ?>
                                        <div class="blog-no-thumbnail"><i class="fas fa-image"></i></div>
                                    <?php endif; ?>
                                    <div>
                                        <strong style="display: block; font-size: 0.95rem;"><?php echo htmlspecialchars($blog['title']); ?></strong>
                                        <small style="color: var(--gray); font-family: monospace;">/<?php echo htmlspecialchars($blog['slug']); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php 
                                if (!empty($blog['categories_list'])) {
                                    $cats = explode('||', $blog['categories_list']);
                                    foreach ($cats as $cat) {
                                        echo '<span class="category-pill">' . htmlspecialchars($cat) . '</span>';
                                    }
                                } else {
                                    echo '<span class="no-category">Uncategorized</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?php if ($blog['status'] === 'Published'): ?>
                                    <span class="status-badge status-published">Published</span>
                                <?php else: ?>
                                    <span class="status-badge status-draft">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($blog['author_name'] ?: 'System'); ?></td>
                            <td><?php echo date('M d, Y H:i', strtotime($blog['publish_date'])); ?></td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="manage-blog.php?id=<?php echo $blog['id']; ?>" class="btn" style="padding: 0.5rem; background: #f1f2f6; color: var(--text);" title="Edit Blog">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="blogs.php?delete=<?php echo $blog['id']; ?>" class="btn" style="padding: 0.5rem; background: #fff5f5; color: var(--danger);" onclick="return confirm('Are you sure you want to delete this blog post? The uploaded image and category associations will be permanently removed.')" title="Delete Blog">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    </div> <!-- Close main-content from header.php -->
</body>
</html>
